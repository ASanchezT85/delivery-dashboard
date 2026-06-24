<?php

declare(strict_types=1);

namespace DeliveryDashboard\Tests;

use DeliveryDashboard\Burndown\BurndownCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class BurndownCalculatorTest extends TestCase
{
    private BurndownCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new BurndownCalculator;
    }

    public function test_ideal_line_is_linear_from_scope_to_zero(): void
    {
        $result = $this->calculator->compute(100, 10, [100]);

        $this->assertSame(100.0, $result['ideal'][0]);
        $this->assertSame(50.0, $result['ideal'][5]);
        $this->assertSame(0.0, $result['ideal'][10]);
    }

    public function test_on_pace_team_is_on_track(): void
    {
        // 100 points over 10 days, 50 remaining at day 5 = exactly on the ideal line.
        $result = $this->calculator->compute(100, 10, [100, 90, 80, 70, 60, 50]);

        $this->assertTrue($result['onTrack']);
    }

    public function test_slow_team_is_not_on_track_and_projects_a_slip(): void
    {
        // After 5 days only 30 done (70 remaining) → behind, projects > 10 days.
        $result = $this->calculator->compute(100, 10, [100, 95, 90, 85, 78, 70]);

        $this->assertFalse($result['onTrack']);
        $this->assertNotNull($result['projectedCompletionDay']);
        $this->assertGreaterThan(10.0, $result['projectedCompletionDay']);
    }

    public function test_no_progress_cannot_be_projected(): void
    {
        $result = $this->calculator->compute(100, 10, [100, 100, 100]);

        $this->assertNull($result['projectedCompletionDay']);
    }

    public function test_it_rejects_invalid_scope(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->calculator->compute(0, 10, [0]);
    }
}
