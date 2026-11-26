@php
    $rating = round((float) ($car->reviews_avg_rating ?? $car->reviews()->avg('rating')), 1);
@endphp
<article class="car-card" data-reveal>
    <div class="car-card__media">
        <a href="{{ route('cars.show', $car) }}" aria-label="Voir {{ $car->full_name }}">
            <img src="{{ $car->main_image_url }}" alt="{{ $car->brand }} {{ $car->model }}" loading="lazy">
        </a>

        <div class="car-card__badges">
            <span class="badge-soft badge-soft-{{ $car->status->color() }}">
                <i class="bi bi-circle-fill" style="font-size:.45rem"></i>
                {{ $car->status->label() }}
            </span>
            @if ($car->year >= now()->year)
                <span class="badge-soft badge-soft-dark">Nouveau</span>
            @endif
        </div>

        <div class="car-card__price">
            {{ money($car->price_per_day) }}
            <small>par jour</small>
        </div>
    </div>

    <div class="car-card__body">
        <div class="d-flex justify-content-between align-items-center">
            <span class="car-card__category">{{ $car->category->name ?? 'Véhicule' }}</span>
            @if ($rating > 0)
                <span class="rating"><i class="bi bi-star-fill"></i> {{ number_format($rating, 1, ',', '') }}</span>
            @endif
        </div>

        <h3 class="car-card__title">
            <a href="{{ route('cars.show', $car) }}">{{ $car->brand }} {{ $car->model }}</a>
        </h3>
        <div class="text-muted small">{{ $car->year }} · {{ $car->registration_number }}</div>

        <ul class="car-card__specs">
            <li><i class="bi bi-people"></i> {{ $car->seats }} places</li>
            <li><i class="bi bi-fuel-pump"></i> {{ $car->fuel_type_label }}</li>
            <li><i class="bi bi-gear"></i> {{ $car->transmission_label }}</li>
            <li><i class="bi bi-door-closed"></i> {{ $car->doors }} portes</li>
        </ul>

        <div class="car-card__footer">
            <a href="{{ route('cars.show', $car) }}" class="btn btn-outline-dark">Détails</a>
            @if ($car->status === \App\Enums\CarStatus::Available)
                <a href="{{ route('bookings.create', ['car_id' => $car->id]) }}" class="btn btn-primary">
                    <i class="bi bi-calendar-check me-1"></i>Réserver
                </a>
            @else
                <button class="btn btn-outline-secondary" disabled>Indisponible</button>
            @endif
        </div>
    </div>
</article>
