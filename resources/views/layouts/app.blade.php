<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ config('carrent.locales.'.app()->getLocale().'.dir', 'ltr') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'CarRent — location de voitures au meilleur prix. Réservez en ligne, retirez votre véhicule en agence et roulez en toute liberté.')">
    <title>@yield('title', 'CarRent — Votre liberté commence au volant')</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-carrent.svg') }}">
    <link rel="preload" as="image" href="{{ asset('images/cars/car-09.jpg') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/carrent.css') }}">
    @stack('styles')
</head>
<body>
    @include('partials.flash')

    <div class="topbar d-none d-lg-block">
        <div class="container d-flex justify-content-between align-items-center py-2">
            <div class="d-flex gap-4">
                <span><i class="bi bi-telephone me-1"></i> {{ config('carrent.company.phone') }}</span>
                <span><i class="bi bi-envelope me-1"></i> {{ config('carrent.company.email') }}</span>
                <span><i class="bi bi-clock me-1"></i> {{ config('carrent.company.hours') }}</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-geo-alt me-1"></i> {{ config('carrent.company.agencies_count') }} agences en Tunisie</span>
                <span class="opacity-50">|</span>
                <a href="{{ route('cars.index') }}">Nos véhicules</a>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-cr sticky-top">
        <div class="container">
            <a class="navbar-brand-cr" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-carrent.svg') }}" alt="Logo CarRent">
                <span>Car<b>Rent</b></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto mb-3 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('cars.*') ? 'active' : '' }}" href="{{ route('cars.index') }}">Nos voitures</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#avantages">Pourquoi CarRent</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#etapes">Comment ça marche</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#contact">Contact</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm rounded-3">
                                <i class="bi bi-speedometer2 me-1"></i> Administration
                            </a>
                        @endif

                        <div class="dropdown">
                            <button class="btn btn-dark btn-sm d-flex align-items-center gap-2 rounded-3 px-2 py-1"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="avatar avatar-sm">{{ auth()->user()->initials }}</span>
                                <span class="d-none d-md-inline">{{ auth()->user()->first_name }}</span>
                                <i class="bi bi-chevron-down small"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="bi bi-person me-2"></i>Mon profil</a></li>
                                <li><a class="dropdown-item" href="{{ route('bookings.index') }}"><i class="bi bi-calendar2-check me-2"></i>Mes réservations</a></li>
                                @if (auth()->user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Tableau de bord</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-link text-white text-decoration-none fw-semibold">
                            <i class="bi bi-person me-1"></i>Connexion
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-3">
                            <i class="bi bi-person-plus me-1"></i>Créer un compte
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer-cr" id="contact">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="brand mb-3">Car<b>Rent</b></div>
                    <p class="mb-4" style="max-width: 22rem">
                        CarRent simplifie la location de voitures : une flotte récente, des prix transparents
                        et une réservation en ligne en moins de trois minutes.
                    </p>
                    <div class="d-flex">
                        <a href="#" class="social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-link" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="social-link" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <h6>Navigation</h6>
                    <div class="d-flex flex-column">
                        <a href="{{ route('home') }}">Accueil</a>
                        <a href="{{ route('cars.index') }}">Catalogue</a>
                        <a href="{{ route('home') }}#avantages">Avantages</a>
                        <a href="{{ route('home') }}#etapes">Réservation</a>
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <h6>Mon compte</h6>
                    <div class="d-flex flex-column">
                        @auth
                            <a href="{{ route('profile.index') }}">Mon profil</a>
                            <a href="{{ route('bookings.index') }}">Mes réservations</a>
                        @else
                            <a href="{{ route('login') }}">Connexion</a>
                            <a href="{{ route('register') }}">Inscription</a>
                        @endauth
                        <a href="{{ route('cars.index') }}">Disponibilités</a>
                        <a href="#">Conditions générales</a>
                    </div>
                </div>

                <div class="col-lg-4">
                    <h6>Contact</h6>
                    <div class="d-flex flex-column gap-2">
                        <span><i class="bi bi-geo-alt me-2 text-orange"></i>{{ config('carrent.company.address') }}, Tunisie</span>
                        <span><i class="bi bi-telephone me-2 text-orange"></i>{{ config('carrent.company.phone') }}</span>
                        <span><i class="bi bi-envelope me-2 text-orange"></i>{{ config('carrent.company.email') }}</span>
                        <span><i class="bi bi-clock me-2 text-orange"></i>{{ config('carrent.company.hours') }}</span>
                    </div>
                </div>
            </div>

            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
                <span>© {{ now()->year }} CarRent. Tous droits réservés.</span>
                <span>Paiement sécurisé · Annulation gratuite jusqu'à 48h</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/carrent.js') }}"></script>
    @stack('scripts')
</body>
</html>
