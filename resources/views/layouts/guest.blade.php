<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CarRent')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-carrent.svg') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/carrent.css') }}">
</head>
<body>
    @include('partials.flash')

    <div class="auth-split">
        <aside class="auth-visual">
            <a href="{{ route('home') }}" class="navbar-brand-cr">
                <img src="{{ asset('images/logo-carrent.svg') }}" alt="Logo CarRent">
                <span>Car<b>Rent</b></span>
            </a>

            <div>
                <h2>Votre liberté commence au volant.</h2>
                <ul>
                    <li><i class="bi bi-check-circle-fill"></i> Plus de 60 véhicules récents</li>
                    <li><i class="bi bi-check-circle-fill"></i> Réservation en ligne en 3 minutes</li>
                    <li><i class="bi bi-check-circle-fill"></i> Annulation gratuite jusqu'à 48h</li>
                    <li><i class="bi bi-check-circle-fill"></i> Assurance et assistance incluses</li>
                </ul>
            </div>

            <div class="small text-white-50">
                <i class="bi bi-shield-check me-1"></i>
                Paiement sécurisé · Données protégées
            </div>
        </aside>

        <main class="auth-panel">
            <div class="auth-panel__inner">
                @yield('content')
            </div>
        </main>
    </div>

    <script src="{{ asset('vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/carrent.js') }}"></script>
</body>
</html>
