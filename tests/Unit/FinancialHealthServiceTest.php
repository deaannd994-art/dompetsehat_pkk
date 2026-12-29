<?php

namespace Tests\Unit;

use App\Services\FinancialHealthService;
use Tests\TestCase;

class FinancialHealthServiceTest extends TestCase
{
    private FinancialHealthService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new FinancialHealthService;
    }

    public function test_default_healthy_scenario_matches_prototype(): void
    {
        $res = $this->service->calculate(4500000, 2700000, 900000);

        $this->assertSame(900000, $res['remain']);
        $this->assertSame(60, $res['needs_pct']);
        $this->assertSame(20, $res['debt_pct']);
        $this->assertSame(20, $res['remain_pct']);
        $this->assertSame(82, $res['score']);
        $this->assertSame('sehat', $res['status']);
        $this->assertSame('Sehat', $res['label']);
        $this->assertSame(90000, $res['suggested_saving']);
        $this->assertFalse($res['show_reduce_btn']);
    }

    public function test_warning_preset_debt_35_percent(): void
    {
        $res = $this->service->calculate(4000000, 2300000, 1400000);

        $this->assertSame(300000, $res['remain']);
        $this->assertSame(35, $res['debt_pct']);
        $this->assertSame(58, $res['score']);
        $this->assertSame('waspada', $res['status']);
        $this->assertSame('Waspada', $res['label']);
        $this->assertTrue($res['show_reduce_btn']);
    }

    public function test_danger_deficit_preset_debt_50_percent(): void
    {
        $res = $this->service->calculate(4000000, 2400000, 2000000);

        $this->assertSame(-400000, $res['remain']);
        $this->assertSame('-Rp400.000', $res['formatted']['remain']);
        $this->assertSame(50, $res['debt_pct']);
        $this->assertSame(28, $res['score']);
        $this->assertSame('bahaya', $res['status']);
        $this->assertSame('Bahaya', $res['label']);
        $this->assertTrue($res['show_reduce_btn']);
    }

    public function test_zero_debt_edge_case(): void
    {
        $res = $this->service->calculate(4500000, 2500000, 0);

        $this->assertSame(0, $res['debt_pct']);
        $this->assertSame(2000000, $res['remain']);
        $this->assertSame(92, $res['score']);
        $this->assertSame('sehat', $res['status']);
    }
}
