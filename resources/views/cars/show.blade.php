@extends('layouts.app')

@section('title', $car->brand.' '.$car->model.' — CarRent')

@section('content')
    <section class="page-header pb-4">
        <div class="container position-relative" style="z-index: 2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cars.index') }}">Nos voitures</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $car->brand }} {{ $car->model }}</li>
                </ol>
            </nav>
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                <div>
                    <h1>{{ $car->brand }} {{ $car->model }}</h1>
                    <p class="mb-0">
                        {{ $car->year }} · {{ $car->category->name ?? 'Véhicule' }} ·
                        {{ $car->transmission_label }} · {{ $car->fuel_type_label }}
                    </p>
                </div>
                <div class="text-lg-end">
                    <div class="fs-3 fw-800 text-white">{{ money($car->price_per_day) }} <span class="fs-6 fw-normal text-white-50">/ jour</span></div>
                    <span class="badge-soft badge-soft-{{ $car->status->color() }}">{{ $car->status->label() }}</span>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8">
                <div class="gallery-main">
                    <img id="gallery-main-image" src="{{ $car->main_image_url }}" alt="{{ $car->brand }} {{ $car->model }}">
                </div>

                @if (count($car->gallery_urls) > 1)
                    <div class="gallery-thumbs">
                        @foreach ($car->gallery_urls as $index => $image)
                            <button type="button" class="{{ $index === 0 ? 'is-active' : '' }}"
                                    data-gallery-thumb="{{ $image }}" aria-label="Photo {{ $index + 1 }}">
                                <img src="{{ $image }}" alt="Photo {{ $index + 1 }} de {{ $car->full_name }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="card-modern mt-4">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <h2 class="h5 mb-0">Description</h2>
                            @if ($averageRating > 0)
                                @include('partials.star-rating', ['rating' => $averageRating])
                            @endif
                        </div>
                        <p class="text-muted mt-3 mb-0">{{ $car->description }}</p>

                        <div class="divider-dashed"></div>

                        <h3 class="h6 mb-3">Caractéristiques techniques</h3>
                        <div class="spec-grid">
                            <div class="spec-item"><small>Marque</small><strong>{{ $car->brand }}</strong></div>
                            <div class="spec-item"><small>Modèle</small><strong>{{ $car->model }}</strong></div>
                            <div class="spec-item"><small>Année</small><strong>{{ $car->year }}</strong></div>
                            <div class="spec-item"><small>Catégorie</small><strong>{{ $car->category->name ?? '—' }}</strong></div>
                            <div class="spec-item"><small>Transmission</small><strong>{{ $car->transmission_label }}</strong></div>
                            <div class="spec-item"><small>Carburant</small><strong>{{ $car->fuel_type_label }}</strong></div>
                            <div class="spec-item"><small>Places</small><strong>{{ $car->seats }}</strong></div>
                            <div class="spec-item"><small>Portes</small><strong>{{ $car->doors }}</strong></div>
                            <div class="spec-item"><small>Immatriculation</small><strong>{{ $car->registration_number }}</strong></div>
                            <div class="spec-item"><small>Tarif journalier</small><strong>{{ money($car->price_per_day) }}</strong></div>
                        </div>

                        <div class="divider-dashed"></div>

                        <h3 class="h6 mb-3">Conditions de location</h3>
                        <ul class="list-unstyled text-muted small mb-0">
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Âge minimum : 21 ans, permis de conduire valide depuis 2 ans.</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Caution : {{ money(config('carrent.deposit')) }} (empreinte bancaire, restituée à la restitution).</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Kilométrage illimité sur toutes les locations de 2 jours et plus.</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Annulation gratuite jusqu'à 48 heures avant la prise en charge.</li>
                            <li><i class="bi bi-check2 text-success me-2"></i>Carburant : restitution au même niveau que le départ.</li>
                        </ul>
                    </div>
                </div>

                @if ($car->reviews->isNotEmpty())
                    <div class="card-modern mt-4">
                        <div class="card-body">
                            <h2 class="h5 mb-3">Avis clients
                                <span class="text-muted fs-6 fw-normal">({{ $car->reviews->count() }})</span>
                            </h2>
                            @foreach ($car->reviews as $review)
                                <div class="pb-3 mb-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="avatar avatar-sm">{{ initials($review->user->name ?? '?') }}</span>
                                            <div>
                                                <div class="fw-semibold small">{{ $review->user->name ?? 'Client' }}</div>
                                                <div class="text-muted" style="font-size: .75rem">{{ french_date($review->created_at) }}</div>
                                            </div>
                                        </div>
                                        @include('partials.star-rating', ['rating' => $review->rating])
                                    </div>
                                    <p class="text-muted small mb-0 mt-2">{{ $review->comment }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="booking-widget">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing: .08em">À partir de</div>
                            <div class="fs-3 fw-800">{{ money($car->price_per_day) }} <span class="fs-6 text-muted fw-normal">/ jour</span></div>
                        </div>
                        <span class="badge-soft badge-soft-{{ $car->status->color() }}">{{ $car->status->label() }}</span>
                    </div>

                    @if ($car->status === \App\Enums\CarStatus::Available)
                        <form id="booking-price-form" method="GET" action="{{ route('bookings.create') }}"
                              data-price-per-day="{{ $car->price_per_day }}"
                              data-options="{{ json_encode(\App\Services\BookingService::OPTIONS) }}">
                            <input type="hidden" name="car_id" value="{{ $car->id }}">

                            <div class="mb-3">
                                <label class="form-label" for="start_date">Date de départ</label>
                                <input type="date" class="form-control" id="start_date" name="start_date"
                                       min="{{ now()->toDateString() }}"
                                       value="{{ now()->addDay()->toDateString() }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="end_date">Date de retour</label>
                                <input type="date" class="form-control" id="end_date" name="end_date"
                                       min="{{ now()->addDay()->toDateString() }}"
                                       value="{{ now()->addDays(3)->toDateString() }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="pickup_location_show">Lieu de prise en charge</label>
                                <input type="text" class="form-control" id="pickup_location_show" name="pickup_location"
                                       list="pickup-locations-show"
                                       value="{{ config('carrent.pickup_locations.0') }}" required>
                                <datalist id="pickup-locations-show">
                                    @foreach (config('carrent.pickup_locations') as $location)
                                        <option value="{{ $location }}">
                                    @endforeach
                                </datalist>
                            </div>

                            <div class="price-summary mb-3">
                                <div class="line"><span>Durée</span><span data-summary="days">3 jours</span></div>
                                <div class="line"><span>Tarif journalier</span><span data-summary="base">{{ money($car->price_per_day) }}</span></div>
                                <div data-summary-options></div>
                                <div class="line"><span>Options</span><span data-summary="options">{{ money(0) }}</span></div>
                                <div class="total d-flex justify-content-between">
                                    <span>Total estimé</span>
                                    <span data-summary="total">{{ money($car->price_per_day * 3) }}</span>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 btn-lg">
                                <i class="bi bi-calendar-check me-2"></i>Réserver ce véhicule
                            </button>
                            <div class="text-center text-muted small mt-2">
                                <i class="bi bi-shield-check me-1"></i>Aucun paiement immédiat
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div>Ce véhicule est actuellement {{ mb_strtolower($car->status->label()) }}.</div>
                        </div>
                        <a href="{{ route('cars.index') }}" class="btn btn-outline-dark w-100 mt-3">Voir les véhicules disponibles</a>
                    @endif

                    @guest
                        <div class="alert alert-info mt-3 mb-0 small">
                            <i class="bi bi-info-circle me-1"></i>
                            <a href="{{ route('login') }}" class="fw-semibold">Connectez-vous</a> pour finaliser votre réservation.
                        </div>
                    @endguest
                </div>
            </div>
        </div>

        @if ($similarCars->isNotEmpty())
            <div class="mt-5">
                <div class="section-head">
                    <span class="section-eyebrow">Vous aimerez aussi</span>
                    <h2 class="h3">Véhicules similaires</h2>
                </div>
                <div class="row g-4">
                    @foreach ($similarCars as $similar)
                        <div class="col-md-6 col-lg-4">
                            @include('partials.car-card', ['car' => $similar])
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
