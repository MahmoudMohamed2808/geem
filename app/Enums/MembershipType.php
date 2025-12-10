<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MembershipType: string implements HasLabel
{
    case MONTHLY = "monthly";
    case QUARTERLY = "quarterly";
    case SEMI_ANNUAL = "semi_annual";
    case YEARLY = "yearly";

    /**
     * Get all values as array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get label in Arabic (Filament interface)
     */
    public function getLabel(): ?string
    {
        return match($this) {
            self::MONTHLY => 'شهري',
            self::QUARTERLY => 'ربع سنوي',
            self::SEMI_ANNUAL => 'نصف سنوي',
            self::YEARLY => 'سنوي',
        };
    }

    /**
     * Get duration in months
     */
    public function durationMonths(): int
    {
        return match($this) {
            self::MONTHLY => 1,
            self::QUARTERLY => 3,
            self::SEMI_ANNUAL => 6,
            self::YEARLY => 12,
        };
    }
}
