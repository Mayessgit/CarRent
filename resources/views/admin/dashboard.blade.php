@extends('layouts.admin')

@section('title', 'Tableau de bord')
@section('heading', 'Tableau de bord')
@section('subheading', 'Vue d\'ensemble de l\'activité CarRent — ' . now()->locale('fr')->isoFormat('MMMM YYYY'))

@push('styles')
    <style>
        .kpi-icon-1 { background: #e8efff; color: #1d4ed8; }
        .kpi-icon-2 { background: #e7f7ef; color: #0b7a45; }
        .kpi-icon-3 { background: #fff2e8; color: #ef5b0c; }
        .kpi-icon-4 { background: #f3e8ff; color: #7c3aed; }
    </style>
@endpush

@section('content')
    @php
        $cards = [
            ['label' => 'Véhicules en flotte', 'value' => $kpis['cars_total'], 'icon' => 'bi-car-front', 'class' => 'kpi-icon-1', 'trend' => $kpis['cars_available'].' disponibles', 'link' => route('admin.cars.index')],
            ['label' => 'Voitures louées', 'value' => $kpis['cars_rented'], 'icon' => 'bi-key', 'class' => 'kpi-icon-3', 'trend' => $kpis['occupancy_rate'].'% de la flotte', 'link' => route('admin.cars.index', ['status' => 'rented'])],
            ['label' => 'Clients', 'value' => $kpis['clients_total'], 'icon' => 'bi-people', 'class' => 'kpi-icon-2', 'trend' => 'Comptes actifs', 'link' => route('admin.users.index')],
            ['label' => 'Réservations', 'value' => $kpis['bookings_total'], 'icon' => 'bi-calendar2-week', 'class' => 'kpi-icon-4', 'trend' => $kpis['bookings_pending'].' en attente', 'link' => route('admin.bookings.index')],
            ['label' => 'Revenus totaux', 'value' => money($kpis['revenue_total']), 'icon' => 'bi-cash-stack', 'class' => 'kpi-icon-2', 'trend' => 'Paiements encaissés', 'link' => route('admin.payments.index')],
            ['label' => 'Revenus du mois', 'value' => money($kpis['revenue_month']), 'icon' => 'bi-graph-up-arrow', 'class' => 'kpi-icon-3', 'trend' => now()->locale('fr')->isoFormat('MMMM'), 'link' => route('admin.payments.index')],
            ['label' => 'En attente', 'value' => $kpis['bookings_pending'], 'icon' => 'bi-hourglass-split', 'class' => 'kpi-icon-4', 'trend' => 'À confirmer', 'link' => route('admin.bookings.index', ['status' => 'pending'])],
            ['label' => 'Taux d\'occupation', 'value' => $kpis['occupancy_rate'].' %', 'icon' => 'bi-speedometer2', 'class' => 'kpi-icon-1', 'trend' => $kpis['bookings_ongoing'].' locations en cours', 'link' => route('admin.bookings.index', ['status' => 'ongoing'])],
        ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach ($cards as $card)
            <div class="col-sm-6 col-xl-3">
                <a href="{{ $card['link'] }}" class="stat-card d-block text-decoration-none">
                    <div class="stat-card__icon {{ $card['class'] }}"><i class="bi {{ $card['icon'] }}"></i></div>
                    <div class="stat-card__value">{{ $card['value'] }}</div>
                    <div class="stat-card__label">{{ $card['label'] }}</div>
                    <div class="text-muted small mt-2">{{ $card['trend'] }}</div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-8">
            <div class="chart-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h3>Évolution des revenus</h3>
                        <p>Paiements encaissés sur les 12 derniers mois</p>
                    </div>
                    <span class="badge-soft badge-soft-success">{{ money($kpis['revenue_month']) }} ce mois</span>
                </div>
                <canvas id="revenueChart" height="280"></canvas>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="chart-card">
                <h3>Répartition des catégories</h3>
                <p>Nombre de véhicules par catégorie</p>
                <canvas id="categoriesChart" height="280"></canvas>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-8">
            <div class="chart-card">
                <h3>Réservations par mois</h3>
                <p>Volume de demandes enregistrées</p>
                <canvas id="bookingsChart" height="260"></canvas>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="chart-card">
                <h3>Statuts des réservations</h3>
                <p>Répartition actuelle</p>
                <canvas id="statusesChart" height="260"></canvas>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-7">
            <div class="card-modern h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-calendar2-check me-2"></i>Départs des 7 prochains jours</span>
                    <a href="{{ route('admin.bookings.index') }}" class="small">Toutes les réservations</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-modern align-middle">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Véhicule</th>
                                <th>Départ</th>
                                <th>Statut</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($upcoming as $booking)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="avatar avatar-sm">{{ initials($booking->user->name) }}</span>
                                            <div>
                                                <div class="cell-title">{{ $booking->user->name }}</div>
                                                <div class="text-muted small">{{ $booking->reference }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $booking->car->brand }} {{ $booking->car->model }}</td>
                                    <td class="text-nowrap">{{ french_date($booking->start_date) }}</td>
                                    <td>
                                        <span class="badge-soft badge-soft-{{ $booking->status->color() }}">
                                            {{ $booking->status->label() }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-dark">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Aucun départ prévu cette semaine.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card-modern h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-trophy me-2"></i>Véhicules les plus loués</span>
                    <a href="{{ route('admin.cars.index') }}" class="small">Gérer</a>
                </div>
                <div class="card-body">
                    @foreach ($topCars as $car)
                        <div class="d-flex align-items-center gap-3 {{ ! $loop->last ? 'pb-3 mb-3 border-bottom' : '' }}">
                            <img src="{{ $car->main_image_url }}" alt="{{ $car->full_name }}"
                                 class="rounded-3" style="width: 64px; height: 48px; object-fit: cover">
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">{{ $car->brand }} {{ $car->model }}</div>
                                <div class="text-muted" style="font-size: .78rem">
                                    {{ $car->bookings_count }} location(s) · {{ money($car->price_per_day) }}/jour
                                </div>
                                <div class="progress mt-1" style="height: 5px">
                                    @php $max = max(1, $topCars->max('bookings_count')); @endphp
                                    <div class="progress-bar" style="width: {{ ($car->bookings_count / $max) * 100 }}%"></div>
                                </div>
                            </div>
                            <span class="badge-soft badge-soft-{{ $car->status->color() }}">{{ $car->status->label() }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="card-modern mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-clock-history me-2"></i>Dernières réservations</span>
            <a href="{{ route('admin.bookings.index') }}" class="small">Voir tout</a>
        </div>
        <div class="table-responsive">
            <table class="table table-modern align-middle">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Client</th>
                        <th>Véhicule</th>
                        <th>Période</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($latestBookings as $booking)
                        <tr>
                            <td class="cell-title">{{ $booking->reference }}</td>
                            <td>{{ $booking->user->name }}</td>
                            <td>{{ $booking->car->brand }} {{ $booking->car->model }}</td>
                            <td class="text-nowrap small text-muted">
                                {{ $booking->start_date->format('d/m') }} → {{ $booking->end_date->format('d/m/Y') }}
                            </td>
                            <td class="fw-semibold">{{ money($booking->total_price) }}</td>
                            <td><span class="badge-soft badge-soft-{{ $booking->status->color() }}">{{ $booking->status->label() }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-dark">
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script type="application/json" id="dashboard-data">
        {!! json_encode([
            'labels' => $series['labels'],
            'revenue' => $series['revenue'],
            'bookings' => $series['bookings'],
            'categoryLabels' => $categories['labels'],
            'categoryValues' => $categories['values'],
            'statusLabels' => array_keys($statuses),
            'statusValues' => array_values($statuses),
        ]) !!}
    </script>
@endsection

@push('scripts')
    <script src="{{ asset('vendor/chart.umd.min.js') }}"></script>
    <script src="{{ asset('js/admin.js') }}"></script>
@endpush
