@extends('layouts.app')

@section('title', 'Réserver '.$car->brand.' '.$car->model.' — CarRent')

@section('content')
    <section class="page-header">
        <div class="container position-relative" style="z-index: 2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('cars.index') }}">Nos voitures</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cars.show', $car) }}">{{ $car->brand }} {{ $car->model }}</a></li>
                    <li class="breadcrumb-item active">Réservation</li>
                </ol>
            </nav>
            <h1>Finaliser ma réservation</h1>
            <p>Vérifiez les informations puis confirmez : le montant est recalculé côté serveur.</p>
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        <form id="booking-price-form" method="POST" action="{{ route('bookings.store') }}"
              data-price-per-day="{{ $car->price_per_day }}"
              data-options="{{ json_encode($options) }}">
            @csrf
            <input type="hidden" name="car_id" value="{{ $car->id }}">

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card-modern mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-calendar3 me-2"></i>Dates et lieux</span>
                            <span class="badge-soft badge-soft-secondary">{{ $car->full_name }}</span>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="start_date">Date de début *</label>
                                    <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                           id="start_date" name="start_date" min="{{ now()->toDateString() }}"
                                           value="{{ old('start_date', $defaultStart) }}" required>
                                    @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="end_date">Date de fin *</label>
                                    <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                                           id="end_date" name="end_date" min="{{ $defaultStart }}"
                                           value="{{ old('end_date', $defaultEnd) }}" required>
                                    @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="pickup_location">Lieu de récupération *</label>
                                    <input type="text" class="form-control @error('pickup_location') is-invalid @enderror"
                                           id="pickup_location" name="pickup_location" list="agencies"
                                           value="{{ old('pickup_location', $pickupLocation ?? config('carrent.pickup_locations.0')) }}" required>
                                    <datalist id="agencies">
                                        @foreach (config('carrent.pickup_locations') as $location)
                                            <option value="{{ $location }}">
                                        @endforeach
                                    </datalist>
                                    @error('pickup_location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="return_location">Lieu de restitution *</label>
                                    <input type="text" class="form-control @error('return_location') is-invalid @enderror"
                                           id="return_location" name="return_location" list="agencies"
                                           value="{{ old('return_location', $pickupLocation ?? config('carrent.pickup_locations.0')) }}" required>
                                    @error('return_location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="notes">Remarques (optionnel)</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3"
                                              placeholder="Vol arrivant à 22h, siège bébé, conducteur additionnel…">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-modern">
                        <div class="card-header"><i class="bi bi-plus-square me-2"></i>Options supplémentaires</div>
                        <div class="card-body">
                            <div class="row g-3">
                                @foreach ($options as $key => $option)
                                    <div class="col-md-4">
                                        <label class="d-block border rounded-3 p-3 h-100" style="cursor:pointer">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="options[{{ $key }}]" value="1"
                                                       id="option-{{ $key }}"
                                                       @checked(old('options.'.$key))>
                                                <label class="form-check-label fw-semibold" for="option-{{ $key }}">
                                                    {{ $option['label'] }}
                                                </label>
                                            </div>
                                            <div class="small text-muted mt-1">
                                                +{{ money($option['fee']) }}{{ $option['per_day'] ? ' / jour' : '' }}
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="booking-widget">
                        <div class="d-flex gap-3 mb-3">
                            <img src="{{ $car->main_image_url }}" alt="{{ $car->full_name }}"
                                 class="rounded-3" style="width: 96px; height: 72px; object-fit: cover">
                            <div>
                                <div class="fw-bold">{{ $car->brand }} {{ $car->model }}</div>
                                <div class="text-muted small">{{ $car->year }} · {{ $car->category->name ?? '' }}</div>
                                <div class="text-muted small">{{ $car->transmission_label }} · {{ $car->fuel_type_label }}</div>
                            </div>
                        </div>

                        <div class="price-summary">
                            <div class="line"><span>Durée</span><span data-summary="days">{{ $pricing['days'] }} jours</span></div>
                            <div class="line"><span>Tarif journalier</span><span data-summary="base">{{ money($pricing['price_per_day']) }}</span></div>
                            <div data-summary-options></div>
                            <div class="line"><span>Options</span><span data-summary="options">{{ money($pricing['options_price']) }}</span></div>
                            <div class="total d-flex justify-content-between">
                                <span>Total</span>
                                <span data-summary="total">{{ money($pricing['total_price']) }}</span>
                            </div>
                        </div>

                        <div class="form-check mt-3">
                            <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox"
                                   id="terms" name="terms" value="1" @checked(old('terms')) required>
                            <label class="form-check-label small" for="terms">
                                J'accepte les <a href="#">conditions générales de location</a> et confirme avoir
                                pris connaissance des règles d'âge et de caution.
                            </label>
                            @error('terms')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg mt-3">
                            <i class="bi bi-check2-circle me-2"></i>Confirmer la réservation
                        </button>
                        <p class="text-muted small text-center mb-0 mt-2">
                            Paiement à l'agence ou en ligne après confirmation. Annulation gratuite jusqu'à 48h.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
