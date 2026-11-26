<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Ongoing = 'ongoing';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'En attente',
            self::Confirmed => 'Confirmée',
            self::Ongoing => 'En cours',
            self::Completed => 'Terminée',
            self::Cancelled => 'Annulée',
        };
    }

    /**
     * Bootstrap contextual colour used for badges.
     */
    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Confirmed => 'primary',
            self::Ongoing => 'info',
            self::Completed => 'success',
            self::Cancelled => 'danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Pending => 'bi-hourglass-split',
            self::Confirmed => 'bi-check2-circle',
            self::Ongoing => 'bi-key',
            self::Completed => 'bi-flag',
            self::Cancelled => 'bi-x-circle',
        };
    }

    /**
     * Statuses that block the car for the selected period.
     *
     * @return array<int, string>
     */
    public static function blocking(): array
    {
        return [self::Pending->value, self::Confirmed->value, self::Ongoing->value];
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
