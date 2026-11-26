@extends('layouts.app')

@section('title', 'Réservation '.$booking->reference.' — CarRent')

@section('content')
    <section class="page-header">
        <div class="container position-relative" style="z-index: 2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('bookings.index') }}">Mes réservations</a></li>
                    <li class="breadcrumb-item active">{{ $booking->reference }}</li>
                </ol>
            </nav>
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                <div>
                    <h1>Réservation {{ $booking->reference }}</h1>
                    <p class="mb-0">Créée le {{ french_date($booking->created_at) }}</p>
                </div>
                <span class="badge-soft badge-soft-{{ $booking->status->color() }} fs-6 py-2 px-3">
                    <i class="bi {{ $booking->status->icon() }}"></i>{{ $booking->status->label() }}
                </span>
            </div>
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card-modern mb-4">
                    <div class="card-body">
                        <div class="row g-4 align-items-center">
                            <div class="col-md-4">
                                <img src="{{ $booking->car->main_image_url }}" alt="{{ $booking->car->full_name }}"
                                     class="img-fluid rounded-3" style="aspect-ratio: 16/10; object-fit: cover; width: 100%">
                            </div>
                            <div class="col-md-8">
                                <span class="car-card__category">{{ $booking->car->category->name ?? 'Véhicule' }}</span>
                                <h2 class="h5 mt-1">{{ $booking->car->brand }} {{ $booking->car->model }}</h2>
                                <div class="text-muted small mb-2">
                                    {{ $booking->car->year }} · {{ $booking->car->transmission_label }} ·
                                    {{ $booking->car->fuel_type_label }} · {{ $booking->car->seats }} places
                                </div>
                                @if ($booking->car->trashed())
                                    <span class="text-muted small">Véhicule retiré du catalogue</span>
                                @else
                                    <a href="{{ route('cars.show', $booking->car) }}" class="btn btn-outline-dark btn-sm">
                                        Voir le véhicule
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-modern mb-4">
                    <div class="card-header"><i class="bi bi-info-circle me-2"></i>Détails de la location</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="spec-item h-100">
                                    <small>Dates</small>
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
                            <div class="col-sm-6">
                                <div class="spec-item h-100">
                                    <small>Tarif journalier</small>
                                    <strong>{{ money($booking->price_per_day) }}</strong>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="spec-item h-100">
                                    <small>Options</small>
                                    <strong>{{ money($booking->options_price) }}</strong>
                                    <div class="text-muted small">Assurance / siège / conducteur</div>
                                </div>
                            </div>
                        </div>

                        @if ($booking->notes)
                            <div class="alert alert-info mt-3 mb-0">
                                <i class="bi bi-chat-left-text"></i>
                                <div><strong>Remarques :</strong> {{ $booking->notes }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card-modern">
                    <div class="card-header"><i class="bi bi-credit-card me-2"></i>Paiement</div>
                    <div class="card-body">
                        @if ($payment)
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div>
                                    <div class="fw-bold">{{ money($payment->amount) }}</div>
                                    <div class="text-muted small">
                                        {{ $payment->method_label }}
                                        @if ($payment->transaction_reference)
                                            · Réf. {{ $payment->transaction_reference }}
                                        @endif
                                    </div>
                                </div>
                                <span class="badge-soft badge-soft-{{ $payment->status->color() }}">
                                    {{ $payment->status->label() }}
                                </span>
                            </div>
                        @else
                            <p class="text-muted mb-0">
                                Le paiement sera enregistré par nos équipes à la confirmation de la réservation.
                                Vous pouvez régler en agence par carte, espèces ou virement.
                            </p>
                        @endif
                    </div>
                </div>

                @if ($booking->isReviewable())
                    <div class="card-modern mt-4">
                        <div class="card-header"><i class="bi bi-star me-2"></i>Laisser un avis</div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('reviews.store', $booking) }}">
                                @csrf
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-3">
                                        <label class="form-label" for="rating">Note</label>
                                        <select name="rating" id="rating" class="form-select" required>
                                            <option value="5">5 — Excellent</option>
                                            <option value="4">4 — Très bien</option>
                                            <option value="3">3 — Bien</option>
                                            <option value="2">2 — Moyen</option>
                                            <option value="1">1 — Décevant</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="comment">Commentaire</label>
                                        <input type="text" class="form-control" id="comment" name="comment"
                                               placeholder="Votre expérience avec ce véhicule…" maxlength="1500">
                                    </div>
                                    <div class="col-md-3">
                                        <button class="btn btn-primary w-100" type="submit">Publier</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="booking-widget">
                    <div class="price-summary mb-3">
                        <div class="line">
                            <span>{{ $booking->number_of_days }} j × {{ money($booking->price_per_day) }}</span>
                            <span>{{ money($booking->number_of_days * $booking->price_per_day) }}</span>
                        </div>
                        <div class="line"><span>Options</span><span>{{ money($booking->options_price) }}</span></div>
                        <div class="total d-flex justify-content-between">
                            <span>Total</span>
                            <span>{{ money($booking->total_price) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('bookings.confirmation', $booking) }}" class="btn btn-dark w-100 mb-2">
                        <i class="bi bi-file-earmark-pdf me-2"></i>Télécharger la confirmation
                    </a>

                    @if ($canCancel)
                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label" for="reason">Motif (optionnel)</label>
                                <input type="text" class="form-control form-control-sm" id="reason" name="reason"
                                       maxlength="500" placeholder="Changement de programme…">
                            </div>
                            <button type="submit" class="btn btn-outline-danger w-100"
                                    data-confirm="Confirmer l'annulation de cette réservation ?">
                                <i class="bi bi-x-circle me-2"></i>Annuler la réservation
                            </button>
                        </form>
                    @endif

                    <div class="divider-dashed"></div>

                    <h3 class="h6 mb-3">Suivi de la réservation</h3>
                    @php
                        $steps = [
                            'pending' => 'Demande envoyée',
                            'confirmed' => 'Confirmée par CarRent',
                            'ongoing' => 'Véhicule récupéré',
                            'completed' => 'Location terminée',
                        ];
                        $order = array_keys($steps);
                        $currentIndex = array_search($booking->status->value, $order, true);
                    @endphp
                    <ul class="timeline">
                        @foreach ($steps as $key => $label)
                            @php
                                $index = array_search($key, $order, true);
                                $done = $booking->status->value === 'cancelled'
                                    ? false
                                    : ($currentIndex !== false && $index <= $currentIndex);
                            @endphp
                            <li class="{{ $done ? 'is-done' : '' }}">
                                <i></i>
                                <strong>{{ $label }}</strong>
                                <span>
                                    @if ($key === 'pending') {{ french_date($booking->created_at) }}
                                    @elseif ($done) Validé
                                    @else En attente
                                    @endif
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    @if ($booking->status->value === 'cancelled')
                        <div class="alert alert-danger mb-0">
                            <i class="bi bi-x-octagon"></i>
                            <div>Cette réservation a été annulée{{ $booking->cancelled_at ? ' le '.french_date($booking->cancelled_at) : '' }}.</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
