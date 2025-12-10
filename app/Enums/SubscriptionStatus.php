<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum SubscriptionStatus: string implements HasLabel
{
    case ACTIVE = 'active';
    case EXPIRED = 'expired';
    case EXPIRING_SOON = 'expiring_soon';
    case CANCELLED = 'cancelled';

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
            self::ACTIVE => 'نشط',
            self::EXPIRED => 'منتهي',
            self::EXPIRING_SOON => 'ينتهي قريباً',
            self::CANCELLED => 'ملغي',
        };
    }

    /**
     * Get color for badge
     */
    public function color(): string
    {
        return match($this) {
            self::ACTIVE => 'success',
            self::EXPIRED => 'danger',
            self::EXPIRING_SOON => 'warning',
            self::CANCELLED => 'gray',
        };
    }

    /**
     * Get icon
     */
    public function icon(): string
    {
        return match($this) {
            self::ACTIVE => 'heroicon-o-check-circle',
            self::EXPIRED => 'heroicon-o-x-circle',
            self::EXPIRING_SOON => 'heroicon-o-exclamation-triangle',
            self::CANCELLED => 'heroicon-o-ban',
        };
    }
}
