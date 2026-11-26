@if ($cars->isEmpty())
    <div class="card-modern">
        <div class="empty-state">
            <i class="bi bi-search"></i>
            <h3>Aucun véhicule ne correspond à votre recherche</h3>
            <p class="mb-3">Essayez d'élargir vos critères ou de réinitialiser les filtres.</p>
            <a href="{{ route('cars.index') }}" class="btn btn-primary">Voir tous les véhicules</a>
        </div>
    </div>
@else
    <div class="row g-4">
        @foreach ($cars as $car)
            <div class="col-md-6 col-xl-4">
                @include('partials.car-card', ['car' => $car])
            </div>
        @endforeach
    </div>
@endif
