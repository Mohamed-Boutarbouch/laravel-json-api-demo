<?php

namespace App\Enums;

enum BorrowStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Returned = 'returned';
    case Overdue = 'overdue';

    /**
     * Human-readable label for JSON:API meta / API responses.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending pickup',
            self::Active => 'Currently borrowed',
            self::Returned => 'Returned',
            self::Overdue => 'Overdue — please return',
        };
    }

    public function isActive(): bool
    {
        return $this === self::Active || $this === self::Overdue;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
