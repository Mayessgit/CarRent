@extends('layouts.app')

@section('title', 'Mes réservations — CarRent')

@section('content')
    <section class="page-header">
        <div class="container position-relative" style="z-index: 2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="breadcrumb-item active">Mes réservations</li>
                </ol>
            </nav>
            <h1>Mes réservations</h1>
            <p>Suivez vos locations en cours, à venir et passées.</p>
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="stat-tile">
                    <i class="bi bi-calendar2-week"></i>
                    <div><strong>{{ $stats['total'] }}</strong><small>Réservations</small></div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-tile">
                    <i class="bi bi-hourglass-split"></i>
                    <div><strong>{{ $stats['upcoming'] }}</strong><small>À venir</small></div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-tile">
                    <i class="bi bi-flag"></i>
                    <div><strong>{{ $stats['completed'] }}</strong><small>Terminées</small></div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-tile">
                    <i class="bi bi-wallet2"></i>
                    <div><strong>{{ money($stats['spent']) }}</strong><small>Dépensé</small></div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('bookings.index') }}"
               class="btn btn-sm {{ blank($status) ? 'btn-dark' : 'btn-outline-dark' }}">Toutes</a>
            @foreach ($statuses as $value => $label)
                <a href="{{ route('bookings.index', ['status' => $value]) }}"
                   class="btn btn-sm {{ $status === $value ? 'btn-dark' : 'btn-outline-dark' }}">{{ $label }}</a>
            @endforeach
        </div>

        @if ($bookings->isEmpty())
            <div class="card-modern">
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <h3>Aucune réservation {{ $status ? 'avec ce statut' : 'pour le moment' }}</h3>
                    <p>Explorez notre flotte et réservez votre prochain véhicule en quelques clics.</p>
                    <a href="{{ route('cars.index') }}" class="btn btn-primary">Voir les véhicules</a>
                </div>
            </div>
        @else
            <div class="d-flex flex-column gap-3">
                @foreach ($bookings as $booking)
                    <div class="booking-card">
                        <div class="row g-3 align-items-center">
                            <div class="col-auto">
                                <img src="{{ $booking->car->main_image_url }}" alt="{{ $booking->car->full_name }}"
                                     class="rounded-3" style="width: 112px; height: 78px; object-fit: cover">
                            </div>
                            <div class="col">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="badge-soft badge-soft-{{ $booking->status->color() }}">
                                        <i class="bi {{ $booking->status->icon() }}"></i>{{ $booking->status->label() }}
                                    </span>
                                    <span class="text-muted small">Réf. {{ $booking->reference }}</span>
                                </div>
                                <div class="fw-bold">{{ $booking->car->brand }} {{ $booking->car->model }}</div>
                                <div class="text-muted small">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ french_date($booking->start_date) }} → {{ french_date($booking->end_date) }}
                                    ({{ $booking->number_of_days }} j)
                                    <span class="mx-2">·</span>
                                    <i class="bi bi-geo-alt me-1"></i>{{ $booking->pickup_location }}
                                </div>
                            </div>
                            <div class="col-md-auto text-md-end">
                                <div class="fs-5 fw-800">{{ money($booking->total_price) }}</div>
                                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-outline-dark btn-sm mt-1">
                                    Détails <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">{{ $bookings->links() }}</div>
        @endif
    </div>
@endsection
