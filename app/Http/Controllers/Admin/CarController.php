<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CarStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Models\Car;
use App\Models\CarImage;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CarController extends Controller
{
    public function index(Request $request): View
    {
        $cars = Car::query()
            ->with(['category', 'images'])
            ->search($request->input('search'))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.cars.index', [
            'cars' => $cars,
            'categories' => Category::orderBy('name')->get(),
            'statuses' => CarStatus::options(),
        ]);
    }

    public function create(): View
    {
        return view('admin.cars.create', [
            'car' => new Car(['status' => CarStatus::Available, 'seats' => 5, 'doors' => 4]),
            'categories' => Category::orderBy('name')->get(),
            'statuses' => CarStatus::options(),
            'transmissions' => Car::TRANSMISSIONS,
            'fuelTypes' => Car::FUEL_TYPES,
        ]);
    }

    public function store(StoreCarRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['main_image', 'images']);

        $data['main_image'] = $request->hasFile('main_image')
            ? $request->file('main_image')->store('cars', 'public')
            : null;

        $car = Car::create($data);

        $this->storeGallery($car, $request);

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Le véhicule « '.$car->full_name.' » a été ajouté.');
    }

    public function show(Car $car): View
    {
        $car->load(['category', 'images', 'bookings.user']);

        return view('admin.cars.show', [
            'car' => $car,
            'bookings' => $car->bookings()->with('user')->latest()->limit(10)->get(),
            'revenue' => (float) $car->bookings()->where('status', 'completed')->sum('total_price'),
        ]);
    }

    public function edit(Car $car): View
    {
        $car->load('images');

        return view('admin.cars.edit', [
            'car' => $car,
            'categories' => Category::orderBy('name')->get(),
            'statuses' => CarStatus::options(),
            'transmissions' => Car::TRANSMISSIONS,
            'fuelTypes' => Car::FUEL_TYPES,
        ]);
    }

    public function update(UpdateCarRequest $request, Car $car): RedirectResponse
    {
        $data = $request->safe()->except(['main_image', 'images']);

        if ($request->hasFile('main_image')) {
            $this->deleteFile($car->main_image);
            $data['main_image'] = $request->file('main_image')->store('cars', 'public');
        }

        $car->update($data);

        $this->storeGallery($car, $request);

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Le véhicule a été mis à jour.');
    }

    public function destroy(Car $car): RedirectResponse
    {
        $car->delete();

        return redirect()
            ->route('admin.cars.index')
            ->with('success', "Le véhicule a été retiré du catalogue. L'historique des réservations est conservé.");
    }

    public function destroyImage(Car $car, CarImage $image): RedirectResponse
    {
        abort_unless($image->car_id === $car->id, 404);

        $this->deleteFile($image->image_path);
        $image->delete();

        return back()->with('success', "L'image a été supprimée.");
    }

    private function storeGallery(Car $car, Request $request): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $position = (int) $car->images()->max('sort_order');

        foreach ($request->file('images') as $file) {
            $path = $file->store('cars', 'public');

            $car->images()->create([
                'image_path' => $path,
                'sort_order' => ++$position,
            ]);
        }
    }

    private function deleteFile(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
