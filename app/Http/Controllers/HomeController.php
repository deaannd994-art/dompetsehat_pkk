<?php

namespace App\Http\Controllers;

use App\Models\DailyTip;
use App\Services\FinancialHealthService;
use App\Services\SavingsChallengeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(
        Request $request,
        FinancialHealthService $healthService,
        SavingsChallengeService $savingsService
    ): View {
        $user = $request->user();

        if ($user) {
            $latest = $user->latestFinancialCheck;
            $income = $latest ? $latest->income : (int) config('dompetsehat.defaults.income', 4500000);
            $needs = $latest ? $latest->needs : (int) config('dompetsehat.defaults.needs', 2700000);
            $debt = $latest ? $latest->debt : (int) config('dompetsehat.defaults.debt', 900000);
        } else {
            $guestHealth = session('guest_health', []);
            $income = (int) ($guestHealth['income'] ?? config('dompetsehat.defaults.income', 4500000));
            $needs = (int) ($guestHealth['needs'] ?? config('dompetsehat.defaults.needs', 2700000));
            $debt = (int) ($guestHealth['debt'] ?? config('dompetsehat.defaults.debt', 900000));
        }

        $health = $healthService->calculate($income, $needs, $debt);
        $savings = $savingsService->summary($user, (int) $health['debt_pct']);
        $tips = DailyTip::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'tag', 'title', 'body'])
            ->values();

        return view('home', compact('health', 'savings', 'tips'));
    }
}
