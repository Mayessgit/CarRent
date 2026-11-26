@extends('layouts.admin')

@section('title', 'Modifier '.$user->name)
@section('heading', 'Modifier le client')
@section('subheading', $user->email)

@section('content')
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card-modern">
                <div class="card-header"><i class="bi bi-person-gear me-2"></i>Informations du client</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="name">Nom complet</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email">E-mail</label>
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
                                <label class="form-label" for="status">Statut du compte</label>
                                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                    @foreach ($statuses as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', $user->status->value) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="address">Adresse</label>
                                <input type="text" class="form-control @error('address') is-invalid @enderror"
                                       id="address" name="address" value="{{ old('address', $user->address) }}">
                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check2 me-1"></i>Enregistrer
                            </button>
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-dark">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-modern">
                <div class="card-header"><i class="bi bi-info-circle me-2"></i>Informations</div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        La modification de l'e-mail n'affecte pas le mot de passe du client.
                        Pour réinitialiser ses accès, demandez-lui d'utiliser « Mot de passe oublié ».
                    </p>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-2"><i class="bi bi-hash me-2 text-muted"></i>Identifiant : #{{ $user->id }}</li>
                        <li class="mb-2"><i class="bi bi-calendar3 me-2 text-muted"></i>Inscription : {{ french_date($user->created_at) }}</li>
                        <li><i class="bi bi-shield-check me-2 text-muted"></i>Rôle : {{ $user->role->label() }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
