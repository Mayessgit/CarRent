@extends('layouts.guest')

@section('title', 'Nouveau mot de passe — CarRent')

@section('content')
    <span class="section-eyebrow">Sécurité</span>
    <h1>Nouveau mot de passe</h1>
    <p class="text-muted mb-4">Choisissez un mot de passe robuste pour sécuriser votre compte.</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label class="form-label" for="email">Adresse e-mail</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                   name="email" value="{{ old('email', $request->email) }}" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Nouveau mot de passe</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                   name="password" required autocomplete="new-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="form-label" for="password_confirmation">Confirmation</label>
            <input type="password" class="form-control" id="password_confirmation"
                   name="password_confirmation" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-lg">
            <i class="bi bi-shield-check me-2"></i>Réinitialiser le mot de passe
        </button>
    </form>
@endsection
