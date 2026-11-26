@extends('layouts.admin')

@section('title', 'Catégories')
@section('heading', 'Gestion des catégories')
@section('subheading', $categories->count().' catégorie(s)')

@section('content')
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header"><i class="bi bi-plus-square me-2"></i>Nouvelle catégorie</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.categories.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="name">Nom *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name') }}" placeholder="Ex : Cabriolet" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="description">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"
                                      placeholder="Courte description affichée sur le site">{{ old('description') }}</textarea>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">
                            <i class="bi bi-plus-lg me-1"></i>Créer la catégorie
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header"><i class="bi bi-tags me-2"></i>Catégories existantes</div>
                <div class="table-responsive">
                    <table class="table table-modern align-middle">
                        <thead>
                            <tr>
                                <th>Catégorie</th>
                                <th>Description</th>
                                <th>Véhicules</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td>
                                        <div class="cell-title">{{ $category->name }}</div>
                                        <div class="text-muted small">{{ $category->slug }}</div>
                                    </td>
                                    <td class="small text-muted" style="max-width: 280px">{{ $category->description ?: '—' }}</td>
                                    <td>
                                        <a href="{{ route('admin.cars.index', ['category_id' => $category->id]) }}"
                                           class="badge-soft badge-soft-secondary">{{ $category->cars_count }}</a>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-dark" type="button"
                                                    data-bs-toggle="modal" data-bs-target="#category-{{ $category->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-outline-danger" type="submit"
                                                        data-confirm="Supprimer la catégorie {{ $category->name }} ?">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </div>

                                        <div class="modal fade" id="category-{{ $category->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 rounded-4">
                                                    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Modifier « {{ $category->name }} »</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                                        </div>
                                                        <div class="modal-body text-start">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="name-{{ $category->id }}">Nom</label>
                                                                <input type="text" class="form-control" id="name-{{ $category->id }}"
                                                                       name="name" value="{{ $category->name }}" required>
                                                            </div>
                                                            <div>
                                                                <label class="form-label" for="description-{{ $category->id }}">Description</label>
                                                                <textarea class="form-control" id="description-{{ $category->id }}"
                                                                          name="description" rows="3">{{ $category->description }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">Annuler</button>
                                                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
