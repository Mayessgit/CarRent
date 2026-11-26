@extends('layouts.admin')

@section('title', 'Véhicules')
@section('heading', 'Gestion des véhicules')
@section('subheading', $cars->total().' véhicule(s) dans la flotte')

@section('content')
    <div class="card-modern">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.cars.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="search">Recherche</label>
                    <input type="search" class="form-control" id="search" name="search"
                           value="{{ request('search') }}" placeholder="Marque, modèle, immatriculation…">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="category_id">Catégorie</label>
                    <select name="category_id" id="category_id" class="form-select">
                        <option value="">Toutes</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="status">Statut</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Tous</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-dark flex-grow-1" type="submit"><i class="bi bi-search"></i></button>
                    <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-dark" title="Réinitialiser">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="card-body border-bottom d-flex justify-content-between align-items-center">
            <span class="text-muted small">
                <i class="bi bi-info-circle me-1"></i>Les véhicules loués ou en maintenance restent visibles sur le site.
            </span>
            <a href="{{ route('admin.cars.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Ajouter un véhicule
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-modern align-middle">
                <thead>
                    <tr>
                        <th>Véhicule</th>
                        <th>Catégorie</th>
                        <th>Immatriculation</th>
                        <th>Prix / jour</th>
                        <th>Réservations</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cars as $car)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $car->main_image_url }}" alt="{{ $car->full_name }}"
                                         class="rounded-3" style="width: 58px; height: 42px; object-fit: cover">
                                    <div>
                                        <div class="cell-title">{{ $car->brand }} {{ $car->model }}</div>
                                        <div class="text-muted small">{{ $car->year }} · {{ $car->fuel_type_label }} · {{ $car->transmission_label }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $car->category->name ?? '—' }}</td>
                            <td class="text-muted">{{ $car->registration_number }}</td>
                            <td class="fw-semibold">{{ money($car->price_per_day) }}</td>
                            <td>{{ $car->bookings->count() }}</td>
                            <td>
                                <span class="badge-soft badge-soft-{{ $car->status->color() }}">{{ $car->status->label() }}</span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.cars.show', $car) }}" class="btn btn-outline-dark" title="Consulter">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-outline-dark" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.cars.destroy', $car) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger" type="submit" title="Supprimer"
                                                data-confirm="Supprimer définitivement {{ $car->full_name }} ?">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Aucun véhicule ne correspond à ces critères.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($cars->hasPages())
            <div class="card-body">{{ $cars->links() }}</div>
        @endif
    </div>
@endsection
