<?php

declare(strict_types=1);

namespace DeliveryDashboard\Health;

/**
 * RAG (Red / Amber / Green) delivery status.
 */
enum HealthStatus: string
{
    case OnTrack = 'on_track';
    case AtRisk = 'at_risk';
    case OffTrack = 'off_track';

    public function label(): string
    {
        return match ($this) {
            self::OnTrack => 'On track',
            self::AtRisk => 'At risk',
            self::OffTrack => 'Off track',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::OnTrack => 'green',
            self::AtRisk => 'amber',
            self::OffTrack => 'red',
        };
    }
}
