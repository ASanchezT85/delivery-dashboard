<?php

declare(strict_types=1);

namespace DeliveryDashboard\Tests;

use DeliveryDashboard\Risk\RiskScorer;
use DeliveryDashboard\Risk\RiskSeverity;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class RiskScorerTest extends TestCase
{
    private RiskScorer $scorer;

    protected function setUp(): void
    {
        $this->scorer = new RiskScorer;
    }

    public function test_it_scores_probability_times_impact(): void
    {
        $result = $this->scorer->score(4, 5);

        $this->assertSame(20, $result['score']);
        $this->assertSame(RiskSeverity::Critical, $result['severity']);
    }

    public function test_severity_bands(): void
    {
        $this->assertSame(RiskSeverity::Low, $this->scorer->score(1, 2)['severity']);   // 2
        $this->assertSame(RiskSeverity::Medium, $this->scorer->score(2, 3)['severity']); // 6
        $this->assertSame(RiskSeverity::High, $this->scorer->score(3, 4)['severity']);   // 12
        $this->assertSame(RiskSeverity::Critical, $this->scorer->score(5, 5)['severity']); // 25
    }

    public function test_it_ranks_a_register_by_score_desc(): void
    {
        $ranked = $this->scorer->rank([
            ['title' => 'Minor', 'probability' => 1, 'impact' => 2],
            ['title' => 'Severe', 'probability' => 5, 'impact' => 5],
            ['title' => 'Moderate', 'probability' => 3, 'impact' => 3],
        ]);

        $this->assertSame('Severe', $ranked[0]['title']);
        $this->assertSame('Moderate', $ranked[1]['title']);
        $this->assertSame('Minor', $ranked[2]['title']);
        $this->assertSame(25, $ranked[0]['score']);
    }

    public function test_it_rejects_values_outside_one_to_five(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->scorer->score(0, 3);
    }
}
