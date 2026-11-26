<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\CarStatus;
use App\Exceptions\BookingConflictException;
use App\Models\Booking;
use App\Models\Car;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class BookingService
{
    /**
     * Price an option label, their unit and default amount.
     *
     * @var array<string, array{label: string, fee: float, per_day: bool}>
     */
    public const OPTIONS = [
        'additional_driver' => ['label' => 'Conducteur additionnel', 'fee' => Booking::ADDITIONAL_DRIVER_FEE, 'per_day' => false],
        'child_seat' => ['label' => 'Siège enfant', 'fee' => Booking::CHILD_SEAT_FEE, 'per_day' => false],
        'insurance' => ['label' => 'Assurance tous risques', 'fee' => Booking::INSURANCE_FEE, 'per_day' => true],
    ];

    /**
     * Number of rental days, both dates included (a single day rental counts as 1).
     */
    public function daysBetween(Carbon|string $start, Carbon|string $end): int
    {
        $start = Carbon::parse($start)->startOfDay();
        $end = Carbon::parse($end)->startOfDay();

        if ($end->lt($start)) {
            throw new InvalidArgumentException("La date de fin doit être postérieure à la date de début.");
        }

        return $start->diffInDays($end) + 1;
    }

    /**
     * Server-side price computation. The browser is never trusted with amounts.
     *
     * @param  array<string, mixed>  $options
     * @return array{days: int, price_per_day: float, options_price: float, total_price: float, options: array<int, array{key: string, label: string, amount: float}>}
     */
    public function calculatePrice(Car $car, Carbon|string $start, Carbon|string $end, array $options = []): array
    {
        $days = $this->daysBetween($start, $end);
        $pricePerDay = (float) $car->price_per_day;

        $selected = [];
        $optionsPrice = 0.0;

        foreach (self::OPTIONS as $key => $definition) {
            if (empty($options[$key])) {
                continue;
            }

            $amount = $definition['fee'] * ($definition['per_day'] ? $days : 1);
            $optionsPrice += $amount;

            $selected[] = [
                'key' => $key,
                'label' => $definition['label'],
                'amount' => round($amount, 3),
            ];
        }

        $total = ($days * $pricePerDay) + $optionsPrice;

        return [
            'days' => $days,
            'price_per_day' => round($pricePerDay, 3),
            'options_price' => round($optionsPrice, 3),
            'total_price' => round($total, 3),
            'options' => $selected,
        ];
    }

    public function hasConflict(Car $car, Carbon|string $start, Carbon|string $end, ?int $ignoreBookingId = null): bool
    {
        return $car->bookings()
            ->whereIn('status', BookingStatus::blocking())
            ->when($ignoreBookingId, fn ($query) => $query->whereKeyNot($ignoreBookingId))
            ->whereDate('start_date', '<=', Carbon::parse($end)->toDateString())
            ->whereDate('end_date', '>=', Carbon::parse($start)->toDateString())
            ->exists();
    }

    /**
     * Create a booking inside a database transaction, locking the car row so two
     * simultaneous requests cannot rent the same vehicle for the same period.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws BookingConflictException
     */
    public function create(User $user, Car $car, array $data, ?array $options = null): Booking
    {
        $start = Carbon::parse($data['start_date'])->startOfDay();
        $end = Carbon::parse($data['end_date'])->startOfDay();

        return DB::transaction(function () use ($user, $car, $data, $options, $start, $end): Booking {
            /** @var Car $lockedCar */
            $lockedCar = Car::query()->whereKey($car->getKey())->lockForUpdate()->firstOrFail();

            if ($lockedCar->status !== CarStatus::Available) {
                throw new BookingConflictException("Ce véhicule n'est pas disponible à la location actuellement.");
            }

            if ($this->hasConflict($lockedCar, $start, $end)) {
                throw new BookingConflictException();
            }

            $pricing = $this->calculatePrice($lockedCar, $start, $end, $options ?? []);

            return Booking::create([
                'user_id' => $user->id,
                'car_id' => $lockedCar->id,
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'pickup_location' => $data['pickup_location'],
                'return_location' => $data['return_location'] ?? $data['pickup_location'],
                'number_of_days' => $pricing['days'],
                'price_per_day' => $pricing['price_per_day'],
                'options_price' => $pricing['options_price'],
                'total_price' => $pricing['total_price'],
                'status' => BookingStatus::Pending,
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function cancel(Booking $booking, ?string $reason = null): Booking
    {
        if (! in_array($booking->status, [BookingStatus::Pending, BookingStatus::Confirmed], true)) {
            throw new InvalidArgumentException("Cette réservation ne peut plus être annulée.");
        }

        // Same rule as Booking::isCancellable(), enforced again in the service layer.
        if (! $booking->isCancellable()) {
            throw new InvalidArgumentException("L'annulation n'est plus possible à moins de 48h du départ.");
        }

        $booking->update([
            'status' => BookingStatus::Cancelled,
            'cancelled_at' => now(),
            'notes' => $reason ? trim($booking->notes."\nAnnulation : ".$reason) : $booking->notes,
        ]);

        return $booking->refresh();
    }

    /**
     * Allowed admin status transitions.
     *
     * @return array<int, BookingStatus>
     */
    public function allowedTransitions(Booking $booking): array
    {
        return match ($booking->status) {
            BookingStatus::Pending => [BookingStatus::Confirmed, BookingStatus::Cancelled],
            BookingStatus::Confirmed => [BookingStatus::Ongoing, BookingStatus::Cancelled],
            BookingStatus::Ongoing => [BookingStatus::Completed],
            default => [],
        };
    }

    public function updateStatus(Booking $booking, BookingStatus $status): Booking
    {
        if ($booking->status === $status) {
            return $booking;
        }

        if (! in_array($status, $this->allowedTransitions($booking), true)) {
            throw new InvalidArgumentException("Transition de statut non autorisée.");
        }

        $booking->update([
            'status' => $status,
            'cancelled_at' => $status === BookingStatus::Cancelled ? now() : null,
        ]);

        return $booking->refresh();
    }
}
