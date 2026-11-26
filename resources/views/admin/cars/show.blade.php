@extends('layouts.admin')

@section('title', $car->full_name)
@section('heading', $car->brand.' '.$car->model)
@section('subheading', $car->year.' · '.$car->registration_number)

@section('content')
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card-modern mb-3">
                <img src="{{ $car->main_image_url }}" alt="{{ $car->full_name }}"
                     style="width: 100%; aspect-ratio: 16/9; object-fit: cover"
                     class="rounded-top">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <span class="car-card__category">{{ $car->category->name ?? 'Véhicule' }}</span>
                            <h2 class="h5 mb-0 mt-1">{{ $car->full_name }}</h2>
                        </div>
                        <span class="badge-soft badge-soft-{{ $car->status->color() }}">{{ $car->status->label() }}</span>
                    </div>
                    <p class="text-muted small mb-0">{{ $car->description }}</p>
                </div>
            </div>

            @if ($car->images->isNotEmpty())
                <div class="card-modern mb-3">
                    <div class="card-header"><i class="bi bi-images me-2"></i>Galerie</div>
                    <div class="card-body">
                        <div class="row g-2">
                            @foreach ($car->images as $image)
                                <div class="col-4">
                                    <img src="{{ $image->url }}" alt="" class="img-fluid rounded-2"
                                         style="aspect-ratio: 4/3; object-fit: cover; width: 100%">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-5">
            <div class="card-modern mb-3">
                <div class="card-header"><i class="bi bi-speedometer2 me-2"></i>Caractéristiques</div>
                <div class="card-body">
                    <div class="spec-grid">
                        <div class="spec-item"><small>Prix / jour</small><strong>{{ money($car->price_per_day) }}</strong></div>
                        <div class="spec-item"><small>Transmission</small><strong>{{ $car->transmission_label }}</strong></div>
                        <div class="spec-item"><small>Carburant</small><strong>{{ $car->fuel_type_label }}</strong></div>
                        <div class="spec-item"><small>Places</small><strong>{{ $car->seats }}</strong></div>
                        <div class="spec-item"><small>Portes</small><strong>{{ $car->doors }}</strong></div>
                        <div class="spec-item"><small>Réservations</small><strong>{{ $car->bookings->count() }}</strong></div>
                    </div>
                    <div class="alert alert-info mt-3 mb-0">
                        <i class="bi bi-cash-coin"></i>
                        <div>Revenus générés : <strong>{{ money($revenue) }}</strong> (locations terminées)</div>
                    </div>
                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-primary">
                            <i class="bi bi-pencil me-1"></i>Modifier le véhicule
                        </a>
                        <a href="{{ route('cars.show', $car) }}" target="_blank" class="btn btn-outline-dark">
                            <i class="bi bi-box-arrow-up-right me-1"></i>Voir sur le site
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-modern">
                <div class="card-header"><i class="bi bi-clock-history me-2"></i>Dernières réservations</div>
                <div class="card-body p-0">
                    @forelse ($bookings as $booking)
                        <a href="{{ route('admin.bookings.show', $booking) }}"
                           class="d-flex justify-content-between align-items-center gap-2 p-3 border-bottom text-decoration-none">
                            <div>
                                <div class="small fw-semibold text-dark">{{ $booking->user->name }}</div>
                                <div class="text-muted" style="font-size: .76rem">
                                    {{ $booking->start_date->format('d/m/Y') }} → {{ $booking->end_date->format('d/m/Y') }}
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="small fw-semibold">{{ money($booking->total_price) }}</div>
                                <span class="badge-soft badge-soft-{{ $booking->status->color() }}">{{ $booking->status->label() }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="p-3 text-center text-muted small">Aucune réservation pour ce véhicule.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
