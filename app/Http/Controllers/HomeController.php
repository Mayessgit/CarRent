<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $popularCars = Car::query()
            ->with(['category', 'images'])
            ->withCount('bookings')
            ->withAvg('reviews', 'rating')
            ->where('status', 'available')
            ->orderByDesc('bookings_count')
            ->limit(6)
            ->get();

        $categories = Category::query()
            ->withCount(['cars' => fn ($query) => $query->where('status', 'available')])
            ->orderByDesc('cars_count')
            ->get();

        $testimonials = Review::query()
            ->with(['user', 'car'])
            ->where('rating', '>=', 4)
            ->latest()
            ->limit(3)
            ->get();

        return view('home', [
            'popularCars' => $popularCars,
            'categories' => $categories,
            'testimonials' => $testimonials,
            'stats' => [
                'cars' => Car::count(),
                'clients' => Booking::query()->distinct('user_id')->count('user_id'),
                'bookings' => Booking::count(),
                'cities' => count(config('carrent.cities')),
            ],
            'searchDefaults' => [
                'start_date' => request('start_date', Carbon::tomorrow()->toDateString()),
                'end_date' => request('end_date', Carbon::tomorrow()->addDays(2)->toDateString()),
                'pickup_location' => request('pickup_location', ''),
            ],
        ]);
    }
}
