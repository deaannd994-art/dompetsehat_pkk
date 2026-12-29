<?php

namespace App\Http\Controllers;

use App\Models\FinancialCheck;
use App\Services\FinancialHealthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinancialCheckController extends Controller
{
    public function index(Request $request, FinancialHealthService $healthService): View
    {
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

        return view('financial-check', compact('health'));
    }

    public function store(Request $request, FinancialHealthService $healthService): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'income' => ['required', 'integer', 'min:500000', 'max:100000000'],
            'needs' => ['required', 'integer', 'min:0', 'max:100000000'],
            'debt' => ['required', 'integer', 'min:0', 'max:100000000'],
        ], [
            'income.required' => 'Pemasukan bulanan wajib diisi.',
            'income.min' => 'Pemasukan minimal Rp500.000.',
            'needs.min' => 'Pengeluaran wajib tidak boleh negatif.',
            'debt.min' => 'Total cicilan tidak boleh negatif.',
        ]);

        $health = $healthService->calculate(
            (int) $validated['income'],
            (int) $validated['needs'],
            (int) $validated['debt']
        );

        $user = $request->user();
        if ($user) {
            FinancialCheck::create([
                'user_id' => $user->id,
                'income' => $health['income'],
                'needs' => $health['needs'],
                'debt' => $health['debt'],
                'remain' => $health['remain'],
                'needs_pct' => $health['needs_pct'],
                'debt_pct' => $health['debt_pct'],
                'remain_pct' => $health['remain_pct'],
                'score' => $health['score'],
                'status' => $health['status'],
            ]);
        } else {
            session([
                'guest_health' => [
                    'income' => $health['income'],
                    'needs' => $health['needs'],
                    'debt' => $health['debt'],
                ],
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'saved_to' => $user ? 'database' : 'session',
                'health' => $health,
            ]);
        }

        return redirect()->route('health.index')
            ->with('toast', '✅ Cek kesehatan keuangan berhasil diperbarui!');
    }
}
