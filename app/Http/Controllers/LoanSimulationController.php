<?php

namespace App\Http\Controllers;

use App\Models\LoanSimulation;
use App\Services\LoanSimulationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanSimulationController extends Controller
{
    public function index(Request $request, LoanSimulationService $simulationService): View
    {
        $user = $request->user();

        if ($user && $user->latestLoanSimulation) {
            $latest = $user->latestLoanSimulation;
            $amount = $latest->amount;
            $months = $latest->months;
            $loanType = $latest->loan_type;
        } else {
            $guestSim = session('guest_simulation', []);
            $amount = (int) ($guestSim['amount'] ?? config('dompetsehat.defaults.sim_amount', 3000000));
            $months = (int) ($guestSim['months'] ?? config('dompetsehat.defaults.sim_months', 3));
            $loanType = (string) ($guestSim['loan_type'] ?? config('dompetsehat.defaults.sim_type', 'ilegal'));
        }

        if (! array_key_exists($loanType, config('dompetsehat.loan_rates', []))) {
            $loanType = 'ilegal';
        }

        $simulation = $simulationService->simulate($amount, $months, $loanType);
        $loanRates = config('dompetsehat.loan_rates', []);
        $impactConfig = config('dompetsehat.impact', []);

        return view('loan-simulation', compact('simulation', 'loanRates', 'impactConfig'));
    }

    public function store(Request $request, LoanSimulationService $simulationService): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:100000', 'max:50000000'],
            'months' => ['required', 'integer', 'min:1', 'max:12'],
            'loan_type' => ['required', 'in:koperasi,legal,ilegal'],
        ], [
            'amount.min' => 'Jumlah pinjaman minimal Rp100.000.',
            'amount.max' => 'Jumlah pinjaman maksimal Rp50.000.000.',
            'months.min' => 'Lama pinjam minimal 1 bulan.',
            'months.max' => 'Lama pinjam maksimal 12 bulan.',
            'loan_type.in' => 'Pilih jenis pinjaman yang tersedia (Koperasi, Legal, atau Ilegal).',
        ]);

        $simulation = $simulationService->simulate(
            (int) $validated['amount'],
            (int) $validated['months'],
            (string) $validated['loan_type']
        );

        $user = $request->user();
        if ($user) {
            LoanSimulation::create([
                'user_id' => $user->id,
                'amount' => $simulation['amount'],
                'months' => $simulation['months'],
                'loan_type' => $simulation['type'],
                'admin_cut' => $simulation['admin_cut'],
                'interest_total' => $simulation['interest_total'],
                'net_received' => $simulation['net_received'],
                'total_repay' => $simulation['total_repay'],
                'evaporated_amount' => $simulation['evaporated'],
                'evaporated_pct' => $simulation['evaporated_pct'],
                'monthly_pay' => $simulation['monthly_pay'],
                'rice_kg' => $simulation['rice_kg'],
            ]);
        } else {
            session([
                'guest_simulation' => [
                    'amount' => $simulation['amount'],
                    'months' => $simulation['months'],
                    'loan_type' => $simulation['type'],
                ],
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'saved_to' => $user ? 'database' : 'session',
                'simulation' => $simulation,
            ]);
        }

        return redirect()->route('simulation.index')
            ->with('toast', '✅ Simulasi pinjaman berhasil diperbarui!');
    }
}
