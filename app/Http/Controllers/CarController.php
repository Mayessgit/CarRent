<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class CarController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $filters = $request->only([
            'search', 'brand', 'category_id', 'fuel_type', 'transmission',
            'seats', 'min_price', 'max_price', 'availability', 'sort',
        ]);

        $query = Car::query()
            ->with(['category', 'images'])
            ->withAvg('reviews', 'rating')
            ->filter($filters);

        // Optional availability window coming from the hero search bar.
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->freeBetween(
                Carbon::parse($request->input('start_date')),
                Carbon::parse($request->input('end_date'))
            );
        }

        $cars = $query->paginate(9)->withQueryString();

        if ($request->ajax() || $request->boolean('ajax')) {
            return response()->json([
                'html' => view('cars.partials.grid', ['cars' => $cars])->render(),
                'count' => $cars->total(),
                'pagination' => $cars->links()->render(),
            ]);
        }

        return view('cars.index', [
            'cars' => $cars,
            'categories' => Category::orderBy('name')->get(),
            'brands' => Car::query()->distinct()->orderBy('brand')->pluck('brand'),
            'filters' => $filters,
            'maxPrice' => (float) Car::max('price_per_day') ?: 500,
        ]);
    }

    public function show(Car $car): View
    {
        $car->load([
            'category',
            'images',
            'reviews' => fn ($query) => $query->with('user')->latest()->limit(6),
        ]);

        $car->loadCount('bookings');

        $similarCars = Car::query()
            ->with(['category', 'images'])
            ->withAvg('reviews', 'rating')
            ->where('category_id', $car->category_id)
            ->whereKeyNot($car->id)
            ->where('status', 'available')
            ->limit(3)
            ->get();

        return view('cars.show', [
            'car' => $car,
            'similarCars' => $similarCars,
            'averageRating' => round((float) $car->reviews->avg('rating'), 1),
        ]);
    }
}
