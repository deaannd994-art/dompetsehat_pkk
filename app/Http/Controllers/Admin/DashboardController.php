<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyTip;
use App\Models\FinancialCheck;
use App\Models\LoanSimulation;
use App\Models\OjkEntity;
use App\Models\PkkAnnouncement;
use App\Models\PkkGroup;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Aggregate anonymous metrics per PKK group (NO personal amounts exposed!)
        $groups = PkkGroup::query()
            ->withCount('users')
            ->withSum('savingDeposits as deposits_sum_amount', 'amount')
            ->withCount(['savingDeposits as active_depositors_count' => fn ($q) => $q->select(DB::raw('COUNT(DISTINCT user_id)'))])
            ->orderBy('id')
            ->get()
            ->map(function (PkkGroup $g) {
                $total = $g->totalCollected();
                $pct = $g->target_amount > 0 ? min(100, (int) round(($total / $g->target_amount) * 100)) : 0;

                return [
                    'id' => $g->id,
                    'name' => $g->name,
                    'member_count' => $g->users_count,
                    'active_members' => $g->activeMemberCount(),
                    'total_collected' => $total,
                    'target_amount' => (int) $g->target_amount,
                    'pct' => $pct,
                    'is_active' => $g->is_active,
                ];
            });

        $healthDistribution = FinancialCheck::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $simulationByType = LoanSimulation::query()
            ->selectRaw('loan_type, COUNT(*) as total')
            ->groupBy('loan_type')
            ->pluck('total', 'loan_type');

        $stats = [
            'total_members' => User::query()->where('role', 'member')->count(),
            'total_groups' => PkkGroup::query()->count(),
            'total_simulations' => LoanSimulation::query()->count(),
            'total_health_checks' => FinancialCheck::query()->count(),
            'total_tips' => DailyTip::query()->count(),
            'total_announcements' => PkkAnnouncement::query()->count(),
            'total_ojk_entities' => OjkEntity::query()->count(),
            'health_sehat' => (int) ($healthDistribution['sehat'] ?? 0),
            'health_waspada' => (int) ($healthDistribution['waspada'] ?? 0),
            'health_bahaya' => (int) ($healthDistribution['bahaya'] ?? 0),
            'sim_koperasi' => (int) ($simulationByType['koperasi'] ?? 0),
            'sim_legal' => (int) ($simulationByType['legal'] ?? 0),
            'sim_ilegal' => (int) ($simulationByType['ilegal'] ?? 0),
        ];

        return view('admin.dashboard', compact('groups', 'stats'));
    }
}
