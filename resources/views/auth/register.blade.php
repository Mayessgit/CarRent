@extends('layouts.guest')

@section('title', 'Créer un compte — CarRent')

@section('content')
    <span class="section-eyebrow">Nouveau chez CarRent</span>
    <h1>Créer un compte</h1>
    <p class="text-muted mb-4">Réservez votre véhicule en quelques clics et suivez vos locations.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="name">Nom complet</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                   name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="email">Adresse e-mail</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                   name="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="phone">Téléphone</label>
            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                   name="phone" value="{{ old('phone') }}" placeholder="+216 22 000 000">
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label" for="governorate">Gouvernorat</label>
                <select class="form-select @error('governorate') is-invalid @enderror" id="governorate" name="governorate">
                    <option value="">—</option>
                    @foreach (config('carrent.governorates') as $governorate)
                        <option value="{{ $governorate }}" @selected(old('governorate') === $governorate)>{{ $governorate }}</option>
                    @endforeach
                </select>
                @error('governorate')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="city">Ville</label>
                <input type="text" class="form-control @error('city') is-invalid @enderror" id="city"
                       name="city" value="{{ old('city') }}" list="cities-register" placeholder="Tunis">
                <datalist id="cities-register">
                    @foreach (config('carrent.cities') as $city)
                        <option value="{{ $city }}">
                    @endforeach
                </datalist>
                @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-5">
                <label class="form-label" for="postal_code">Code postal</label>
                <input type="text" class="form-control @error('postal_code') is-invalid @enderror" id="postal_code"
                       name="postal_code" value="{{ old('postal_code') }}" inputmode="numeric" placeholder="1001">
                @error('postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Mot de passe</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                   name="password" required autocomplete="new-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">8 caractères minimum.</div>
        </div>

        <div class="mb-4">
            <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" class="form-control" id="password_confirmation"
                   name="password_confirmation" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-lg">
            <i class="bi bi-person-plus me-2"></i>Créer mon compte
        </button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        Déjà inscrit ?
        <a href="{{ route('login') }}" class="fw-semibold">Se connecter</a>
    </p>
@endsection
