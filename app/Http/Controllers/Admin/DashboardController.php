<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\StatisticsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly StatisticsService $statistics) {}

    public function index(): View
    {
        return view('admin.dashboard', [
            'kpis' => $this->statistics->kpis(),
            'series' => $this->statistics->monthlySeries(12),
            'categories' => $this->statistics->carsByCategory(),
            'statuses' => $this->statistics->bookingsByStatus(),
            'upcoming' => $this->statistics->upcomingBookings(5),
            'topCars' => $this->statistics->topCars(5),
            'latestBookings' => Booking::query()
                ->with(['user', 'car'])
                ->latest()
                ->limit(6)
                ->get(),
        ]);
    }
}
