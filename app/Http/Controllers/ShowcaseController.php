<?php

namespace App\Http\Controllers;

use App\Models\DailyTip;
use App\Models\PkkGroup;
use App\Services\FinancialHealthService;
use App\Services\LoanSimulationService;
use App\Services\SavingsChallengeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShowcaseController extends Controller
{
    public function index(
        Request $request,
        FinancialHealthService $healthService,
        LoanSimulationService $simulationService,
        SavingsChallengeService $savingsService
    ): View {
        $user = $request->user();

        if ($user && $user->latestFinancialCheck) {
            $hc = $user->latestFinancialCheck;
            $health = $healthService->calculate($hc->income, $hc->needs, $hc->debt);
        } else {
            $health = $healthService->calculate(
                (int) config('dompetsehat.defaults.income', 4500000),
                (int) config('dompetsehat.defaults.needs', 2700000),
                (int) config('dompetsehat.defaults.debt', 900000),
            );
        }

        $simulation = $simulationService->simulate(
            (int) config('dompetsehat.defaults.sim_amount', 3000000),
            (int) config('dompetsehat.defaults.sim_months', 3),
            (string) config('dompetsehat.defaults.sim_type', 'ilegal'),
        );

        $savings = $savingsService->summary($user, (int) $health['debt_pct']);
        $groups = PkkGroup::query()->where('is_active', true)->orderBy('id')->get();
        $tips = DailyTip::query()->where('is_active', true)->orderBy('sort_order')->get();
        $displayName = $user ? $user->name : 'Ibu';
        $initials = $user ? $user->initials : 'MT';
        $groupName = $user?->pkkGroup?->name ?? 'Mode Tamu';
        $loanRates = config('dompetsehat.loan_rates', []);

        return view('showcase', compact(
            'health',
            'simulation',
            'savings',
            'groups',
            'tips',
            'displayName',
            'initials',
            'groupName',
            'loanRates'
        ));
    }
}
