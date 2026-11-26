<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Booking $booking): RedirectResponse
    {
        $this->authorize('create', [\App\Models\Review::class, $booking]);

        $booking->review()->create([
            'user_id' => $request->user()->id,
            'car_id' => $booking->car_id,
            'rating' => $request->integer('rating'),
            'comment' => $request->input('comment'),
        ]);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Merci pour votre avis !');
    }
}
