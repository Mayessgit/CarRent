<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\CarStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Category;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class StatisticsService
{
    /**
     * Headline KPIs displayed on the admin dashboard.
     *
     * @return array<string, float|int>
     */
    public function kpis(): array
    {
        $revenueStatuses = [PaymentStatus::Paid->value];

        $revenueTotal = (float) Payment::whereIn('status', $revenueStatuses)->sum('amount');
        $revenueMonth = (float) Payment::whereIn('status', $revenueStatuses)
            ->whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('amount');

        return [
            'cars_total' => Car::count(),
            'cars_available' => Car::where('status', CarStatus::Available->value)->count(),
            'cars_rented' => Car::where('status', CarStatus::Rented->value)->count(),
            'cars_maintenance' => Car::where('status', CarStatus::Maintenance->value)->count(),
            'clients_total' => User::where('role', UserRole::Client->value)->count(),
            'bookings_total' => Booking::count(),
            'bookings_pending' => Booking::where('status', BookingStatus::Pending->value)->count(),
            'bookings_ongoing' => Booking::where('status', BookingStatus::Ongoing->value)->count(),
            'revenue_total' => round($revenueTotal, 2),
            'revenue_month' => round($revenueMonth, 2),
            'bookings_month' => Booking::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count(),
            'occupancy_rate' => $this->occupancyRate(),
        ];
    }

    public function occupancyRate(): float
    {
        $total = Car::count();

        if ($total === 0) {
            return 0.0;
        }

        $rented = Car::where('status', CarStatus::Rented->value)->count();

        return round(($rented / $total) * 100, 1);
    }

    /**
     * @return array{labels: array<int, string>, revenue: array<int, float>, bookings: array<int, int>}
     */
    public function monthlySeries(int $months = 12): array
    {
        $start = now()->copy()->subMonths($months - 1)->startOfMonth();

        // Aggregated in PHP so the dashboard works on MySQL as well as SQLite.
        $revenue = Payment::query()
            ->where('status', PaymentStatus::Paid->value)
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', $start)
            ->get(['amount', 'paid_at'])
            ->groupBy(fn (Payment $payment) => $payment->paid_at->format('Y-m'))
            ->map(fn ($group) => (float) $group->sum('amount'));

        $bookings = Booking::query()
            ->where('created_at', '>=', $start)
            ->get(['created_at'])
            ->groupBy(fn (Booking $booking) => $booking->created_at->format('Y-m'))
            ->map(fn ($group) => $group->count());

        $labels = [];
        $revenueSeries = [];
        $bookingSeries = [];

        for ($i = 0; $i < $months; $i++) {
            $month = $start->copy()->addMonths($i);
            $key = $month->format('Y-m');

            $labels[] = $month->locale('fr')->isoFormat('MMM YY');
            $revenueSeries[] = round((float) ($revenue[$key] ?? 0), 2);
            $bookingSeries[] = (int) ($bookings[$key] ?? 0);
        }

        return [
            'labels' => $labels,
            'revenue' => $revenueSeries,
            'bookings' => $bookingSeries,
        ];
    }

    /**
     * @return array{labels: array<int, string>, values: array<int, int>}
     */
    public function carsByCategory(): array
    {
        $rows = Category::query()
            ->withCount('cars')
            ->orderByDesc('cars_count')
            ->get();

        return [
            'labels' => $rows->pluck('name')->all(),
            'values' => $rows->pluck('cars_count')->map(fn ($count) => (int) $count)->all(),
        ];
    }

    /**
     * @return array<string, int>
     */
    public function bookingsByStatus(): array
    {
        $counts = Booking::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $result = [];

        foreach (BookingStatus::cases() as $status) {
            $result[$status->label()] = (int) ($counts[$status->value] ?? 0);
        }

        return $result;
    }

    /**
     * Bookings starting within the next seven days, used by the admin sidebar.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Booking>
     */
    public function upcomingBookings(int $limit = 5)
    {
        return Booking::query()
            ->with(['user', 'car'])
            ->whereIn('status', [BookingStatus::Pending->value, BookingStatus::Confirmed->value])
            ->whereBetween('start_date', [now()->toDateString(), now()->addDays(7)->toDateString()])
            ->orderBy('start_date')
            ->limit($limit)
            ->get();
    }

    /**
     * Most rented cars, with their booking count.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Car>
     */
    public function topCars(int $limit = 5)
    {
        return Car::query()
            ->withCount('bookings')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('bookings_count')
            ->limit($limit)
            ->get();
    }
}
