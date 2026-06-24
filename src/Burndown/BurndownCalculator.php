<?php

declare(strict_types=1);

namespace DeliveryDashboard\Burndown;

use InvalidArgumentException;

/**
 * Builds the data behind a burndown chart: the ideal (linear) remaining-work
 * line, the actual remaining line, and a projected completion day based on the
 * average velocity observed so far.
 */
final class BurndownCalculator
{
    /**
     * @param  array<int, int|float>  $actualRemaining  Remaining work per elapsed day (index 0 = start).
     * @return array{ideal: array<int, float>, actual: array<int, float>, projectedCompletionDay: float|null, onTrack: bool}
     */
    public function compute(int $totalScope, int $totalDays, array $actualRemaining): array
    {
        if ($totalScope <= 0) {
            throw new InvalidArgumentException('Total scope must be greater than zero.');
        }

        if ($totalDays <= 0) {
            throw new InvalidArgumentException('Total days must be greater than zero.');
        }

        $ideal = [];
        for ($day = 0; $day <= $totalDays; $day++) {
            $ideal[$day] = round($totalScope - ($totalScope / $totalDays) * $day, 4);
        }

        $actual = array_map(static fn (int|float $value): float => (float) $value, array_values($actualRemaining));

        return [
            'ideal' => $ideal,
            'actual' => $actual,
            'projectedCompletionDay' => $this->projectCompletion($totalScope, $actual),
            'onTrack' => $this->isOnTrack($ideal, $actual),
        ];
    }

    /**
     * @param  array<int, float>  $actual
     */
    private function projectCompletion(int $totalScope, array $actual): ?float
    {
        $elapsedDays = count($actual) - 1;

        if ($elapsedDays < 1) {
            return null;
        }

        $done = $totalScope - $actual[$elapsedDays];
        $velocity = $done / $elapsedDays;

        if ($velocity <= 0.0) {
            return null; // no progress yet — cannot project.
        }

        $remaining = $actual[$elapsedDays];

        return round($elapsedDays + $remaining / $velocity, 2);
    }

    /**
     * On track when the latest actual remaining is at or below the ideal line.
     *
     * @param  array<int, float>  $ideal
     * @param  array<int, float>  $actual
     */
    private function isOnTrack(array $ideal, array $actual): bool
    {
        $day = count($actual) - 1;

        if ($day < 0) {
            return true;
        }

        return $actual[$day] <= ($ideal[$day] ?? 0.0) + 1e-9;
    }
}
