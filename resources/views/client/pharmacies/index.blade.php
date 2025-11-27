@extends('layouts.app')

@section('title', 'Pharmacies')

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">Pharmacies</h1>
            <p class="text-muted mb-0">Trouvez la pharmacie la plus proche de chez vous</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filtersCollapse">
                <i class="fas fa-filter me-1"></i>Filtres
            </button>
        </div>
    </div>

    <!-- Alertes -->
    @include('components.alert')

    <!-- Filtres -->
    <div class="collapse mb-4" id="filtersCollapse">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="ville" class="form-label">Ville</label>
                        <select class="form-select" id="ville">
                            <option value="">Toutes les villes</option>
                            @foreach($pharmacies->pluck('ville')->unique() as $ville)
                                <option value="{{ $ville }}">{{ $ville }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="quartier" class="form-label">Quartier</label>
                        <select class="form-select" id="quartier">
                            <option value="">Tous les quartiers</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="garde" class="form-label">Pharmacie de garde</label>
                        <select class="form-select" id="garde">
                            <option value="">Toutes</option>
                            <option value="1">De garde uniquement</option>
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <button type="button" class="btn btn-secondary btn-sm" id="resetFilters">
                            <i class="fas fa-redo me-1"></i>Réinitialiser
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cartes des pharmacies -->
    <div class="row g-4" id="pharmacies-container">
        @foreach($pharmacies as $pharmacie)
        <div class="col-xl-3 col-md-4 pharmacy-card"
             data-ville="{{ $pharmacie->ville }}"
             data-quartier="{{ $pharmacie->quartier }}"
             data-garde="{{ $pharmacie->gardes->where('est_active', true)->where('date_debut', '<=', now())->where('date_fin', '>=', now())->count() > 0 ? '1' : '0' }}">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <h5 class="card-title mb-0 fw-bold">{{ $pharmacie->nom }}</h5>
                        @if($pharmacie->gardes->where('est_active', true)->where('date_debut', '<=', now())->where('date_fin', '>=', now())->count() > 0)
                            <div class="icon-circle-sm pharmacien-icon-garde">
                                <i class="fas fa-moon"></i>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <!-- Informations de base -->
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <div class="icon-circle-sm client-icon-pharmacies-me-2">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <p class="text-muted mb-0">
                                {{ $pharmacie->adresse }}, {{ $pharmacie->quartier }}, {{ $pharmacie->ville }}
                            </p>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <div class="icon-circle-sm client-icon-me-2">
                                <i class="fas fa-phone"></i>
                            </div>
                            <p class="text-muted mb-0">
                                {{ $pharmacie->telephone }}
                            </p>
                        </div>
                        <div class="d-flex align-items-center mb-0">
                            <div class="icon-circle-sm status-icon-pending-me-2">
                                <i class="fas fa-clock"></i>
                            </div>
                            <p class="text-muted mb-0">
                                {{ $pharmacie->heure_ouverture->format('H:i') }} - {{ $pharmacie->heure_fermeture->format('H:i') }}
                            </p>
                        </div>
                    </div>

                    <!-- Statistiques rapides -->
                    <div class="row text-center mb-3">
                        <div class="col-4">
                            <div class="border-end">
                                <h6 class="fw-bold text-primary mb-1">{{ $pharmacie->stocks->where('quantite', '>', 0)->count() }}</h6>
                                <small class="text-muted">Médicaments</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border-end">
                                <h6 class="fw-bold text-success mb-1">{{ $pharmacie->stocks->where('quantite', '>', 10)->count() }}</h6>
                                <small class="text-muted">En stock</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <h6 class="fw-bold text-warning mb-1">{{ $pharmacie->stocks->where('quantite', '<=', 10)->where('quantite', '>', 0)->count() }}</h6>
                            <small class="text-muted">Stock faible</small>
                        </div>
                    </div>

                    <!-- Médicaments populaires -->
                    @if($pharmacie->stocks->where('quantite', '>', 0)->take(3)->count() > 0)
                    <div class="mb-3">
                        <small class="text-muted fw-semibold">Médicaments disponibles:</small>
                        <div class="mt-1">
                            @foreach($pharmacie->stocks->where('quantite', '>', 0)->take(3) as $stock)
                            <span class="badge bg-light text-dark border me-1 mb-1">
                                <div class="icon-circle-xs medicament-icon me-1">
                                    <i class="fas fa-pills"></i>
                                </div>
                                {{ $stock->medicament->nom }}
                            </span>
                            @endforeach
                            @if($pharmacie->stocks->where('quantite', '>', 0)->count() > 3)
                                <small class="text-muted">+{{ $pharmacie->stocks->where('quantite', '>', 0)->count() - 3 }} autres</small>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
                <div class="card-footer bg-white border-top py-3">
                    <div class="d-flex gap-2">
                        <a href="{{ route('client.pharmacies.show', $pharmacie) }}" class="btn btn-primary btn-sm flex-fill">
                            <div class="icon-circle-sm client-icon-recherche-me-1">
                                <i class="fas fa-eye"></i>
                            </div>
                            Voir détails
                        </a>
                        <button class="btn btn-outline-secondary btn-sm"
                                data-bs-toggle="tooltip"
                                title="Localiser sur la carte">
                            <div class="">
                                <i class="fas fa-map"></i>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Aucun résultat -->
    <div class="text-center py-5 d-none" id="no-results">
        <div class="icon-circle-lg client-icon-recherche mb-3">
            <i class="fas fa-search"></i>
        </div>
        <h5 class="text-muted">Aucune pharmacie trouvée</h5>
        <p class="text-muted">Aucune pharmacie ne correspond à vos critères de recherche.</p>
        <button class="btn btn-primary" id="resetSearch">
            <i class="fas fa-redo me-1"></i>Réinitialiser la recherche
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const villeSelect = document.getElementById('ville');
    const quartierSelect = document.getElementById('quartier');
    const gardeSelect = document.getElementById('garde');
    const resetFiltersBtn = document.getElementById('resetFilters');
    const resetSearchBtn = document.getElementById('resetSearch');
    const pharmacyCards = document.querySelectorAll('.pharmacy-card');
    const noResults = document.getElementById('no-results');

    // Population des quartiers basé sur la ville sélectionnée
    function updateQuartiers() {
        const selectedVille = villeSelect.value;
        const quartiers = new Set();

        pharmacyCards.forEach(card => {
            const ville = card.getAttribute('data-ville');
            const quartier = card.getAttribute('data-quartier');
            if (!selectedVille || ville === selectedVille) {
                quartiers.add(quartier);
            }
        });

        quartierSelect.innerHTML = '<option value="">Tous les quartiers</option>';
        quartiers.forEach(quartier => {
            if (quartier) {
                const option = document.createElement('option');
                option.value = quartier;
                option.textContent = quartier;
                quartierSelect.appendChild(option);
            }
        });
    }

    // Filtrage des pharmacies
    function filterPharmacies() {
        const selectedVille = villeSelect.value;
        const selectedQuartier = quartierSelect.value;
        const selectedGarde = gardeSelect.value;

        let visibleCount = 0;

        pharmacyCards.forEach(card => {
            const ville = card.getAttribute('data-ville');
            const quartier = card.getAttribute('data-quartier');
            const garde = card.getAttribute('data-garde');

            const matchesVille = !selectedVille || ville === selectedVille;
            const matchesQuartier = !selectedQuartier || quartier === selectedQuartier;
            const matchesGarde = !selectedGarde || garde === selectedGarde;

            if (matchesVille && matchesQuartier && matchesGarde) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Afficher/masquer le message "aucun résultat"
        if (visibleCount === 0) {
            noResults.classList.remove('d-none');
        } else {
            noResults.classList.add('d-none');
        }
    }

    // Événements
    villeSelect.addEventListener('change', function() {
        updateQuartiers();
        filterPharmacies();
    });

    quartierSelect.addEventListener('change', filterPharmacies);
    gardeSelect.addEventListener('change', filterPharmacies);

    resetFiltersBtn.addEventListener('click', function() {
        villeSelect.value = '';
        quartierSelect.value = '';
        gardeSelect.value = '';
        updateQuartiers();
        filterPharmacies();
    });

    resetSearchBtn.addEventListener('click', function() {
        villeSelect.value = '';
        quartierSelect.value = '';
        gardeSelect.value = '';
        updateQuartiers();
        filterPharmacies();
    });

    // Initialisation
    updateQuartiers();

    // Initialiser les tooltips Bootstrap
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(tooltip => new bootstrap.Tooltip(tooltip));
});
</script>
@endpush

<style>
.icon-circle-xs {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.6rem;
    color: white;
}
</style>
