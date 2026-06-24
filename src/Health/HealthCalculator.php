<?php

declare(strict_types=1);

namespace DeliveryDashboard\Health;

use InvalidArgumentException;

/**
 * Derives a RAG delivery status by comparing how much work is done against
 * how much of the schedule has elapsed. A project that is behind its expected
 * pace drifts from green → amber → red as the gap widens.
 */
final class HealthCalculator
{
    /**
     * @param  float  $atRiskThreshold  Schedule gap (0..1) that flips green → amber.
     * @param  float  $offTrackThreshold  Schedule gap (0..1) that flips amber → red.
     */
    public function __construct(
        private readonly float $atRiskThreshold = 0.10,
        private readonly float $offTrackThreshold = 0.25,
    ) {
        if ($atRiskThreshold <= 0.0 || $offTrackThreshold <= $atRiskThreshold) {
            throw new InvalidArgumentException('Thresholds must be positive and off-track must exceed at-risk.');
        }
    }

    /**
     * @param  float  $percentComplete  Work completed, 0..1.
     * @param  float  $percentTimeElapsed  Schedule elapsed, 0..1.
     */
    public function evaluate(float $percentComplete, float $percentTimeElapsed): HealthStatus
    {
        $this->assertRatio($percentComplete, 'percentComplete');
        $this->assertRatio($percentTimeElapsed, 'percentTimeElapsed');

        // Ahead of or on pace.
        $gap = $percentTimeElapsed - $percentComplete;

        if ($gap <= $this->atRiskThreshold) {
            return HealthStatus::OnTrack;
        }

        if ($gap <= $this->offTrackThreshold) {
            return HealthStatus::AtRisk;
        }

        return HealthStatus::OffTrack;
    }

    private function assertRatio(float $value, string $name): void
    {
        if ($value < 0.0 || $value > 1.0) {
            throw new InvalidArgumentException(sprintf('%s must be between 0 and 1.', $name));
        }
    }
}
