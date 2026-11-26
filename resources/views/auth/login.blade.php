@extends('layouts.guest')

@section('title', 'Connexion — CarRent')

@section('content')
    <span class="section-eyebrow">Espace client</span>
    <h1>Bon retour !</h1>
    <p class="text-muted mb-4">Connectez-vous pour gérer vos réservations et votre profil.</p>

    @if (session('status'))
        <div class="alert alert-success mb-3">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="email">Adresse e-mail</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                   name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label class="form-label" for="password">Mot de passe</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small mb-1">Mot de passe oublié ?</a>
                @endif
            </div>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                   name="password" required autocomplete="current-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="remember_me" name="remember">
            <label class="form-check-label small" for="remember_me">Se souvenir de moi</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-lg">
            <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
        </button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        Pas encore de compte ?
        <a href="{{ route('register') }}" class="fw-semibold">Créer un compte gratuitement</a>
    </p>

    <div class="alert alert-info mt-4 mb-0 small">
        <i class="bi bi-info-circle me-1"></i>
        <strong>Comptes de démonstration :</strong><br>
        Administrateur : admin@carrent.test / password<br>
        Client : sophie@carrent.test / password
    </div>
@endsection
