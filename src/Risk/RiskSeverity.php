<?php

declare(strict_types=1);

namespace DeliveryDashboard\Risk;

enum RiskSeverity: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Critical = 'critical';
}
