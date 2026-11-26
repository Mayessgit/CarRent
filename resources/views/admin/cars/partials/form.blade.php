<form method="POST" action="{{ $car->exists ? route('admin.cars.update', $car) : route('admin.cars.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if ($car->exists)
        @method('PUT')
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-modern mb-4">
                <div class="card-header"><i class="bi bi-car-front me-2"></i>Informations du véhicule</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="brand">Marque *</label>
                            <input type="text" class="form-control @error('brand') is-invalid @enderror"
                                   id="brand" name="brand" value="{{ old('brand', $car->brand) }}" required>
                            @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="model">Modèle *</label>
                            <input type="text" class="form-control @error('model') is-invalid @enderror"
                                   id="model" name="model" value="{{ old('model', $car->model) }}" required>
                            @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="year">Année *</label>
                            <input type="number" class="form-control @error('year') is-invalid @enderror"
                                   id="year" name="year" min="1990" max="{{ now()->year + 1 }}"
                                   value="{{ old('year', $car->year) }}" required>
                            @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="category_id">Catégorie *</label>
                            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                <option value="">Sélectionner…</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id', $car->category_id) === (string) $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="registration_number">Immatriculation *</label>
                            <input type="text" class="form-control @error('registration_number') is-invalid @enderror"
                                   id="registration_number" name="registration_number"
                                   value="{{ old('registration_number', $car->registration_number) }}" required>
                            @error('registration_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="price_per_day">Prix par jour (TND) *</label>
                            <input type="number" step="0.01" min="1" class="form-control @error('price_per_day') is-invalid @enderror"
                                   id="price_per_day" name="price_per_day"
                                   value="{{ old('price_per_day', $car->price_per_day) }}" required>
                            @error('price_per_day')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="transmission">Transmission *</label>
                            <select class="form-select @error('transmission') is-invalid @enderror" id="transmission" name="transmission" required>
                                @foreach ($transmissions as $value => $label)
                                    <option value="{{ $value }}" @selected(old('transmission', $car->getRawOriginal('transmission')) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('transmission')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="fuel_type">Carburant *</label>
                            <select class="form-select @error('fuel_type') is-invalid @enderror" id="fuel_type" name="fuel_type" required>
                                @foreach ($fuelTypes as $value => $label)
                                    <option value="{{ $value }}" @selected(old('fuel_type', $car->getRawOriginal('fuel_type')) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('fuel_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label" for="seats">Places *</label>
                            <input type="number" min="1" max="9" class="form-control @error('seats') is-invalid @enderror"
                                   id="seats" name="seats" value="{{ old('seats', $car->seats) }}" required>
                            @error('seats')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="doors">Portes *</label>
                            <input type="number" min="1" max="6" class="form-control @error('doors') is-invalid @enderror"
                                   id="doors" name="doors" value="{{ old('doors', $car->doors) }}" required>
                            @error('doors')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="status">Disponibilité *</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                @foreach ($statuses as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status', $car->getRawOriginal('status')) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="description">Description *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                                      name="description" rows="5" required>{{ old('description', $car->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-modern mb-4">
                <div class="card-header"><i class="bi bi-image me-2"></i>Photo principale</div>
                <div class="card-body">
                    <img src="{{ $car->main_image ? $car->main_image_url : asset('images/placeholder-car.svg') }}"
                         alt="Photo principale" class="img-fluid rounded-3 mb-3" style="aspect-ratio: 16/10; object-fit: cover; width: 100%">
                    <input type="file" class="form-control @error('main_image') is-invalid @enderror"
                           id="main_image" name="main_image" accept="image/*">
                    @error('main_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">JPG, PNG ou WebP — 4 Mo maximum.</div>
                </div>
            </div>

            <div class="card-modern mb-4">
                <div class="card-header"><i class="bi bi-images me-2"></i>Galerie</div>
                <div class="card-body">
                    <input type="file" class="form-control @error('images') is-invalid @enderror"
                           id="images" name="images[]" accept="image/*" multiple>
                    @error('images')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text mb-3">Jusqu'à 6 images supplémentaires.</div>

                    @if ($car->exists && $car->images->isNotEmpty())
                        <div class="row g-2">
                            @foreach ($car->images as $image)
                                <div class="col-4">
                                    <div class="position-relative">
                                        <img src="{{ $image->url }}" alt="" class="img-fluid rounded-2"
                                             style="aspect-ratio: 1; object-fit: cover; width: 100%">
                                        <button class="btn btn-danger btn-sm p-0 px-1 position-absolute top-0 end-0 m-1"
                                                type="submit" form="delete-car-image-{{ $image->id }}"
                                                data-confirm="Supprimer cette image ?" title="Supprimer">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-check2-circle me-1"></i>{{ $car->exists ? 'Enregistrer les modifications' : 'Créer le véhicule' }}
                </button>
                <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-dark">Annuler</a>
            </div>
        </div>
    </div>
</form>

@if ($car->exists)
    @foreach ($car->images as $image)
        <form id="delete-car-image-{{ $image->id }}" method="POST"
              action="{{ route('admin.cars.images.destroy', [$car, $image]) }}">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
@endif
