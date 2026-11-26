@extends('layouts.app')

@section('title', 'CarRent — Votre liberté commence au volant')

@section('content')
    <section class="hero">
        <div class="container position-relative" style="z-index: 2">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="hero-eyebrow">
                        <i class="bi bi-stars"></i> Location de voitures premium
                    </span>
                    <h1 class="mt-3 mb-4">
                        Votre liberté<br>commence <em>au volant.</em>
                    </h1>
                    <p class="lead mb-4">
                        Une flotte récente, des tarifs transparents et une réservation en ligne
                        en moins de trois minutes. Prenez la route avec CarRent, partout en Tunisie.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('cars.index') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-car-front-fill me-2"></i>Découvrir la flotte
                        </a>
                        <a href="#etapes" class="btn btn-outline-light btn-lg">
                            Comment ça marche
                        </a>
                    </div>

                    <div class="hero-stats">
                        <div>
                            <strong>{{ $stats['cars'] }}+</strong>
                            <span>Véhicules</span>
                        </div>
                        <div>
                            <strong>{{ $stats['clients'] }}+</strong>
                            <span>Clients satisfaits</span>
                        </div>
                        <div>
                            <strong>{{ $stats['cities'] }}</strong>
                            <span>Villes couvertes</span>
                        </div>
                        <div>
                            <strong>4,8/5</strong>
                            <span>Note moyenne</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="search-panel" data-reveal>
            <form action="{{ route('cars.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label" for="pickup_location">Lieu de prise en charge</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-0 pe-0"><i class="bi bi-geo-alt"></i></span>
                            <input type="text" class="form-control" id="pickup_location" name="pickup_location"
                                   list="cities" placeholder="Tunis, Sousse, Djerba…"
                                   value="{{ $searchDefaults['pickup_location'] }}">
                            <datalist id="cities">
                                @foreach (config('carrent.cities') as $city)
                                    <option value="{{ $city }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label" for="start_date">Date de départ</label>
                        <input type="date" class="form-control" id="start_date" name="start_date"
                               min="{{ now()->toDateString() }}" value="{{ $searchDefaults['start_date'] }}" required>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label" for="end_date">Date de retour</label>
                        <input type="date" class="form-control" id="end_date" name="end_date"
                               min="{{ $searchDefaults['start_date'] }}" value="{{ $searchDefaults['end_date'] }}" required>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <button type="submit" class="btn btn-primary w-100 py-3">
                            <i class="bi bi-search me-2"></i>Rechercher un véhicule
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <section class="section" id="flotte">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end section-head">
                <div>
                    <span class="section-eyebrow">Notre sélection</span>
                    <h2>Les voitures les plus populaires</h2>
                    <p>Les modèles les plus réservés par nos clients, disponibles immédiatement.</p>
                </div>
                <a href="{{ route('cars.index') }}" class="btn btn-outline-dark">
                    Voir tout le catalogue <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse ($popularCars as $car)
                    <div class="col-md-6 col-lg-4">
                        @include('partials.car-card', ['car' => $car])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state card-modern">
                            <i class="bi bi-car-front"></i>
                            <h3>Aucun véhicule disponible pour le moment</h3>
                            <p>Revenez dans quelques instants, notre flotte est mise à jour régulièrement.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section-sm" style="background: #fff">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-4">
                    <span class="section-eyebrow">Catégories</span>
                    <h2 class="mb-3">Un véhicule pour chaque besoin</h2>
                    <p class="text-muted mb-4">
                        Citadine pour la ville, SUV pour la famille, utilitaire pour vos chantiers
                        ou berline de luxe pour vos rendez-vous : trouvez le modèle qui vous correspond.
                    </p>
                    <a href="{{ route('cars.index') }}" class="btn btn-primary">Explorer les catégories</a>
                </div>
                <div class="col-lg-8">
                    <div class="row g-3">
                        @foreach ($categories as $category)
                            <div class="col-sm-6 col-lg-4">
                                <a href="{{ route('cars.index', ['category_id' => $category->id]) }}"
                                   class="d-block p-3 rounded-4 border h-100 text-decoration-none bg-white"
                                   style="border-color: var(--cr-line) !important; transition: all .2s">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <i class="bi bi-car-front fs-3 text-orange"></i>
                                        <span class="badge-soft badge-soft-secondary">{{ $category->cars_count }} dispo.</span>
                                    </div>
                                    <div class="fw-bold text-dark">{{ $category->name }}</div>
                                    <div class="small text-muted text-truncate">{{ $category->description }}</div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="avantages">
        <div class="container">
            <div class="section-head text-center mx-auto" style="max-width: 640px">
                <span class="section-eyebrow">Pourquoi CarRent</span>
                <h2>La location de voiture, sans mauvaise surprise</h2>
                <p class="mx-auto">Des engagements clairs, un accompagnement humain et des véhicules entretenus.</p>
            </div>

            <div class="row g-4">
                @foreach ([
                    ['bi-shield-check', 'Assurance incluse', 'Tous nos véhicules sont couverts par une assurance tous risques et une assistance 24h/24.'],
                    ['bi-wallet2', 'Prix transparents', 'Aucun frais caché : le tarif affiché inclut la TVA, le kilométrage et le nettoyage.'],
                    ['bi-lightning-charge', 'Réservation express', 'Trois minutes suffisent pour réserver en ligne et recevoir votre confirmation PDF.'],
                    ['bi-arrow-repeat', 'Annulation flexible', 'Annulez gratuitement jusqu\'à 48 heures avant la prise en charge, sans justification.'],
                    ['bi-headset', 'Support 7j/7', 'Une équipe joignable par téléphone et WhatsApp, de 8h à 20h, sept jours sur sept.'],
                    ['bi-geo-alt', config('carrent.company.agencies_count').' agences', 'Retrait et restitution dans l\'agence de votre choix, y compris dans les aéroports tunisiens.'],
                ] as [$icon, $title, $text])
                    <div class="col-md-6 col-lg-4">
                        <div class="card-modern h-100 p-4" data-reveal>
                            <div class="stat-card__icon" style="background: var(--cr-orange-tint); color: var(--cr-orange)">
                                <i class="bi {{ $icon }}"></i>
                            </div>
                            <h3 class="h6 mt-3 mb-2">{{ $title }}</h3>
                            <p class="text-muted mb-0 small">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-sm" id="etapes" style="background: #fff">
        <div class="container">
            <div class="section-head text-center mx-auto" style="max-width: 620px">
                <span class="section-eyebrow">Comment ça marche</span>
                <h2>Réservez en trois étapes</h2>
            </div>

            <div class="row g-4">
                @foreach ([
                    ['01', 'Choisissez votre voiture', 'Filtrez le catalogue par catégorie, budget, carburant ou nombre de places.'],
                    ['02', 'Réservez en ligne', 'Sélectionnez vos dates et votre lieu de prise en charge, le prix se calcule automatiquement.'],
                    ['03', 'Récupérez vos clés', 'Présentez votre permis et votre pièce d\'identité en agence et prenez la route.'],
                ] as [$number, $title, $text])
                    <div class="col-md-4">
                        <div class="position-relative h-100 p-4 rounded-4" style="background: var(--cr-bg)" data-reveal>
                            <div class="fw-800 mb-3" style="font-size: 2.4rem; color: rgba(239, 91, 12, .22); letter-spacing: -.04em">{{ $number }}</div>
                            <h3 class="h6">{{ $title }}</h3>
                            <p class="text-muted small mb-0">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($testimonials->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head text-center mx-auto" style="max-width: 620px">
                    <span class="section-eyebrow">Témoignages</span>
                    <h2>Ils ont choisi CarRent</h2>
                </div>

                <div class="row g-4">
                    @foreach ($testimonials as $review)
                        <div class="col-md-4">
                            <div class="card-modern h-100 p-4" data-reveal>
                                @include('partials.star-rating', ['rating' => $review->rating])
                                <p class="mt-3 mb-4 text-muted">« {{ $review->comment }} »</p>
                                <div class="d-flex align-items-center gap-3 mt-auto">
                                    <span class="avatar">{{ initials($review->user->name ?? 'Client') }}</span>
                                    <div class="small">
                                        <div class="fw-bold text-dark">{{ $review->user->name ?? 'Client CarRent' }}</div>
                                        <div class="text-muted">{{ $review->car->brand ?? '' }} {{ $review->car->model ?? '' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="container">
        <div class="rounded-4 p-4 p-lg-5 text-white position-relative overflow-hidden"
             style="background: linear-gradient(120deg, #0b1220, #1f3350)">
            <div class="row align-items-center position-relative" style="z-index: 2">
                <div class="col-lg-8">
                    <h2 class="text-white mb-2">Prêt à prendre le volant ?</h2>
                    <p class="mb-0 text-white-50">Créez votre compte gratuitement et réservez votre véhicule en quelques clics.</p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    @auth
                        <a href="{{ route('cars.index') }}" class="btn btn-primary btn-lg">Réserver maintenant</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Créer mon compte</a>
                    @endauth
                </div>
            </div>
            <div class="position-absolute" style="width: 360px; height: 360px; border-radius: 50%; background: radial-gradient(circle, rgba(239,91,12,.35), transparent 65%); right: -60px; top: -160px"></div>
        </div>
    </section>
@endsection
