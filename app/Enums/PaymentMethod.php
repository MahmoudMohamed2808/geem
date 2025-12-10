<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentMethod: string implements HasLabel
{
    case CASH = 'cash';
    case OTHER = 'other';
    case CARD = 'card';
    case BANK_TRANSFER = 'bank_transfer';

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
            self::CASH => 'نقدي',
            self::OTHER => 'فودافون كاش',
            self::BANK_TRANSFER => 'تحويل بنكي',
            self::CARD => 'انستا باي',
        };
    }

    /**
     * Get icon
     */
    public function icon(): string
    {
        return match($this) {
            self::CASH => 'heroicon-o-banknotes',
            self::CARD => 'heroicon-o-credit-card',
            self::BANK_TRANSFER => 'heroicon-o-building-library',
            self::OTHER => 'heroicon-o-ellipsis-horizontal-circle',
        };
    }
}
