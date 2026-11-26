@extends('layouts.admin')

@section('title', $user->name)
@section('heading', $user->name)
@section('subheading', 'Client depuis le ' . french_date($user->created_at))

@section('content')
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card-modern mb-3">
                <div class="card-body text-center">
                    <span class="avatar avatar-lg mx-auto mb-3">{{ $user->initials }}</span>
                    <h2 class="h5 mb-1">{{ $user->name }}</h2>
                    <div class="text-muted small mb-2">{{ $user->email }}</div>
                    <span class="badge-soft badge-soft-{{ $user->status->color() }}">{{ $user->status->label() }}</span>

                    <div class="divider-dashed"></div>

                    <ul class="list-unstyled small text-start mb-3">
                        <li class="mb-2"><i class="bi bi-telephone me-2 text-muted"></i>{{ $user->phone ?: 'Non renseigné' }}</li>
                        <li class="mb-2"><i class="bi bi-geo-alt me-2 text-muted"></i>{{ $user->address ?: 'Non renseignée' }}</li>
                        <li><i class="bi bi-calendar3 me-2 text-muted"></i>Inscrit le {{ french_date($user->created_at) }}</li>
                    </ul>

                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil me-1"></i>Modifier la fiche
                        </a>
                        <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                            @csrf
                            <button class="btn btn-outline-{{ $user->isActive() ? 'danger' : 'success' }} btn-sm w-100"
                                    type="submit" data-confirm="Confirmer le changement de statut de ce compte ?">
                                <i class="bi {{ $user->isActive() ? 'bi-person-slash' : 'bi-person-check' }} me-1"></i>
                                {{ $user->isActive() ? 'Désactiver le compte' : 'Réactiver le compte' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-modern">
                <div class="card-header"><i class="bi bi-graph-up me-2"></i>Activité</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Réservations totales</span>
                        <strong>{{ $bookings->total() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Total dépensé</span>
                        <strong>{{ money($totalSpent) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Avis déposés</span>
                        <strong>{{ $user->reviews()->count() }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-2"></i>Historique des réservations</span>
                    <a href="{{ route('admin.bookings.index', ['search' => $user->email]) }}" class="small">Filtrer</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-modern align-middle">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Véhicule</th>
                                <th>Période</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings as $booking)
                                <tr>
                                    <td class="cell-title">{{ $booking->reference }}</td>
                                    <td>{{ $booking->car->brand }} {{ $booking->car->model }}</td>
                                    <td class="small text-nowrap">
                                        {{ $booking->start_date->format('d/m/Y') }} → {{ $booking->end_date->format('d/m/Y') }}
                                    </td>
                                    <td class="fw-semibold">{{ money($booking->total_price) }}</td>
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
                                    <td colspan="6" class="text-center text-muted py-4">Aucune réservation.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($bookings->hasPages())
                    <div class="card-body">{{ $bookings->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
