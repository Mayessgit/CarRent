@extends('layouts.guest')

@section('title', 'Confirmation — CarRent')

@section('content')
    <span class="section-eyebrow">Zone sécurisée</span>
    <h1>Confirmez votre mot de passe</h1>
    <p class="text-muted mb-4">
        Cette section est protégée. Merci de confirmer votre mot de passe pour continuer.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-4">
            <label class="form-label" for="password">Mot de passe</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                   name="password" required autocomplete="current-password" autofocus>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-lg">Confirmer</button>
    </form>
@endsection
