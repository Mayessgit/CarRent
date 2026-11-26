@extends('layouts.guest')

@section('title', 'Vérification e-mail — CarRent')

@section('content')
    <span class="section-eyebrow">Une dernière étape</span>
    <h1>Vérifiez votre e-mail</h1>
    <p class="text-muted mb-4">
        Un lien de vérification vient d'être envoyé à votre adresse. Cliquez dessus pour activer
        toutes les fonctionnalités de votre compte.
    </p>

    @if (session('status') === 'verification-link-sent')
        <div class="alert alert-success mb-3">
            Un nouveau lien de vérification a été envoyé.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mb-2">
        @csrf
        <button type="submit" class="btn btn-primary w-100">Renvoyer l'e-mail de vérification</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-dark w-100">Se déconnecter</button>
    </form>
@endsection
