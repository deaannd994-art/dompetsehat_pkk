<?php

namespace App\Services;

use App\Helpers\CurrencyHelper;
use App\Models\PkkGroup;
use App\Models\SavingDeposit;
use App\Models\SavingWeek;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class SavingsChallengeService
{
    public function __construct(
        private readonly FinancialHealthService $healthService
    ) {}

    /**
     * Build complete savings challenge summary for authenticated user OR guest session.
     *
     * @return array<string, mixed>
     */
    public function summary(?User $user, int $debtPct): array
    {
        $totalWeeks = (int) config('dompetsehat.savings.total_weeks', 12);
        $starsPerWeek = (int) config('dompetsehat.savings.stars_per_week', 50);
        $bonusStars = (int) config('dompetsehat.savings.weekly_target_bonus_stars', 25);
        $ratuThreshold = (int) config('dompetsehat.savings.ratu_celengan_threshold', 50000);
        $konsistenThreshold = (int) config('dompetsehat.savings.konsisten_weeks_threshold', 4);

        if ($user) {
            $weeklyTarget = max(1000, (int) ($user->weekly_target ?: config('dompetsehat.savings.default_weekly_target', 100000)));
            $completedWeeks = $user->savingWeeks()
                ->where('is_completed', true)
                ->orderBy('week_number')
                ->pluck('week_number')
                ->map(fn ($w) => (int) $w)
                ->all();

            $depositsByWeek = $user->savingDeposits()
                ->selectRaw('week_number, SUM(amount) as total')
                ->groupBy('week_number')
                ->pluck('total', 'week_number')
                ->map(fn ($v) => (int) $v)
                ->all();

            $sharedToWa = $user->shared_wa_at !== null;
            $userGroupId = $user->pkk_group_id;
            $userName = $user->name;
            $isGuest = false;
        } else {
            $guestState = $this->getGuestState();
            $weeklyTarget = (int) $guestState['weekly_target'];
            $completedWeeks = array_values(array_map('intval', $guestState['completed_weeks']));
            sort($completedWeeks);
            $depositsByWeek = $guestState['deposits_by_week'];
            $sharedToWa = (bool) $guestState['shared_to_wa'];
            $userGroupId = null;
            $userName = 'Ibu';
            $isGuest = true;
        }

        // First uncompleted week (1..12); if all complete, keep 12 for display context
        $currentWeek = 1;
        for ($w = 1; $w <= $totalWeeks; $w++) {
            if (! in_array($w, $completedWeeks, true)) {
                $currentWeek = $w;
                break;
            }
            $currentWeek = $totalWeeks + 1;
        }
        $activeDisplayWeek = $currentWeek > $totalWeeks ? $totalWeeks : $currentWeek;

        $savedCurrentWeek = (int) ($depositsByWeek[$activeDisplayWeek] ?? 0);
        if ($currentWeek > $totalWeeks) {
            $savedCurrentWeek = max($savedCurrentWeek, $weeklyTarget);
        }

        $weeklyPct = min(100, (int) round(($savedCurrentWeek / max(1, $weeklyTarget)) * 100));
        $weeklyRemaining = max(0, $weeklyTarget - $savedCurrentWeek);
        $streakCount = count($completedWeeks);
        $stars = ($streakCount * $starsPerWeek) + ($savedCurrentWeek >= $weeklyTarget ? $bonusStars : 0);

        $weeksCalendar = [];
        for ($w = 1; $w <= $totalWeeks; $w++) {
            $isDone = in_array($w, $completedWeeks, true);
            $isCurrent = ! $isDone && $w === $currentWeek;
            $weeksCalendar[] = [
                'week_number' => $w,
                'is_completed' => $isDone,
                'is_current' => $isCurrent,
                'deposited' => (int) ($depositsByWeek[$w] ?? 0),
                'tile_class' => $isDone ? 'done' : ($isCurrent ? 'current' : 'upcoming'),
            ];
        }

        $badges = [
            [
                'key' => 'pejuang_tanpa_utang',
                'emoji' => '🛡️',
                'name' => 'Pejuang Tanpa Utang',
                'desc' => $debtPct <= 30 ? 'Cicilan terjaga aman di bawah 30%' : 'Turunkan cicilan ≤ 30% untuk membuka',
                'unlocked' => $debtPct <= 30,
            ],
            [
                'key' => 'ratu_celengan',
                'emoji' => '👑',
                'name' => 'Ratu Celengan',
                'desc' => 'Rutin menyisihkan dana darurat keluarga',
                'unlocked' => $savedCurrentWeek >= $ratuThreshold || array_sum($depositsByWeek) >= $ratuThreshold,
            ],
            [
                'key' => 'konsisten_1_bulan',
                'emoji' => '🔥',
                'name' => 'Konsisten 1 Bulan',
                'desc' => min($konsistenThreshold, $streakCount)."/{$konsistenThreshold} minggu berturut-turut tercapai",
                'unlocked' => $streakCount >= $konsistenThreshold,
            ],
            [
                'key' => 'duta_literasi',
                'emoji' => '📣',
                'name' => 'Duta Literasi PKK',
                'desc' => $sharedToWa ? 'Sudah ajak ibu-ibu di Grup WA!' : 'Bagikan kartu semangat ke WA PKK',
                'unlocked' => $sharedToWa,
            ],
        ];
        $unlockedCount = count(array_filter($badges, fn ($b) => $b['unlocked']));

        // Live DB community totals (strictly privacy-safe: NO personal amounts exposed)
        $groups = PkkGroup::query()
            ->where('is_active', true)
            ->withSum('savingDeposits as deposits_sum_amount', 'amount')
            ->withCount(['savingDeposits as active_depositors_count' => fn ($q) => $q->select(DB::raw('COUNT(DISTINCT user_id)'))])
            ->get();

        $leaderboard = $groups->map(function (PkkGroup $g) use ($userGroupId) {
            $total = $g->totalCollected();
            $pct = $g->target_amount > 0 ? min(100, (int) round(($total / $g->target_amount) * 100)) : 0;

            return [
                'id' => $g->id,
                'name' => $g->name,
                'slug' => $g->slug,
                'total' => $total,
                'target' => (int) $g->target_amount,
                'pct' => $pct,
                'active_members' => $g->activeMemberCount(),
                'is_mine' => $userGroupId !== null && $g->id === $userGroupId,
            ];
        })->sortByDesc('pct')->values()->all();

        $rankLabels = [
            1 => ['label' => 'Paling Kompak', 'class' => 'pill-amber', 'medal' => '🥇'],
            2 => ['label' => 'Konsisten', 'class' => 'pill-sehat', 'medal' => '🥈'],
            3 => ['label' => 'Naik Cepat', 'class' => 'pill-neutral', 'medal' => '🥉'],
        ];

        foreach ($leaderboard as $idx => &$row) {
            $rank = $idx + 1;
            $row['rank'] = $rank;
            $row['medal'] = $rankLabels[$rank]['medal'] ?? (string) $rank;
            $row['badge_label'] = $rankLabels[$rank]['label'] ?? 'Semangat!';
            $row['badge_class'] = $rankLabels[$rank]['class'] ?? 'pill-neutral';
        }
        unset($row);

        $community = null;
        if ($userGroupId !== null) {
            foreach ($leaderboard as $row) {
                if ($row['id'] === $userGroupId) {
                    $community = $row;
                    break;
                }
            }
        }
        if ($community === null) {
            $community = $leaderboard[0] ?? [
                'id' => null,
                'name' => 'Kelompok PKK & Keluarga',
                'slug' => 'kelompok-pkk-keluarga',
                'total' => 0,
                'target' => 10000000,
                'pct' => 0,
                'active_members' => 0,
                'is_mine' => false,
                'rank' => 1,
                'medal' => '🥇',
                'badge_label' => 'Kompak',
                'badge_class' => 'pill-amber',
            ];
        }

        // Add guest session deposit delta ONLY for visual preview in guest mode
        if ($isGuest) {
            $guestExtra = array_sum($depositsByWeek);
            $community['total'] += $guestExtra;
            $community['pct'] = $community['target'] > 0
                ? min(100, (int) round(($community['total'] / $community['target']) * 100))
                : 0;
        }

        $groupName = $community['name'];
        $groupTag = Str::of($groupName)->studly()->replaceMatches('/[^A-Za-z0-9]/', '')->toString();
        $waText = "Assalamu'alaikum Ibu-ibu {$groupName} 🌸\n\n"
            ."Alhamdulillah {$userName} sudah konsisten menabung {$streakCount} minggu berturut-turut di Tantangan DompetSehat PKK! 🔥\n\n"
            ."Target Dana Darurat {$groupName} sekarang sudah {$community['pct']}%. Yuk semangat nabung sesuai kemampuan masing-masing biar keluarga tenang & bebas pinjol! 💚\n"
            ."#DompetSehatPKK #KeluargaBebasPinjol";

        return [
            'is_guest' => $isGuest,
            'user_name' => $userName,
            'current_week' => $currentWeek,
            'active_display_week' => $activeDisplayWeek,
            'saved_current_week' => $savedCurrentWeek,
            'weekly_target' => $weeklyTarget,
            'weekly_pct' => $weeklyPct,
            'weekly_remaining' => $weeklyRemaining,
            'completed_weeks' => $completedWeeks,
            'streak_count' => $streakCount,
            'stars' => $stars,
            'badges' => $badges,
            'unlocked_count' => $unlockedCount,
            'total_badges' => count($badges),
            'weeks_calendar' => $weeksCalendar,
            'community' => $community,
            'leaderboard' => $leaderboard,
            'shared_to_wa' => $sharedToWa,
            'wa_text' => $waText,
            'group_tag' => $groupTag !== '' ? $groupTag : 'DompetSehatPKK',
            'formatted' => [
                'saved_current_week' => CurrencyHelper::formatRp($savedCurrentWeek),
                'weekly_target' => CurrencyHelper::formatRp($weeklyTarget),
                'weekly_remaining' => CurrencyHelper::formatRp($weeklyRemaining),
                'community_total' => CurrencyHelper::formatRp($community['total']),
                'community_target' => CurrencyHelper::formatRp($community['target']),
            ],
        ];
    }

    /**
     * Record a savings deposit transactionally with zero double-counting.
     *
     * @return array{deposit: SavingDeposit, week_completed: bool, week_number: int, week_total: int}
     */
    public function recordDeposit(User $user, int $amount, ?int $weekNumber = null, ?string $note = null): array
    {
        $min = (int) config('dompetsehat.savings.min_deposit', 1000);
        $max = (int) config('dompetsehat.savings.max_deposit', 50000000);
        $totalWeeks = (int) config('dompetsehat.savings.total_weeks', 12);

        if ($amount < $min || $amount > $max) {
            throw new InvalidArgumentException('Nominal setoran harus antara '.CurrencyHelper::formatRp($min).' sampai '.CurrencyHelper::formatRp($max).'.');
        }

        if (! $user->pkk_group_id) {
            $fallbackGroup = PkkGroup::query()->where('is_active', true)->orderBy('id')->firstOrFail();
            $user->forceFill(['pkk_group_id' => $fallbackGroup->id])->save();
        }

        return DB::transaction(function () use ($user, $amount, $weekNumber, $note, $totalWeeks) {
            $targetWeek = $weekNumber;
            if ($targetWeek === null) {
                $completed = SavingWeek::query()
                    ->where('user_id', $user->id)
                    ->where('is_completed', true)
                    ->pluck('week_number')
                    ->map(fn ($w) => (int) $w)
                    ->all();

                $targetWeek = $totalWeeks;
                for ($w = 1; $w <= $totalWeeks; $w++) {
                    if (! in_array($w, $completed, true)) {
                        $targetWeek = $w;
                        break;
                    }
                }
            }

            if ($targetWeek < 1 || $targetWeek > $totalWeeks) {
                throw new InvalidArgumentException("Nomor minggu harus antara 1 sampai {$totalWeeks}.");
            }

            $deposit = SavingDeposit::create([
                'user_id' => $user->id,
                'pkk_group_id' => $user->pkk_group_id,
                'week_number' => $targetWeek,
                'amount' => $amount,
                'deposited_at' => now()->toDateString(),
                'note' => $note !== null && trim($note) !== '' ? Str::limit(trim($note), 120, '') : null,
            ]);

            $weekTotal = (int) SavingDeposit::query()
                ->where('user_id', $user->id)
                ->where('week_number', $targetWeek)
                ->sum('amount');

            $weeklyTarget = max(1000, (int) ($user->weekly_target ?: config('dompetsehat.savings.default_weekly_target', 100000)));
            $weekCompleted = false;

            if ($weekTotal >= $weeklyTarget) {
                SavingWeek::updateOrCreate(
                    ['user_id' => $user->id, 'week_number' => $targetWeek],
                    [
                        'is_completed' => true,
                        'completed_at' => now(),
                    ]
                );
                $weekCompleted = true;
            } else {
                SavingWeek::firstOrCreate(
                    ['user_id' => $user->id, 'week_number' => $targetWeek],
                    [
                        'is_completed' => false,
                        'completed_at' => null,
                    ]
                );
            }

            return [
                'deposit' => $deposit,
                'week_completed' => $weekCompleted,
                'week_number' => $targetWeek,
                'week_total' => $weekTotal,
            ];
        });
    }

    /**
     * Toggle a week's completed checkbox without deleting real deposit history.
     */
    public function toggleWeek(User $user, int $weekNumber): bool
    {
        $totalWeeks = (int) config('dompetsehat.savings.total_weeks', 12);
        if ($weekNumber < 1 || $weekNumber > $totalWeeks) {
            throw new InvalidArgumentException("Nomor minggu harus antara 1 sampai {$totalWeeks}.");
        }

        return DB::transaction(function () use ($user, $weekNumber) {
            $row = SavingWeek::query()
                ->where('user_id', $user->id)
                ->where('week_number', $weekNumber)
                ->lockForUpdate()
                ->first();

            if (! $row) {
                SavingWeek::create([
                    'user_id' => $user->id,
                    'week_number' => $weekNumber,
                    'is_completed' => true,
                    'completed_at' => now(),
                ]);

                return true;
            }

            $newState = ! $row->is_completed;
            $row->update([
                'is_completed' => $newState,
                'completed_at' => $newState ? now() : null,
            ]);

            return $newState;
        });
    }

    /**
     * Record a guest deposit in session.
     *
     * @return array{week_completed: bool, week_number: int, week_total: int}
     */
    public function recordGuestDeposit(int $amount, ?int $weekNumber = null): array
    {
        $totalWeeks = (int) config('dompetsehat.savings.total_weeks', 12);
        $state = $this->getGuestState();
        $completed = array_map('intval', $state['completed_weeks']);

        $targetWeek = $weekNumber;
        if ($targetWeek === null) {
            $targetWeek = $totalWeeks;
            for ($w = 1; $w <= $totalWeeks; $w++) {
                if (! in_array($w, $completed, true)) {
                    $targetWeek = $w;
                    break;
                }
            }
        }

        $targetWeek = max(1, min($totalWeeks, $targetWeek));
        $current = (int) ($state['deposits_by_week'][$targetWeek] ?? 0);
        $newTotal = $current + $amount;
        $state['deposits_by_week'][$targetWeek] = $newTotal;

        $weekCompleted = false;
        if ($newTotal >= $state['weekly_target'] && ! in_array($targetWeek, $completed, true)) {
            $completed[] = $targetWeek;
            sort($completed);
            $state['completed_weeks'] = $completed;
            $weekCompleted = true;
        }

        session(['guest_savings' => $state]);

        return [
            'week_completed' => $weekCompleted,
            'week_number' => $targetWeek,
            'week_total' => $newTotal,
        ];
    }

    /**
     * Toggle a guest saving week in session.
     */
    public function toggleGuestWeek(int $weekNumber): bool
    {
        $totalWeeks = (int) config('dompetsehat.savings.total_weeks', 12);
        if ($weekNumber < 1 || $weekNumber > $totalWeeks) {
            throw new InvalidArgumentException("Nomor minggu harus antara 1 sampai {$totalWeeks}.");
        }

        $state = $this->getGuestState();
        $completed = array_map('intval', $state['completed_weeks']);
        $idx = array_search($weekNumber, $completed, true);

        if ($idx !== false) {
            unset($completed[$idx]);
            $state['completed_weeks'] = array_values($completed);
            $newState = false;
        } else {
            $completed[] = $weekNumber;
            sort($completed);
            $state['completed_weeks'] = $completed;
            $newState = true;
        }

        session(['guest_savings' => $state]);

        return $newState;
    }

    /**
     * @return array{weekly_target: int, completed_weeks: list<int>, deposits_by_week: array<int, int>, shared_to_wa: bool}
     */
    public function getGuestState(): array
    {
        $default = [
            'weekly_target' => (int) config('dompetsehat.savings.default_weekly_target', 100000),
            'completed_weeks' => [],
            'deposits_by_week' => [],
            'shared_to_wa' => false,
        ];

        $stored = session('guest_savings');
        if (! is_array($stored)) {
            return $default;
        }

        return [
            'weekly_target' => (int) ($stored['weekly_target'] ?? $default['weekly_target']),
            'completed_weeks' => array_values(array_map('intval', $stored['completed_weeks'] ?? [])),
            'deposits_by_week' => $stored['deposits_by_week'] ?? [],
            'shared_to_wa' => (bool) ($stored['shared_to_wa'] ?? false),
        ];
    }

    /**
     * Helper to resolve user/guest latest debt ratio for badge calculation.
     */
    public function resolveDebtPct(?User $user): int
    {
        if ($user && $user->latestFinancialCheck) {
            return (int) $user->latestFinancialCheck->debt_pct;
        }

        $guestHealth = session('guest_health');
        if (is_array($guestHealth)) {
            $res = $this->healthService->calculate(
                (int) ($guestHealth['income'] ?? config('dompetsehat.defaults.income')),
                (int) ($guestHealth['needs'] ?? config('dompetsehat.defaults.needs')),
                (int) ($guestHealth['debt'] ?? config('dompetsehat.defaults.debt')),
            );

            return (int) $res['debt_pct'];
        }

        $res = $this->healthService->calculate(
            (int) config('dompetsehat.defaults.income'),
            (int) config('dompetsehat.defaults.needs'),
            (int) config('dompetsehat.defaults.debt'),
        );

        return (int) $res['debt_pct'];
    }
}
