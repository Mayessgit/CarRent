<?php

namespace App\Services\Payments;

use App\Enums\PaymentStatus;
use App\Models\Booking;
use Illuminate\Support\Str;

/**
 * Offline settlement (cash at the counter or bank transfer validated by an admin).
 */
class ManualGateway implements PaymentGateway
{
    public function method(): string
    {
        return 'cash';
    }

    public function charge(Booking $booking): array
    {
        return [
            'status' => PaymentStatus::Pending->value,
            'reference' => 'MAN-'.Str::upper(Str::random(10)),
            'paid_at' => null,
        ];
    }
}
