<?php

namespace App\Services;

use App\Helpers\CurrencyHelper;
use InvalidArgumentException;

class LoanSimulationService
{
    /**
     * Simulate loan cost, net money received, evaporated cost, and relatable household impact.
     *
     * @return array<string, mixed>
     */
    public function simulate(int $amount, int $months, string $type): array
    {
        $rates = config('dompetsehat.loan_rates', []);
        if (! isset($rates[$type])) {
            throw new InvalidArgumentException("Jenis pinjaman tidak dikenali: {$type}");
        }

        $amount = max(0, $amount);
        $months = max(1, min(12, $months));
        $cfg = $rates[$type];

        $adminCut = (int) round(($cfg['admin_flat'] ?? 0) + ($amount * (float) ($cfg['admin_rate'] ?? 0)));
        $adminCut = min($adminCut, $amount);

        $rawInterest = (int) round($amount * (float) ($cfg['monthly_rate'] ?? 0) * $months);
        if (! empty($cfg['cap_total_cost'])) {
            $maxInterest = max(0, $amount - $adminCut);
            $interestTotal = min($rawInterest, $maxInterest);
        } else {
            $interestTotal = $rawInterest;
        }

        $netReceived = max(0, $amount - $adminCut);
        $totalRepay = $amount + $interestTotal;
        $evaporated = $adminCut + $interestTotal;
        $evaporatedPct = $netReceived > 0 ? (int) round(($evaporated / $netReceived) * 100) : 0;
        $monthlyPay = (int) round($totalRepay / $months);

        // Relatable household impact conversions
        $ricePrice = max(1, (int) config('dompetsehat.impact.rice_price_per_kg', 15000));
        $schoolPerMonth = max(1, (int) config('dompetsehat.impact.school_allowance_per_month', 450000));
        $schoolPerDay = max(1, (int) config('dompetsehat.impact.school_allowance_per_day', 15000));

        $riceKg = max(1, (int) round($evaporated / $ricePrice));
        $schoolMonths = $evaporated / $schoolPerMonth;

        if ($schoolMonths < 0.7) {
            $days = max(2, (int) round($evaporated / $schoolPerDay));
            $schoolText = "{$days} hari";
        } else {
            $schoolText = CurrencyHelper::formatDecimalId($schoolMonths, 1).' bulan';
        }

        $leftHeightPct = $totalRepay > 0
            ? (int) max(18, min(96, round(($netReceived / $totalRepay) * 100)))
            : 100;

        $barSegments = $this->normalizeStackedSegments($netReceived, $adminCut, $interestTotal, $totalRepay);

        $safeNotice = match ($type) {
            'koperasi' => [
                'card_class' => 'card card-tint-primary',
                'emoji' => '🤝',
                'title_color' => 'var(--primary)',
                'title' => 'Pilihan Paling Ringan & Transparan',
                'desc' => 'Di Koperasi PKK/Cicilan Aman, uang yang menguap hanya '.CurrencyHelper::formatRp($evaporated).'. Jauh lebih tenang dibanding pinjol berbunga harian!',
            ],
            'legal' => [
                'card_class' => 'card card-tint-warning',
                'emoji' => '📋',
                'title_color' => '#B45309',
                'title' => 'Pinjol Legal Tetap Perlu Hati-Hati, Bu',
                'desc' => 'Meskipun terdaftar OJK dan tidak meneror kontak, bunga pinjol legal tetap cukup tinggi ('.CurrencyHelper::formatRp($evaporated).'). Gunakan hanya jika benar-benar darurat dan pastikan sanggup bayar tepat waktu.',
            ],
            default => null,
        };

        return [
            'amount' => $amount,
            'months' => $months,
            'type' => $type,
            'admin_cut' => $adminCut,
            'interest_total' => $interestTotal,
            'net_received' => $netReceived,
            'total_repay' => $totalRepay,
            'evaporated' => $evaporated,
            'evaporated_pct' => $evaporatedPct,
            'monthly_pay' => $monthlyPay,
            'rice_kg' => $riceKg,
            'school_text' => $schoolText,
            'badge_text' => $cfg['badge_text'],
            'badge_class' => $cfg['badge_class'],
            'box_tone' => $cfg['box_tone'],
            'bar_left_height_pct' => $leftHeightPct,
            'bar_segments' => $barSegments,
            'safe_notice' => $safeNotice,
            'formatted' => [
                'amount' => CurrencyHelper::formatRp($amount),
                'admin_cut' => '- '.CurrencyHelper::formatRp($adminCut),
                'net_received' => CurrencyHelper::formatRp($netReceived),
                'total_repay' => CurrencyHelper::formatRp($totalRepay),
                'evaporated' => CurrencyHelper::formatRp($evaporated),
                'monthly_pay' => CurrencyHelper::formatRp($monthlyPay).' / bln',
            ],
        ];
    }

    /**
     * Normalize principal, admin, and interest segments to sum EXACTLY to 100.
     *
     * @return array{principal_pct: int, admin_pct: int, interest_pct: int}
     */
    private function normalizeStackedSegments(int $principal, int $admin, int $interest, int $total): array
    {
        if ($total <= 0) {
            return [
                'principal_pct' => 100,
                'admin_pct' => 0,
                'interest_pct' => 0,
            ];
        }

        $exact = [
            'principal_pct' => ($principal / $total) * 100,
            'admin_pct' => ($admin / $total) * 100,
            'interest_pct' => ($interest / $total) * 100,
        ];

        $floored = [];
        $remainders = [];
        $sum = 0;

        foreach ($exact as $key => $value) {
            $floored[$key] = (int) floor($value);
            $remainders[$key] = $value - $floored[$key];
            $sum += $floored[$key];
        }

        $leftover = 100 - $sum;
        arsort($remainders);
        foreach (array_keys($remainders) as $key) {
            if ($leftover <= 0) {
                break;
            }
            $floored[$key]++;
            $leftover--;
        }

        // Ensure tiny non-zero segments remain visible (at least 1%) by taking from the largest segment
        $amounts = [
            'principal_pct' => $principal,
            'admin_pct' => $admin,
            'interest_pct' => $interest,
        ];

        foreach ($amounts as $key => $amt) {
            if ($amt > 0 && $floored[$key] === 0) {
                $largestKey = array_keys($floored, max($floored), true)[0];
                if ($floored[$largestKey] > 1) {
                    $floored[$key] = 1;
                    $floored[$largestKey]--;
                }
            }
        }

        return [
            'principal_pct' => $floored['principal_pct'],
            'admin_pct' => $floored['admin_pct'],
            'interest_pct' => $floored['interest_pct'],
        ];
    }
}
