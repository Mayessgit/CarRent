@extends('layouts.app')

@section('title', 'Nos voitures — CarRent')
@section('meta_description', 'Découvrez notre flotte de véhicules à louer : citadines, berlines, SUV, luxe, sport et utilitaires.')

@section('content')
    <section class="page-header">
        <div class="container position-relative" style="z-index: 2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Nos voitures</li>
                </ol>
            </nav>
            <h1>Choisissez votre véhicule</h1>
            <p><span id="cars-count">{{ $cars->total() }}</span> véhicules disponibles dans notre flotte CarRent.</p>
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        <div class="row g-4">
            <aside class="col-lg-3">
                <form id="catalog-filters" action="{{ route('cars.index') }}" method="GET" class="filter-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 mb-0"><i class="bi bi-sliders me-2"></i>Filtres</h2>
                        <button type="button" class="btn btn-link btn-sm text-decoration-none p-0" data-reset-filters>Réinitialiser</button>
                    </div>

                    <label class="form-label" for="filter-search">Recherche</label>
                    <input type="search" id="filter-search" name="search" class="form-control"
                           placeholder="Marque, modèle, catégorie…" value="{{ $filters['search'] ?? '' }}">

                    <h6>Catégorie</h6>
                    <select name="category_id" class="form-select form-select-sm">
                        <option value="">Toutes les catégories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <h6>Marque</h6>
                    <select name="brand" class="form-select form-select-sm">
                        <option value="">Toutes les marques</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand }}" @selected(($filters['brand'] ?? '') === $brand)>{{ $brand }}</option>
                        @endforeach
                    </select>

                    <h6>Budget par jour</h6>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="number" class="form-control form-control-sm" name="min_price" min="0"
                                   step="5" placeholder="Min" value="{{ $filters['min_price'] ?? '' }}">
                        </div>
                        <div class="col-6">
                            <input type="number" class="form-control form-control-sm" name="max_price" min="0"
                                   step="5" placeholder="Max" value="{{ $filters['max_price'] ?? '' }}">
                        </div>
                    </div>
                    <div class="form-text">Jusqu'à {{ money($maxPrice) }} / jour</div>

                    <h6>Carburant</h6>
                    <select name="fuel_type" class="form-select form-select-sm">
                        <option value="">Tous les carburants</option>
                        @foreach (\App\Models\Car::FUEL_TYPES as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['fuel_type'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <h6>Transmission</h6>
                    <select name="transmission" class="form-select form-select-sm">
                        <option value="">Toutes</option>
                        @foreach (\App\Models\Car::TRANSMISSIONS as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['transmission'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <h6>Places minimum</h6>
                    <select name="seats" class="form-select form-select-sm">
                        <option value="">Peu importe</option>
                        @foreach ([2, 4, 5, 7] as $seats)
                            <option value="{{ $seats }}" @selected((string) ($filters['seats'] ?? '') === (string) $seats)>{{ $seats }}+ places</option>
                        @endforeach
                    </select>

                    <h6>Disponibilité</h6>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="availability" value="available"
                               id="availability" @checked(($filters['availability'] ?? '') === 'available')>
                        <label class="form-check-label small" for="availability">Disponibles uniquement</label>
                    </div>

                    @if (request()->filled('start_date') && request()->filled('end_date'))
                        <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                        <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                        <div class="alert alert-info mt-3 mb-0 py-2 small">
                            <i class="bi bi-calendar-range me-1"></i>
                            Du {{ \Illuminate\Support\Carbon::parse(request('start_date'))->format('d/m/Y') }}
                            au {{ \Illuminate\Support\Carbon::parse(request('end_date'))->format('d/m/Y') }}
                        </div>
                    @endif

                    <button type="submit" class="btn btn-primary w-100 mt-4">
                        <i class="bi bi-funnel me-1"></i> Appliquer
                    </button>
                </form>
            </aside>

            <div class="col-lg-9">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div class="text-muted small">
                        <i class="bi bi-check2-circle text-success me-1"></i>
                        <span id="cars-count-label">{{ $cars->total() }}</span> résultat(s) — tarifs TTC, kilométrage inclus
                    </div>
                    <form action="{{ route('cars.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        @foreach ($filters as $key => $value)
                            @if ($key !== 'sort' && filled($value))
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endif
                        @endforeach
                        <label for="sort" class="form-label mb-0 text-nowrap">Trier par</label>
                        <select name="sort" id="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Plus récents</option>
                            <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Prix croissant</option>
                            <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Prix décroissant</option>
                        </select>
                    </form>
                </div>

                <div id="cars-grid">
                    @include('cars.partials.grid', ['cars' => $cars])
                </div>

                <div id="cars-pagination" class="mt-4">
                    {{ $cars->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
