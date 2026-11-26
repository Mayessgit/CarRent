<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\Payments\PaymentGateway;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class PaymentService
{
    public function __construct(private readonly PaymentGateway $gateway) {}

    /**
     * Register (or refresh) the payment attached to a booking.
     *
     * @param  array{payment_method?: string, transaction_reference?: string|null, status?: string, paid_at?: mixed, amount?: float}|null  $data
     */
    public function record(Booking $booking, ?array $data = null): Payment
    {
        $data ??= [];
        $gatewayResult = $this->gateway->charge($booking);

        $status = $data['status'] ?? $gatewayResult['status'];
        $method = $data['payment_method'] ?? $this->gateway->method();
        $reference = $data['transaction_reference'] ?? $gatewayResult['reference'];

        return DB::transaction(function () use ($booking, $data, $status, $method, $reference, $gatewayResult): Payment {
            $payment = $booking->payment()->firstOrNew();

            $payment->fill([
                'amount' => $data['amount'] ?? $booking->total_price,
                'currency' => currency_code(),
                'payment_method' => $method,
                'gateway' => config('carrent.payments.default_gateway', 'manual'),
                'transaction_reference' => $reference,
                'status' => $status,
                'paid_at' => $data['paid_at'] ?? ($status === PaymentStatus::Paid->value ? now() : $gatewayResult['paid_at']),
            ]);

            $payment->booking_id = $booking->id;
            $payment->save();

            return $payment->refresh();
        });
    }

    public function markAsPaid(Payment $payment, ?string $reference = null): Payment
    {
        $payment->update([
            'status' => PaymentStatus::Paid,
            'paid_at' => now(),
            'transaction_reference' => $reference ?: $payment->transaction_reference ?: 'PAY-'.Str::upper(Str::random(10)),
        ]);

        return $payment->refresh();
    }

    public function refund(Payment $payment): Payment
    {
        if ($payment->status !== PaymentStatus::Paid) {
            throw new InvalidArgumentException('Seul un paiement encaissé peut être remboursé.');
        }

        $payment->update(['status' => PaymentStatus::Refunded]);

        return $payment->refresh();
    }

    public function gateway(): PaymentGateway
    {
        return $this->gateway;
    }
}
