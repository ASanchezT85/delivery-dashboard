# Delivery Dashboard

[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4)](https://www.php.net/)
[![License: MIT](https://img.shields.io/badge/license-MIT-green)](LICENSE)

The decision engine behind a delivery dashboard for a **Delivery Lead**: it
answers the three questions you ask in every status meeting —

1. **Is this project on track?** (RAG health from progress vs schedule)
2. **What should I worry about first?** (a ranked probability × impact risk register)
3. **When will it actually finish?** (burndown with projected completion)

The hard logic is implemented and **fully tested**; the README's roadmap shows
how it wires into a Laravel + React dashboard.

## The core (already working & tested)

```php
use DeliveryDashboard\Health\HealthCalculator;
use DeliveryDashboard\Risk\RiskScorer;
use DeliveryDashboard\Burndown\BurndownCalculator;

// 1) Health — 40% done but 80% of the time gone → red
$status = (new HealthCalculator())->evaluate(percentComplete: 0.40, percentTimeElapsed: 0.80);
$status->color(); // 'red'  (HealthStatus::OffTrack)

// 2) Risk register — ranked, highest severity first
$risks = (new RiskScorer())->rank([
    ['title' => 'Vendor API delay', 'probability' => 5, 'impact' => 5],
    ['title' => 'Minor copy review', 'probability' => 1, 'impact' => 2],
]);
$risks[0]['title'];    // 'Vendor API delay'
$risks[0]['severity']; // RiskSeverity::Critical

// 3) Burndown — ideal vs actual + projected completion
$burndown = (new BurndownCalculator())->compute(
    totalScope: 100, totalDays: 10,
    actualRemaining: [100, 95, 90, 85, 78, 70], // behind pace
);
$burndown['onTrack'];                 // false
$burndown['projectedCompletionDay'];  // ~16.7 (slips well past day 10)
```

## Run the tests

```bash
composer install
composer test
```

## Project layout

```
src/
├── Health/
│   ├── HealthStatus.php       # RAG enum (label + color)
│   └── HealthCalculator.php   # progress vs schedule → status
├── Risk/
│   ├── RiskSeverity.php       # low | medium | high | critical
│   └── RiskScorer.php         # probability × impact, ranked register
└── Burndown/
    └── BurndownCalculator.php # ideal vs actual + projected completion
database/schema.sql            # reference persistence model (MySQL)
docs/api.md                    # REST API contract for the HTTP layer
```

## Roadmap

- [x] RAG health calculator — tested
- [x] Risk matrix + ranked register — tested
- [x] Burndown (ideal / actual / projection) — tested
- [x] Reference DB schema + REST API contract
- [ ] HTTP layer (Laravel): projects, milestones, risks endpoints
- [ ] Dashboard UI (React + TypeScript): RAG cards, burndown chart, risk heatmap
- [ ] Stakeholder status export (PDF / shareable link)

## Stack

PHP 8.3 · PHPUnit · (planned) Laravel · Inertia · React · TypeScript · MySQL

## License

MIT © Alexander Sánchez Torrejano
