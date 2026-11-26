<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration') · CarRent</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-carrent.svg') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/carrent.css') }}">
    @stack('styles')
</head>
<body>
    @include('partials.flash')

    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a href="{{ route('admin.dashboard') }}" class="admin-sidebar__brand">
                <img src="{{ asset('images/logo-carrent.svg') }}" alt="CarRent">
                <span>Car<b>Rent</b></span>
            </a>

            <div class="admin-nav-label">Pilotage</div>
            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Tableau de bord
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="{{ request()->routeIs('admin.bookings.*') ? 'is-active' : '' }}">
                    <i class="bi bi-calendar2-week"></i> Réservations
                    @php $pendingCount = \App\Models\Booking::where('status', 'pending')->count(); @endphp
                    @if ($pendingCount > 0)
                        <span class="badge text-bg-light rounded-pill">{{ $pendingCount }}</span>
                    @endif
                </a>
            </nav>

            <div class="admin-nav-label">Gestion</div>
            <nav class="admin-nav">
                <a href="{{ route('admin.cars.index') }}" class="{{ request()->routeIs('admin.cars.*') ? 'is-active' : '' }}">
                    <i class="bi bi-car-front"></i> Véhicules
                </a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">
                    <i class="bi bi-tags"></i> Catégories
                </a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                    <i class="bi bi-people"></i> Clients
                </a>
                <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'is-active' : '' }}">
                    <i class="bi bi-credit-card-2-front"></i> Paiements
                </a>
            </nav>

            <div class="admin-nav-label">Site</div>
            <nav class="admin-nav">
                <a href="{{ route('home') }}" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right"></i> Voir le site
                </a>
            </nav>

            <div class="mt-auto pt-4">
                <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background: rgba(255,255,255,.05)">
                    <span class="avatar avatar-sm">{{ auth()->user()->initials }}</span>
                    <div class="small" style="line-height:1.2">
                        <div class="text-white fw-semibold">{{ auth()->user()->name }}</div>
                        <span style="font-size:.72rem">Administrateur</span>
                    </div>
                </div>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <button class="admin-toggle" type="button" data-sidebar-toggle aria-label="Ouvrir le menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="flex-grow-1">
                    <h1>@yield('heading', 'Tableau de bord')</h1>
                    @hasSection('subheading')
                        <div class="text-muted small">@yield('subheading')</div>
                    @endif
                </div>

                <a href="{{ route('cars.index') }}" class="btn btn-outline-dark btn-sm d-none d-md-inline-flex">
                    <i class="bi bi-globe2 me-1"></i> Site public
                </a>

                <div class="dropdown">
                    <button class="btn btn-light btn-sm d-flex align-items-center gap-2 rounded-3" data-bs-toggle="dropdown">
                        <span class="avatar avatar-sm">{{ auth()->user()->initials }}</span>
                        <i class="bi bi-chevron-down small"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="bi bi-person me-2"></i>Mon profil</a></li>
                        <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-house me-2"></i>Accueil du site</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </header>

            <div class="admin-content">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/carrent.js') }}"></script>
    @stack('scripts')
</body>
</html>
