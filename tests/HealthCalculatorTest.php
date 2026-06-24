<?php

declare(strict_types=1);

namespace DeliveryDashboard\Tests;

use DeliveryDashboard\Health\HealthCalculator;
use DeliveryDashboard\Health\HealthStatus;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class HealthCalculatorTest extends TestCase
{
    private HealthCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new HealthCalculator;
    }

    public function test_ahead_of_schedule_is_on_track(): void
    {
        $this->assertSame(HealthStatus::OnTrack, $this->calculator->evaluate(0.60, 0.50));
    }

    public function test_on_pace_is_on_track(): void
    {
        $this->assertSame(HealthStatus::OnTrack, $this->calculator->evaluate(0.50, 0.50));
    }

    public function test_small_slip_is_at_risk(): void
    {
        // 18-point gap → amber.
        $this->assertSame(HealthStatus::AtRisk, $this->calculator->evaluate(0.42, 0.60));
    }

    public function test_large_slip_is_off_track(): void
    {
        // 40-point gap → red.
        $this->assertSame(HealthStatus::OffTrack, $this->calculator->evaluate(0.40, 0.80));
    }

    public function test_status_exposes_label_and_color(): void
    {
        $this->assertSame('amber', HealthStatus::AtRisk->color());
        $this->assertSame('Off track', HealthStatus::OffTrack->label());
    }

    public function test_it_rejects_out_of_range_ratios(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->calculator->evaluate(1.4, 0.5);
    }
}
