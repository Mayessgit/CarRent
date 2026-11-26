<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $payments) {}

    public function index(Request $request): View
    {
        $payments = Payment::query()
            ->with(['booking.user', 'booking.car'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('method'), fn ($query) => $query->where('payment_method', $request->input('method')))
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%'.$request->input('search').'%';

                $query->where(function ($query) use ($term) {
                    $query->where('transaction_reference', 'like', $term)
                        ->orWhereHas('booking.user', fn ($q) => $q->where('name', 'like', $term))
                        ->orWhereHas('booking', fn ($q) => $q->where('id', (int) ltrim($term, '%')));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'statuses' => PaymentStatus::options(),
            'methods' => Payment::METHODS,
            'totals' => [
                'paid' => (float) Payment::where('status', PaymentStatus::Paid->value)->sum('amount'),
                'pending' => (float) Payment::where('status', PaymentStatus::Pending->value)->sum('amount'),
                'refunded' => (float) Payment::where('status', PaymentStatus::Refunded->value)->sum('amount'),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $booking = $request->filled('booking_id')
            ? Booking::with(['user', 'car'])->findOrFail($request->integer('booking_id'))
            : null;

        return view('admin.payments.create', [
            'booking' => $booking,
            'bookings' => Booking::with(['user', 'car'])->latest()->limit(50)->get(),
            'methods' => Payment::METHODS,
            'statuses' => PaymentStatus::options(),
        ]);
    }

    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $booking = Booking::findOrFail($request->integer('booking_id'));

        $payment = $this->payments->record($booking, $request->validated());

        if ($payment->status === PaymentStatus::Paid) {
            $this->payments->markAsPaid($payment, $payment->transaction_reference);
        }

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Le paiement a été enregistré.');
    }

    public function markAsPaid(Payment $payment): RedirectResponse
    {
        $this->payments->markAsPaid($payment);

        return back()->with('success', 'Paiement encaissé.');
    }

    public function refund(Payment $payment): RedirectResponse
    {
        try {
            $this->payments->refund($payment);
        } catch (\InvalidArgumentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Paiement remboursé.');
    }
}
