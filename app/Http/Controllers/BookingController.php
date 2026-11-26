<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Exceptions\BookingConflictException;
use App\Models\Booking;
use App\Models\Car;
use App\Services\BookingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookings) {}

    public function index(Request $request): View
    {
        $status = $request->input('status');

        $bookings = Booking::query()
            ->with(['car.category', 'car.images', 'payment'])
            ->forUser($request->user())
            ->status($status)
            ->orderByDesc('start_date')
            ->paginate(8)
            ->withQueryString();

        return view('bookings.index', [
            'bookings' => $bookings,
            'status' => $status,
            'statuses' => BookingStatus::options(),
            'stats' => [
                'total' => $request->user()->bookings()->count(),
                'upcoming' => $request->user()->bookings()->whereIn('status', ['pending', 'confirmed'])->count(),
                'completed' => $request->user()->bookings()->where('status', 'completed')->count(),
                'spent' => (float) $request->user()->bookings()->where('status', 'completed')->sum('total_price'),
            ],
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $carId = $request->integer('car_id');

        if (! $carId) {
            return redirect()->route('cars.index')->with('error', 'Veuillez sélectionner un véhicule à réserver.');
        }

        $car = Car::query()->with(['category', 'images'])->findOrFail($carId);

        if ($car->status->value !== 'available') {
            return redirect()->route('cars.index')->with('error', "Ce véhicule n'est pas disponible à la réservation.");
        }

        $defaultStart = $request->filled('start_date')
            ? Carbon::parse($request->input('start_date'))
            : Carbon::tomorrow();

        $defaultEnd = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))
            : $defaultStart->copy()->addDays(2);

        $pricing = $this->bookings->calculatePrice($car, $defaultStart, $defaultEnd);

        return view('bookings.create', [
            'car' => $car,
            'defaultStart' => $defaultStart->toDateString(),
            'defaultEnd' => $defaultEnd->toDateString(),
            'pickupLocation' => $request->input('pickup_location'),
            'pricing' => $pricing,
            'options' => BookingService::OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'car_id' => ['required', 'integer', 'exists:cars,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'pickup_location' => ['required', 'string', 'max:150'],
            'return_location' => ['required', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'options' => ['nullable', 'array'],
            'options.*' => ['boolean'],
            'terms' => ['accepted'],
        ], [
            'end_date.after_or_equal' => 'La date de fin doit être postérieure à la date de début.',
            'start_date.after_or_equal' => 'La date de début ne peut pas être dans le passé.',
            'terms.accepted' => 'Vous devez accepter les conditions de location.',
        ]);

        $car = Car::query()->findOrFail($validated['car_id']);

        try {
            $booking = $this->bookings->create(
                $request->user(),
                $car,
                $validated,
                $validated['options'] ?? []
            );
        } catch (BookingConflictException $exception) {
            return back()
                ->withInput()
                ->with('error', $exception->getMessage())
                ->withErrors(['end_date' => $exception->getMessage()]);
        }

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Votre réservation a bien été enregistrée. Elle est en attente de confirmation.');
    }

    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);

        $booking->load(['car.category', 'car.images', 'payment', 'review', 'user']);

        return view('bookings.show', [
            'booking' => $booking,
            'canCancel' => $booking->isCancellable(),
            'payment' => $booking->payment,
        ]);
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        $reason = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ])['reason'] ?? null;

        $this->bookings->cancel($booking, $reason);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'La réservation a été annulée.');
    }

    public function confirmation(Booking $booking)
    {
        $this->authorize('view', $booking);

        $booking->load(['car.category', 'user', 'payment']);

        $pdf = Pdf::loadView('bookings.pdf.confirmation', [
            'booking' => $booking,
        ])->setPaper('a4');

        return $pdf->download('confirmation-'.$booking->reference.'.pdf');
    }
}
