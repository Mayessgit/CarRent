@extends('layouts.guest')

@section('title', 'Mot de passe oublié — CarRent')

@section('content')
    <span class="section-eyebrow">Récupération</span>
    <h1>Mot de passe oublié</h1>
    <p class="text-muted mb-4">
        Indiquez votre adresse e-mail : nous vous enverrons un lien pour définir un nouveau mot de passe.
    </p>

    @if (session('status'))
        <div class="alert alert-success mb-3">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-4">
            <label class="form-label" for="email">Adresse e-mail</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                   name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-lg">
            <i class="bi bi-envelope-arrow-up me-2"></i>Envoyer le lien
        </button>
    </form>

    <p class="text-center mt-4 mb-0 small">
        <a href="{{ route('login') }}"><i class="bi bi-arrow-left me-1"></i>Retour à la connexion</a>
    </p>
@endsection
