@extends('layouts.admin')

@section('title', 'Réservation '.$booking->reference)
@section('heading', 'Réservation '.$booking->reference)
@section('subheading', 'Créée le ' . french_date($booking->created_at))

@section('content')
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card-modern mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-info-circle me-2"></i>Détails</span>
                    <span class="badge-soft badge-soft-{{ $booking->status->color() }}">{{ $booking->status->label() }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="spec-item h-100">
                                <small>Période</small>
                                <strong>{{ french_date($booking->start_date) }} → {{ french_date($booking->end_date) }}</strong>
                                <div class="text-muted small">{{ $booking->number_of_days }} jour(s)</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="spec-item h-100">
                                <small>Lieux</small>
                                <strong>{{ $booking->pickup_location }}</strong>
                                <div class="text-muted small">Restitution : {{ $booking->return_location }}</div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="spec-item h-100">
                                <small>Tarif / jour</small>
                                <strong>{{ money($booking->price_per_day) }}</strong>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="spec-item h-100">
                                <small>Options</small>
                                <strong>{{ money($booking->options_price) }}</strong>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="spec-item h-100">
                                <small>Total</small>
                                <strong class="text-orange">{{ money($booking->total_price) }}</strong>
                            </div>
                        </div>
                    </div>

                    @if ($booking->notes)
                        <div class="alert alert-info mt-3 mb-0">
                            <i class="bi bi-chat-left-text"></i>
                            <div><strong>Remarques client :</strong> {{ $booking->notes }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card-modern mb-3">
                <div class="card-header"><i class="bi bi-pencil-square me-2"></i>Modifier la réservation</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label" for="status">Statut</label>
                                <select name="status" id="status" class="form-select">
                                    @foreach (\App\Enums\BookingStatus::options() as $value => $label)
                                        <option value="{{ $value }}" @selected($booking->status->value === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @if (count($transitions))
                                    <div class="form-text">
                                        Transitions autorisées :
                                        {{ collect($transitions)->map->label()->implode(', ') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="start_date">Début</label>
                                <input type="date" class="form-control" id="start_date" name="start_date"
                                       value="{{ $booking->start_date->toDateString() }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="end_date">Fin</label>
                                <input type="date" class="form-control" id="end_date" name="end_date"
                                       value="{{ $booking->end_date->toDateString() }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="pickup_location">Récupération</label>
                                <input type="text" class="form-control" id="pickup_location" name="pickup_location"
                                       value="{{ $booking->pickup_location }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="return_location">Restitution</label>
                                <input type="text" class="form-control" id="return_location" name="return_location"
                                       value="{{ $booking->return_location }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="notes">Notes internes</label>
                                <input type="text" class="form-control" id="notes" name="notes" value="{{ $booking->notes }}">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">
                            <i class="bi bi-check2 me-1"></i>Enregistrer
                        </button>
                    </form>
                </div>
            </div>

            <div class="card-modern">
                <div class="card-header"><i class="bi bi-credit-card me-2"></i>Paiement</div>
                <div class="card-body">
                    @if ($booking->payment)
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                            <div>
                                <div class="fs-5 fw-bold">{{ money($booking->payment->amount) }}</div>
                                <div class="text-muted small">
                                    {{ $booking->payment->method_label }}
                                    @if ($booking->payment->transaction_reference)
                                        · Réf. {{ $booking->payment->transaction_reference }}
                                    @endif
                                    @if ($booking->payment->paid_at)
                                        · {{ $booking->payment->paid_at->format('d/m/Y H:i') }}
                                    @endif
                                </div>
                            </div>
                            <span class="badge-soft badge-soft-{{ $booking->payment->status->color() }}">
                                {{ $booking->payment->status->label() }}
                            </span>
                        </div>

                        <div class="d-flex gap-2">
                            @if ($booking->payment->status !== \App\Enums\PaymentStatus::Paid)
                                <form method="POST" action="{{ route('admin.payments.paid', $booking->payment) }}">
                                    @csrf
                                    <button class="btn btn-success btn-sm" type="submit">
                                        <i class="bi bi-check2-circle me-1"></i>Marquer comme payé
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.payments.refund', $booking->payment) }}">
                                    @csrf
                                    <button class="btn btn-outline-danger btn-sm" type="submit"
                                            data-confirm="Rembourser ce paiement ?">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i>Rembourser
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <p class="text-muted small">Aucun paiement enregistré pour cette réservation.</p>
                    @endif

                    <div class="divider-dashed"></div>

                    <form method="POST" action="{{ route('admin.payments.store') }}" class="row g-2 align-items-end">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                        <div class="col-md-3">
                            <label class="form-label" for="amount">Montant (TND)</label>
                            <input type="number" step="0.01" id="amount" name="amount" class="form-control"
                                   value="{{ $booking->payment->amount ?? $booking->total_price }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="payment_method">Méthode</label>
                            <select name="payment_method" id="payment_method" class="form-select">
                                @foreach ($paymentMethods as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="status">Statut</label>
                            <select name="status" id="status" class="form-select">
                                @foreach ($paymentStatuses as $value => $label)
                                    <option value="{{ $value }}" @selected($value === 'paid')>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-dark w-100" type="submit">
                                <i class="bi bi-plus-lg me-1"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-modern mb-3">
                <div class="card-header"><i class="bi bi-person me-2"></i>Client</div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="avatar avatar-lg">{{ initials($booking->user->name) }}</span>
                        <div>
                            <div class="fw-bold">{{ $booking->user->name }}</div>
                            <div class="text-muted small">{{ $booking->user->email }}</div>
                        </div>
                    </div>
                    <ul class="list-unstyled small mb-3">
                        <li class="mb-1"><i class="bi bi-telephone me-2 text-muted"></i>{{ $booking->user->phone ?: '—' }}</li>
                        <li><i class="bi bi-geo-alt me-2 text-muted"></i>{{ $booking->user->address ?: '—' }}</li>
                    </ul>
                    <a href="{{ route('admin.users.show', $booking->user) }}" class="btn btn-outline-dark btn-sm w-100">
                        Voir la fiche client
                    </a>
                </div>
            </div>

            <div class="card-modern mb-3">
                <div class="card-header"><i class="bi bi-car-front me-2"></i>Véhicule</div>
                <div class="card-body">
                    <img src="{{ $booking->car->main_image_url }}" alt="{{ $booking->car->full_name }}"
                         class="img-fluid rounded-3 mb-3" style="aspect-ratio: 16/10; object-fit: cover">
                    <div class="fw-bold">{{ $booking->car->full_name }}</div>
                    <div class="text-muted small mb-2">
                        {{ $booking->car->registration_number }} · {{ $booking->car->transmission_label }}
                    </div>
                    @if ($booking->car->trashed())
                        <div class="text-muted small">Véhicule retiré du catalogue</div>
                    @else
                        <a href="{{ route('admin.cars.show', $booking->car) }}" class="btn btn-outline-dark btn-sm w-100">
                            Fiche du véhicule
                        </a>
                    @endif
                </div>
            </div>

            <div class="card-modern">
                <div class="card-header"><i class="bi bi-lightning-charge me-2"></i>Actions rapides</div>
                <div class="card-body d-grid gap-2">
                    @if ($booking->status->value === 'pending')
                        <form method="POST" action="{{ route('admin.bookings.confirm', $booking) }}">
                            @csrf
                            <button class="btn btn-success w-100" type="submit">
                                <i class="bi bi-check2-circle me-1"></i>Confirmer la réservation
                            </button>
                        </form>
                    @endif

                    @if (in_array($booking->status->value, ['pending', 'confirmed'], true))
                        <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}">
                            @csrf
                            <button class="btn btn-outline-danger w-100" type="submit"
                                    data-confirm="Annuler cette réservation ? Le paiement éventuel sera remboursé.">
                                <i class="bi bi-x-circle me-1"></i>Annuler la réservation
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('bookings.confirmation', $booking) }}" class="btn btn-outline-dark">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Confirmation PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
