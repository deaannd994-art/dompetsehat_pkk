<?php

namespace App\Http\Controllers;

use App\Helpers\CurrencyHelper;
use App\Services\SavingsChallengeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavingsController extends Controller
{
    public function index(Request $request, SavingsChallengeService $savingsService): View
    {
        $user = $request->user();
        $debtPct = $savingsService->resolveDebtPct($user);
        $savings = $savingsService->summary($user, $debtPct);

        return view('savings', compact('savings'));
    }

    public function deposit(Request $request, SavingsChallengeService $savingsService): JsonResponse|RedirectResponse
    {
        $min = (int) config('dompetsehat.savings.min_deposit', 1000);
        $max = (int) config('dompetsehat.savings.max_deposit', 50000000);
        $totalWeeks = (int) config('dompetsehat.savings.total_weeks', 12);

        $validated = $request->validate([
            'amount' => ['required', 'integer', "min:{$min}", "max:{$max}"],
            'week_number' => ['nullable', 'integer', "min:1", "max:{$totalWeeks}"],
            'note' => ['nullable', 'string', 'max:120'],
        ], [
            'amount.required' => 'Nominal setoran wajib diisi ya, Bu.',
            'amount.integer' => 'Nominal setoran harus berupa angka bulat tanpa titik/huruf.',
            'amount.min' => 'Minimal setoran adalah '.CurrencyHelper::formatRp($min).'.',
            'amount.max' => 'Maksimal setoran per transaksi adalah '.CurrencyHelper::formatRp($max).'.',
            'week_number.min' => 'Nomor minggu harus antara 1 sampai 12.',
            'week_number.max' => 'Nomor minggu harus antara 1 sampai 12.',
        ]);

        $user = $request->user();
        $amount = (int) $validated['amount'];
        $weekNumber = isset($validated['week_number']) ? (int) $validated['week_number'] : null;

        if ($user) {
            $result = $savingsService->recordDeposit($user, $amount, $weekNumber, $validated['note'] ?? null);
            $extraNote = $result['week_completed']
                ? " Minggu {$result['week_number']} otomatis selesai (+50 Bintang)!"
                : '';
            $message = '🎉 Alhamdulillah! Setoran '.CurrencyHelper::formatRp($amount)." tercatat di Minggu {$result['week_number']}.{$extraNote}";
        } else {
            $result = $savingsService->recordGuestDeposit($amount, $weekNumber);
            $message = '🎉 Setoran simulasi '.CurrencyHelper::formatRp($amount).' tercatat di sesi Mode Tamu. Daftar gratis agar tersimpan permanen di kelompok PKK!';
        }

        $debtPct = $savingsService->resolveDebtPct($user);
        $summary = $savingsService->summary($user, $debtPct);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
                'week_number' => $result['week_number'],
                'week_completed' => $result['week_completed'],
                'savings' => $summary,
            ]);
        }

        return back()->with('toast', $message);
    }

    public function toggleWeek(Request $request, int $week, SavingsChallengeService $savingsService): JsonResponse|RedirectResponse
    {
        $totalWeeks = (int) config('dompetsehat.savings.total_weeks', 12);
        if ($week < 1 || $week > $totalWeeks) {
            $error = "Nomor minggu harus antara 1 sampai {$totalWeeks}.";
            if ($request->expectsJson()) {
                return response()->json(['message' => $error], 422);
            }

            return back()->withErrors(['week' => $error]);
        }

        $user = $request->user();
        $name = $user ? $user->name : 'Ibu';

        if ($user) {
            $isCompleted = $savingsService->toggleWeek($user, $week);
        } else {
            $isCompleted = $savingsService->toggleGuestWeek($week);
        }

        $debtPct = $savingsService->resolveDebtPct($user);
        $summary = $savingsService->summary($user, $debtPct);

        $message = $isCompleted
            ? "🎉 Mantap {$name}! Minggu {$week} ditandai selesai (+50 Bintang). Riwayat nominal setoran tetap aman."
            : "Minggu {$week} dibatalkan dari centang selesai (riwayat setoran uang tetap terjaga).";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'week_number' => $week,
                'is_completed' => $isCompleted,
                'message' => $message,
                'savings' => $summary,
            ]);
        }

        return back()->with('toast', $message);
    }

    public function shareWa(Request $request, SavingsChallengeService $savingsService): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $newlyUnlocked = false;

        if ($user) {
            if ($user->shared_wa_at === null) {
                $user->forceFill(['shared_wa_at' => now()])->save();
                $newlyUnlocked = true;
            }
        } else {
            $guestState = $savingsService->getGuestState();
            if (! $guestState['shared_to_wa']) {
                $guestState['shared_to_wa'] = true;
                session(['guest_savings' => $guestState]);
                $newlyUnlocked = true;
            }
        }

        $debtPct = $savingsService->resolveDebtPct($user);
        $summary = $savingsService->summary($user, $debtPct);

        $message = $newlyUnlocked
            ? '📣 Lencana "Duta Literasi PKK" terbuka!'
            : '📲 Semangat terus berbagi edukasi anti-pinjol!';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'newly_unlocked' => $newlyUnlocked,
                'message' => $message,
                'savings' => $summary,
            ]);
        }

        return back()->with('toast', $message);
    }
}
