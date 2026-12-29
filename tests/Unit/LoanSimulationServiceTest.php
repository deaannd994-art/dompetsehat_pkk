<?php

namespace Tests\Unit;

use App\Services\LoanSimulationService;
use Tests\TestCase;

class LoanSimulationServiceTest extends TestCase
{
    private LoanSimulationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new LoanSimulationService;
    }

    public function test_illegal_default_simulation_matches_exact_numbers(): void
    {
        $res = $this->service->simulate(3000000, 3, 'ilegal');

        $this->assertSame(600000, $res['admin_cut']);
        $this->assertSame(2700000, $res['interest_total']);
        $this->assertSame(2400000, $res['net_received']);
        $this->assertSame(5700000, $res['total_repay']);
        $this->assertSame(3300000, $res['evaporated']);
        $this->assertSame(138, $res['evaporated_pct']);
        $this->assertSame(1900000, $res['monthly_pay']);
        $this->assertSame(220, $res['rice_kg']);
        $this->assertSame('7,3 bulan', $res['school_text']);
    }

    public function test_legal_loan_caps_total_cost_at_100_percent_principal(): void
    {
        $res = $this->service->simulate(3000000, 12, 'legal');

        $this->assertSame(150000, $res['admin_cut']);
        $this->assertLessThanOrEqual(3000000, $res['admin_cut'] + $res['interest_total']);
        $this->assertSame(2850000, $res['interest_total']);
        $this->assertSame(3000000, $res['evaporated']);
    }

    public function test_koperasi_loan_calculates_light_interest(): void
    {
        $res = $this->service->simulate(3000000, 6, 'koperasi');

        $this->assertSame(25000, $res['admin_cut']);
        $this->assertSame(180000, $res['interest_total']);
        $this->assertSame(2975000, $res['net_received']);
        $this->assertSame(3180000, $res['total_repay']);
        $this->assertSame(205000, $res['evaporated']);
    }

    public function test_stacked_bar_segments_always_sum_exactly_to_100(): void
    {
        $types = ['koperasi', 'legal', 'ilegal'];

        foreach ($types as $type) {
            for ($amount = 1000000; $amount <= 10000000; $amount += 1000000) {
                for ($months = 1; $months <= 12; $months++) {
                    $res = $this->service->simulate($amount, $months, $type);
                    $seg = $res['bar_segments'];
                    $sum = $seg['principal_pct'] + $seg['admin_pct'] + $seg['interest_pct'];

                    $this->assertSame(
                        100,
                        $sum,
                        "Expected exact sum 100 for {$type}, amount={$amount}, months={$months}, got {$sum}"
                    );
                }
            }
        }
    }
}
