<?php

namespace App\Services;

use App\Helpers\CurrencyHelper;

class FinancialHealthService
{
    public const DONUT_CIRCUMFERENCE = 376.99;

    public const GAUGE_ARC_LENGTH = 276.46;

    /**
     * Calculate household financial health metrics from monthly income, needs, and debt.
     *
     * @return array<string, mixed>
     */
    public function calculate(int $income, int $needs, int $debt): array
    {
        $income = max(0, $income);
        $needs = max(0, $needs);
        $debt = max(0, $debt);

        $safeRatio = (int) config('dompetsehat.debt_safe_ratio', 30);
        $dangerRatio = (int) config('dompetsehat.debt_danger_ratio', 40);
        $minSavingRatio = (int) config('dompetsehat.min_saving_ratio', 10);

        $remain = $income - $needs - $debt;
        $needsPct = $income > 0 ? (int) round(($needs / $income) * 100) : 0;
        $debtPct = $income > 0 ? (int) round(($debt / $income) * 100) : 0;
        $remainPct = $remain >= 0 ? max(0, 100 - $needsPct - $debtPct) : 0;

        $suggestedSaving = $remain > 0
            ? (int) min(100000, max(50000, round($remain * 0.1)))
            : 0;

        if ($remain < 0 || $debtPct > $dangerRatio) {
            $status = 'bahaya';
            $label = 'Bahaya';
            $subLabel = $remain < 0 ? 'Pengeluaran Melebihi Pemasukan' : 'Beban Cicilan Sangat Berat';
            $score = $remain < 0 ? 28 : max(30, 62 - $debtPct);
            $color = '#C93B3B';
            $pillClass = 'pill-bahaya';
            $tintClass = 'card-tint-danger';
            $emoji = '🚨';
            $alertTitle = $remain < 0
                ? 'Perhatian Bu! Keuangan Defisit Bulan Ini'
                : "Peringatan! Cicilan ({$debtPct}%) Melebihi Batas Aman {$safeRatio}%";
            $advice = $remain < 0
                ? 'Keuangan bulan ini kurang '.CurrencyHelper::formatRp(abs($remain)).'. Hindari tutup lubang pakai pinjol dan cek langkah ringankan beban sekarang ya, Bu.'
                : "Cicilan sudah {$debtPct}% dari pemasukan (jauh di atas batas aman {$safeRatio}%). Yuk atur ulang cicilan agar dapur keluarga tetap aman.";
            $showReduceBtn = true;
            $reduceBtnClass = 'btn btn-danger btn-block';
            $alertTitleColor = 'var(--danger)';
        } elseif ($debtPct > $safeRatio || ($income > 0 && $remain < ($income * ($minSavingRatio / 100)))) {
            $status = 'waspada';
            $label = 'Waspada';
            $subLabel = $debtPct > $safeRatio ? "Cicilan Lewati Batas Aman {$safeRatio}%" : 'Sisa Tabungan Mulai Tipis';
            $score = $debtPct > $safeRatio ? 58 : 64;
            $color = '#D97706';
            $pillClass = 'pill-waspada';
            $tintClass = 'card-tint-warning';
            $emoji = '⚠️';
            $alertTitle = $debtPct > $safeRatio
                ? "Waspada! Cicilan ({$debtPct}%) Melewati Batas Aman {$safeRatio}%"
                : 'Waspada, Sisa Dana Darurat Mulai Tipis';
            $advice = $debtPct > $safeRatio
                ? "Porsi cicilan {$debtPct}% sudah lewat batas aman {$safeRatio}%. Tahan dulu ambil cicilan baru dan lihat tips kurangi beban ya, Bu."
                : 'Sisa uang bulan ini tinggal '.CurrencyHelper::formatRp($remain).'. Coba kurangi belanja non-pokok sedikit agar ada pegangan dana darurat.';
            $showReduceBtn = $debtPct > $safeRatio;
            $reduceBtnClass = 'btn btn-secondary btn-block';
            $alertTitleColor = '#B45309';
        } else {
            $status = 'sehat';
            $label = 'Sehat';
            $subLabel = 'Keuangan Aman & Terjaga';
            $score = (int) min(96, max(76, round(92 - $debtPct * 0.5)));
            $color = '#1B7F5C';
            $pillClass = 'pill-sehat';
            $tintClass = 'card-tint-primary';
            $emoji = '🌿';
            $alertTitle = 'Bagus, Bu! Cicilan Masih di Batas Aman';
            $advice = "Alhamdulillah, porsi cicilan masih {$debtPct}% (aman di bawah {$safeRatio}%). Sisihkan ".CurrencyHelper::formatRp($suggestedSaving).' untuk dana darurat PKK ya, Bu!';
            $showReduceBtn = false;
            $reduceBtnClass = 'btn btn-secondary btn-block';
            $alertTitleColor = 'var(--primary)';
        }

        $totalBase = $remain < 0 ? max(1, $needs + $debt) : max(1, $income);
        $needsLen = round(($needs / $totalBase) * self::DONUT_CIRCUMFERENCE, 2);
        $debtLen = round(($debt / $totalBase) * self::DONUT_CIRCUMFERENCE, 2);
        $remainLen = $remain > 0 ? round(($remain / $totalBase) * self::DONUT_CIRCUMFERENCE, 2) : 0.0;
        $gaugeDashoffset = round(self::GAUGE_ARC_LENGTH * (1 - $score / 100), 2);

        $alertDesc = $status === 'sehat'
            ? "Total cicilan keluarga masih di bawah {$safeRatio}% pemasukan. Sisa uang ".CurrencyHelper::formatRp($remain).' bisa dibagi untuk tabungan darurat PKK dan kebutuhan mendadak.'
            : $advice;

        return [
            'income' => $income,
            'needs' => $needs,
            'debt' => $debt,
            'remain' => $remain,
            'needs_pct' => $needsPct,
            'debt_pct' => $debtPct,
            'remain_pct' => $remainPct,
            'status' => $status,
            'label' => $label,
            'sub_label' => $subLabel,
            'score' => $score,
            'color' => $color,
            'pill_class' => $pillClass,
            'tint_class' => $tintClass,
            'advice' => $advice,
            'alert_desc' => $alertDesc,
            'suggested_saving' => $suggestedSaving,
            'emoji' => $emoji,
            'alert_title' => $alertTitle,
            'alert_title_color' => $alertTitleColor,
            'show_reduce_btn' => $showReduceBtn,
            'reduce_btn_class' => $reduceBtnClass,
            'safe_ratio' => $safeRatio,
            'danger_ratio' => $dangerRatio,
            'donut' => [
                'circumference' => self::DONUT_CIRCUMFERENCE,
                'needs_len' => $needsLen,
                'debt_len' => $debtLen,
                'remain_len' => $remainLen,
                'debt_offset' => round(-$needsLen, 2),
                'remain_offset' => round(-($needsLen + $debtLen), 2),
            ],
            'gauge_arc_length' => self::GAUGE_ARC_LENGTH,
            'gauge_dashoffset' => $gaugeDashoffset,
            'formatted' => [
                'income' => CurrencyHelper::formatRp($income),
                'income_short' => CurrencyHelper::formatRpShort($income),
                'needs' => CurrencyHelper::formatRp($needs),
                'debt' => CurrencyHelper::formatRp($debt),
                'remain' => CurrencyHelper::formatRp($remain),
                'remain_short' => CurrencyHelper::formatRpShort($remain),
                'suggested_saving' => CurrencyHelper::formatRp($suggestedSaving),
            ],
        ];
    }
}
