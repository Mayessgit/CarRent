@extends('layouts.admin')

@section('title', 'Nouveau paiement')
@section('heading', 'Enregistrer un paiement')
@section('subheading', 'Saisissez un règlement pour une réservation existante')

@section('content')
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card-modern">
                <div class="card-header"><i class="bi bi-credit-card me-2"></i>Détails du paiement</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.payments.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label" for="booking_id">Réservation *</label>
                            <select name="booking_id" id="booking_id" class="form-select @error('booking_id') is-invalid @enderror" required>
                                <option value="">Sélectionner une réservation…</option>
                                @foreach ($bookings as $item)
                                    <option value="{{ $item->id }}"
                                        @selected(old('booking_id', $booking->id ?? null) == $item->id)>
                                        {{ $item->reference }} — {{ $item->user->name }} — {{ $item->car->brand }} {{ $item->car->model }}
                                        ({{ money($item->total_price) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('booking_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="amount">Montant (TND) *</label>
                                <input type="number" step="0.01" min="0.01" id="amount" name="amount"
                                       class="form-control @error('amount') is-invalid @enderror"
                                       value="{{ old('amount', $booking->total_price ?? '') }}" required>
                                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="payment_method">Méthode *</label>
                                <select name="payment_method" id="payment_method" class="form-select">
                                    @foreach ($methods as $value => $label)
                                        <option value="{{ $value }}" @selected(old('payment_method') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="status">Statut *</label>
                                <select name="status" id="status" class="form-select">
                                    @foreach ($statuses as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', 'paid') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="paid_at">Date de paiement</label>
                                <input type="datetime-local" id="paid_at" name="paid_at" class="form-control"
                                       value="{{ old('paid_at', now()->format('Y-m-d\TH:i')) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="transaction_reference">Référence de transaction</label>
                                <input type="text" id="transaction_reference" name="transaction_reference"
                                       class="form-control @error('transaction_reference') is-invalid @enderror"
                                       value="{{ old('transaction_reference') }}" placeholder="TX-XXXX, virement n°…">
                                @error('transaction_reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check2-circle me-1"></i>Enregistrer le paiement
                            </button>
                            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-dark">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            @if ($booking)
                <div class="card-modern">
                    <div class="card-header"><i class="bi bi-receipt me-2"></i>Réservation sélectionnée</div>
                    <div class="card-body">
                        <div class="fw-bold">{{ $booking->reference }}</div>
                        <div class="text-muted small mb-3">
                            {{ $booking->user->name }} · {{ $booking->car->brand }} {{ $booking->car->model }}
                        </div>
                        <div class="price-summary">
                            <div class="line"><span>Période</span><span>{{ $booking->number_of_days }} j</span></div>
                            <div class="line"><span>Statut</span><span>{{ $booking->status->label() }}</span></div>
                            <div class="total d-flex justify-content-between">
                                <span>Montant dû</span>
                                <span>{{ money($booking->total_price) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i>
                    <div>
                        Sélectionnez une réservation dans la liste pour pré-remplir automatiquement le montant.
                        Les paiements peuvent être saisis en espèces, virement ou carte, et complétés plus tard
                        par un prestataire en ligne.
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
