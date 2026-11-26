@extends('layouts.app')

@section('title', 'Mon profil — CarRent')

@section('content')
    <section class="page-header">
        <div class="container position-relative" style="z-index: 2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="breadcrumb-item active">Mon profil</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center gap-3">
                <span class="avatar avatar-lg">{{ $user->initials }}</span>
                <div>
                    <h1 class="mb-0">{{ $user->name }}</h1>
                    <p class="mb-0">Membre depuis {{ french_date($user->created_at, 'MMMM YYYY') }}</p>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="stat-tile"><i class="bi bi-calendar2-check"></i><div><strong>{{ $stats['total'] }}</strong><small>Réservations</small></div></div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-tile"><i class="bi bi-flag"></i><div><strong>{{ $stats['completed'] }}</strong><small>Terminées</small></div></div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-tile"><i class="bi bi-x-circle"></i><div><strong>{{ $stats['cancelled'] }}</strong><small>Annulées</small></div></div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-tile"><i class="bi bi-wallet2"></i><div><strong>{{ money($stats['spent']) }}</strong><small>Total dépensé</small></div></div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card-modern mb-4">
                    <div class="card-header"><i class="bi bi-person-gear me-2"></i>Informations personnelles</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PATCH')

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name">Nom complet</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="email">Adresse e-mail</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="phone">Téléphone</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                           id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="address">Adresse postale</label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror"
                                           id="address" name="address" value="{{ old('address', $user->address) }}">
                                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="governorate">Gouvernorat</label>
                                    <select class="form-select @error('governorate') is-invalid @enderror"
                                            id="governorate" name="governorate">
                                        <option value="">—</option>
                                        @foreach (config('carrent.governorates') as $governorate)
                                            <option value="{{ $governorate }}" @selected(old('governorate', $user->governorate) === $governorate)>{{ $governorate }}</option>
                                        @endforeach
                                    </select>
                                    @error('governorate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="city">Ville</label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror"
                                           id="city" name="city" value="{{ old('city', $user->city) }}"
                                           list="profile-cities">
                                    <datalist id="profile-cities">
                                        @foreach (config('carrent.cities') as $city)
                                            <option value="{{ $city }}">
                                        @endforeach
                                    </datalist>
                                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="postal_code">Code postal</label>
                                    <input type="text" class="form-control @error('postal_code') is-invalid @enderror"
                                           id="postal_code" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}"
                                           inputmode="numeric">
                                    @error('postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary mt-4">
                                <i class="bi bi-check2 me-1"></i>Enregistrer les modifications
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card-modern">
                    <div class="card-header"><i class="bi bi-shield-lock me-2"></i>Modifier mon mot de passe</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label" for="current_password">Mot de passe actuel</label>
                                    <input type="password" class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif"
                                           id="current_password" name="current_password" autocomplete="current-password" required>
                                    @if ($errors->updatePassword->has('current_password'))
                                        <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="password">Nouveau mot de passe</label>
                                    <input type="password" class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif"
                                           id="password" name="password" autocomplete="new-password" required>
                                    @if ($errors->updatePassword->has('password'))
                                        <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="password_confirmation">Confirmation</label>
                                    <input type="password" class="form-control" id="password_confirmation"
                                           name="password_confirmation" autocomplete="new-password" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-dark mt-4">
                                <i class="bi bi-key me-1"></i>Mettre à jour le mot de passe
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card-modern mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-clock-history me-2"></i>Dernières locations</span>
                        <a href="{{ route('bookings.index') }}" class="small">Tout voir</a>
                    </div>
                    <div class="card-body p-0">
                        @forelse ($bookings as $booking)
                            <a href="{{ route('bookings.show', $booking) }}"
                               class="d-flex gap-3 align-items-center p-3 text-decoration-none border-bottom">
                                <img src="{{ $booking->car->main_image_url }}" alt=""
                                     class="rounded-2" style="width: 64px; height: 48px; object-fit: cover">
                                <div class="flex-grow-1">
                                    <div class="fw-semibold text-dark small">{{ $booking->car->brand }} {{ $booking->car->model }}</div>
                                    <div class="text-muted" style="font-size: .78rem">
                                        {{ french_date($booking->start_date) }} → {{ french_date($booking->end_date) }}
                                    </div>
                                </div>
                                <span class="badge-soft badge-soft-{{ $booking->status->color() }}">
                                    {{ $booking->status->label() }}
                                </span>
                            </a>
                        @empty
                            <div class="empty-state py-4">
                                <i class="bi bi-calendar2-x"></i>
                                <p class="mb-2">Aucune location pour le moment.</p>
                                <a href="{{ route('cars.index') }}" class="btn btn-sm btn-primary">Réserver</a>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="card-modern">
                    <div class="card-header"><i class="bi bi-person-x me-2"></i>Supprimer mon compte</div>
                    <div class="card-body">
                        <p class="text-muted small">
                            La suppression est définitive : votre historique de réservations sera effacé.
                        </p>
                        <form method="POST" action="{{ route('profile.destroy') }}">
                            @csrf
                            @method('DELETE')
                            <label class="form-label" for="delete_password">Confirmez avec votre mot de passe</label>
                            <input type="password" class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif"
                                   id="delete_password" name="password" required>
                            @if ($errors->userDeletion->has('password'))
                                <div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>
                            @endif
                            <button type="submit" class="btn btn-outline-danger w-100 mt-3"
                                    data-confirm="Cette action est irréversible. Supprimer définitivement votre compte ?">
                                <i class="bi bi-trash3 me-1"></i>Supprimer mon compte
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
