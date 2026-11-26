<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use App\Services\BookingService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        private readonly BookingService $bookings,
        private readonly PaymentService $payments,
    ) {}

    public function index(Request $request): View
    {
        $bookings = Booking::query()
            ->with(['user', 'car', 'payment'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%'.$request->input('search').'%';

                $query->where(function ($query) use ($term) {
                    $query->whereHas('user', fn ($q) => $q->where('name', 'like', $term)->orWhere('email', 'like', $term))
                        ->orWhereHas('car', fn ($q) => $q->where('brand', 'like', $term)->orWhere('model', 'like', $term))
                        ->orWhere('id', $request->integer('search'));
                });
            })
            ->status($request->input('status'))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('start_date', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('end_date', '<=', $request->input('to')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'statuses' => BookingStatus::options(),
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'car.category', 'car.images', 'payment', 'review']);

        return view('admin.bookings.show', [
            'booking' => $booking,
            'transitions' => $this->bookings->allowedTransitions($booking),
            'paymentMethods' => \App\Models\Payment::METHODS,
            'paymentStatuses' => \App\Enums\PaymentStatus::options(),
        ]);
    }

    public function update(UpdateBookingRequest $request, Booking $booking): RedirectResponse
    {
        $data = $request->validated();

        $datesChanged = $booking->start_date->toDateString() !== $data['start_date']
            || $booking->end_date->toDateString() !== $data['end_date'];

        if ($datesChanged && $this->bookings->hasConflict($booking->car, $data['start_date'], $data['end_date'], $booking->id)) {
            return back()->withInput()->with('error', 'Le véhicule est déjà réservé sur cette période.');
        }

        $pricing = $this->bookings->calculatePrice(
            $booking->car,
            $data['start_date'],
            $data['end_date'],
            ['insurance' => (float) $booking->options_price > 0]
        );

        $booking->update([
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'pickup_location' => $data['pickup_location'],
            'return_location' => $data['return_location'],
            'notes' => $data['notes'] ?? null,
            'number_of_days' => $pricing['days'],
            'options_price' => $datesChanged ? $pricing['options_price'] : $booking->options_price,
            'total_price' => $datesChanged ? $pricing['total_price'] : $booking->total_price,
        ]);

        if ($booking->status->value !== $data['status']) {
            $this->bookings->updateStatus($booking, BookingStatus::from($data['status']));
        }

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'La réservation a été mise à jour.');
    }

    public function confirm(Booking $booking): RedirectResponse
    {
        $this->bookings->updateStatus($booking, BookingStatus::Confirmed);

        return back()->with('success', 'La réservation a été confirmée.');
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $this->bookings->updateStatus($booking, BookingStatus::Cancelled);

        if ($payment = $booking->payment) {
            if ($payment->isPaid()) {
                $this->payments->refund($payment);
            }
        }

        return back()->with('success', 'La réservation a été annulée.');
    }
}
