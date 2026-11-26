@extends('layouts.admin')

@section('title', 'Paiements')
@section('heading', 'Gestion des paiements')
@section('subheading', $payments->total().' transaction(s)')

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-card__icon" style="background:#e7f7ef;color:#0b7a45"><i class="bi bi-check2-circle"></i></div>
                <div class="stat-card__value">{{ money($totals['paid']) }}</div>
                <div class="stat-card__label">Encaissé</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-card__icon" style="background:#fff5e1;color:#a35c00"><i class="bi bi-hourglass-split"></i></div>
                <div class="stat-card__value">{{ money($totals['pending']) }}</div>
                <div class="stat-card__label">En attente</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-card__icon" style="background:#eef1f6;color:#475569"><i class="bi bi-arrow-counterclockwise"></i></div>
                <div class="stat-card__value">{{ money($totals['refunded']) }}</div>
                <div class="stat-card__label">Remboursé</div>
            </div>
        </div>
    </div>

    <div class="card-modern">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.payments.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="search">Recherche</label>
                    <input type="search" class="form-control" id="search" name="search"
                           value="{{ request('search') }}" placeholder="Référence, client, n° réservation…">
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
                <div class="col-md-3">
                    <label class="form-label" for="method">Méthode</label>
                    <select name="method" id="method" class="form-select">
                        <option value="">Toutes</option>
                        @foreach ($methods as $value => $label)
                            <option value="{{ $value }}" @selected(request('method') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-dark flex-grow-1" type="submit"><i class="bi bi-funnel"></i></button>
                    <a href="{{ route('admin.payments.create') }}" class="btn btn-primary" title="Nouveau paiement">
                        <i class="bi bi-plus-lg"></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-modern align-middle">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Réservation</th>
                        <th>Client</th>
                        <th>Montant</th>
                        <th>Méthode</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td class="cell-title">{{ $payment->transaction_reference ?: '—' }}</td>
                            <td>
                                <a href="{{ route('admin.bookings.show', $payment->booking) }}" class="fw-semibold">
                                    {{ $payment->booking->reference }}
                                </a>
                            </td>
                            <td>{{ $payment->booking->user->name }}</td>
                            <td class="fw-semibold text-nowrap">{{ money($payment->amount) }}</td>
                            <td class="small">{{ $payment->method_label }}</td>
                            <td class="small text-muted text-nowrap">
                                {{ $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i') : '—' }}
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-{{ $payment->status->color() }}">
                                    {{ $payment->status->label() }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($payment->status !== \App\Enums\PaymentStatus::Paid)
                                    <form method="POST" action="{{ route('admin.payments.paid', $payment) }}" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-success" type="submit" title="Marquer payé">
                                            <i class="bi bi-check2"></i>
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.payments.refund', $payment) }}" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger" type="submit" title="Rembourser"
                                                data-confirm="Rembourser ce paiement ?">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Aucun paiement enregistré.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($payments->hasPages())
            <div class="card-body">{{ $payments->links() }}</div>
        @endif
    </div>
@endsection
