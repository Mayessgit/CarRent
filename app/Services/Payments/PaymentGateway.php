<?php

namespace App\Services\Payments;

use App\Models\Booking;

/**
 * Contract implemented by every payment provider (cash, bank transfer, and later
 * Stripe / PayPal / CMI integrations). Keeping the platform behind this interface
 * means adding an online provider never touches booking or admin code.
 */
interface PaymentGateway
{
    /**
     * Human readable identifier stored in payments.payment_method.
     */
    public function method(): string;

    /**
     * Charge a booking and return the resulting payment status + reference.
     *
     * @return array{status: string, reference: string|null, paid_at: \Illuminate\Support\Carbon|null}
     */
    public function charge(Booking $booking): array;
}
