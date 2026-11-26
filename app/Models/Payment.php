<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    public const METHODS = [
        'cash' => 'Espèces',
        'bank_transfer' => 'Virement bancaire',
        'credit_card' => 'Carte bancaire',
        'e_dinar' => 'Carte e-Dinar',
        'online' => 'Paiement en ligne',
    ];

    protected $fillable = [
        'booking_id',
        'amount',
        'currency',
        'payment_method',
        'gateway',
        'transaction_reference',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:3',
            'status' => PaymentStatus::class,
            'paid_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function getMethodLabelAttribute(): string
    {
        return self::METHODS[$this->getRawOriginal('payment_method') ?? 'cash'] ?? 'Espèces';
    }

    public function isPaid(): bool
    {
        return $this->status === PaymentStatus::Paid;
    }
}
