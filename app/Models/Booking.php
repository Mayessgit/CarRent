<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    /** Extra fees charged on top of the daily rate, in Tunisian dinars. */
    public const ADDITIONAL_DRIVER_FEE = 30.000;

    public const CHILD_SEAT_FEE = 15.000;

    public const INSURANCE_FEE = 25.000;

    public const DEPOSIT_AMOUNT = 1500.000;

    public const CANCELLATION_FREE_DAYS = 2;

    protected $fillable = [
        'user_id',
        'car_id',
        'start_date',
        'end_date',
        'pickup_location',
        'return_location',
        'number_of_days',
        'price_per_day',
        'options_price',
        'total_price',
        'currency',
        'status',
        'notes',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'number_of_days' => 'integer',
            'price_per_day' => 'decimal:3',
            'options_price' => 'decimal:3',
            'total_price' => 'decimal:3',
            'status' => BookingStatus::class,
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class)->withTrashed();
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function getReferenceAttribute(): string
    {
        $year = $this->created_at?->format('Y') ?? now()->format('Y');

        return 'CR-'.$year.'-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function isCancellable(): bool
    {
        if (! in_array($this->status, [BookingStatus::Pending, BookingStatus::Confirmed], true)) {
            return false;
        }

        // Free cancellation up to two days before the pick-up date.
        return $this->start_date->copy()->startOfDay()
            ->gte(now()->addDays(self::CANCELLATION_FREE_DAYS)->startOfDay());
    }

    public function isReviewable(): bool
    {
        return $this->status === BookingStatus::Completed && $this->review === null;
    }

    public function scopeForUser(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id);
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return filled($status) ? $query->where('status', $status) : $query;
    }

    public function scopeBetweenDates(Builder $query, ?string $from, ?string $to): Builder
    {
        return $query
            ->when(filled($from), fn (Builder $q) => $q->whereDate('start_date', '>=', $from))
            ->when(filled($to), fn (Builder $q) => $q->whereDate('end_date', '<=', $to));
    }
}
