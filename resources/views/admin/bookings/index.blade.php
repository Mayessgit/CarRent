@extends('layouts.admin')

@section('title', 'Réservations')
@section('heading', 'Gestion des réservations')
@section('subheading', $bookings->total().' réservation(s)')

@section('content')
    <div class="card-modern">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="search">Recherche</label>
                    <input type="search" class="form-control" id="search" name="search"
                           value="{{ request('search') }}" placeholder="Client, e-mail, véhicule, n°…">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="status">Statut</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Tous</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="from">Du</label>
                    <input type="date" class="form-control" id="from" name="from" value="{{ request('from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="to">Au</label>
                    <input type="date" class="form-control" id="to" name="to" value="{{ request('to') }}">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-dark flex-grow-1" type="submit"><i class="bi bi-funnel"></i></button>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-dark" title="Réinitialiser">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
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
                        <th>Paiement</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>
                                <div class="cell-title">{{ $booking->reference }}</div>
                                <div class="text-muted small">{{ french_date($booking->created_at) }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar avatar-sm">{{ initials($booking->user->name) }}</span>
                                    <div>
                                        <div class="cell-title">{{ $booking->user->name }}</div>
                                        <div class="text-muted small">{{ $booking->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $booking->car->brand }} {{ $booking->car->model }}</div>
                                <div class="text-muted small">{{ $booking->car->registration_number }}</div>
                            </td>
                            <td class="text-nowrap small">
                                {{ $booking->start_date->format('d/m/Y') }}<br>
                                <span class="text-muted">→ {{ $booking->end_date->format('d/m/Y') }}</span>
                                <div class="text-muted">{{ $booking->number_of_days }} jour(s)</div>
                            </td>
                            <td class="fw-semibold text-nowrap">{{ money($booking->total_price) }}</td>
                            <td>
                                @if ($booking->payment)
                                    <span class="badge-soft badge-soft-{{ $booking->payment->status->color() }}">
                                        {{ $booking->payment->status->label() }}
                                    </span>
                                @else
                                    <span class="badge-soft badge-soft-secondary">Non réglé</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-{{ $booking->status->color() }}">
                                    {{ $booking->status->label() }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-dark">
                                    <i class="bi bi-eye"></i> Détails
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Aucune réservation ne correspond à ces critères.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($bookings->hasPages())
            <div class="card-body">{{ $bookings->links() }}</div>
        @endif
    </div>
@endsection
