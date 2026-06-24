<?php

declare(strict_types=1);

namespace DeliveryDashboard\Risk;

use InvalidArgumentException;

/**
 * Scores delivery risks on the classic probability × impact matrix (1–5 each)
 * and ranks a register so the highest-severity risks surface first.
 */
final class RiskScorer
{
    /**
     * @return array{score: int, severity: RiskSeverity}
     */
    public function score(int $probability, int $impact): array
    {
        $this->assertScale($probability, 'probability');
        $this->assertScale($impact, 'impact');

        $score = $probability * $impact;

        $severity = match (true) {
            $score >= 15 => RiskSeverity::Critical,
            $score >= 10 => RiskSeverity::High,
            $score >= 5 => RiskSeverity::Medium,
            default => RiskSeverity::Low,
        };

        return ['score' => $score, 'severity' => $severity];
    }

    /**
     * Rank a register (highest score first) and attach score + severity.
     *
     * @param  array<int, array{title: string, probability: int, impact: int}>  $risks
     * @return array<int, array{title: string, probability: int, impact: int, score: int, severity: RiskSeverity}>
     */
    public function rank(array $risks): array
    {
        $scored = array_map(function (array $risk): array {
            $result = $this->score($risk['probability'], $risk['impact']);

            return [...$risk, 'score' => $result['score'], 'severity' => $result['severity']];
        }, $risks);

        usort($scored, static fn (array $a, array $b): int => $b['score'] <=> $a['score']);

        return $scored;
    }

    private function assertScale(int $value, string $name): void
    {
        if ($value < 1 || $value > 5) {
            throw new InvalidArgumentException(sprintf('%s must be between 1 and 5.', $name));
        }
    }
}
