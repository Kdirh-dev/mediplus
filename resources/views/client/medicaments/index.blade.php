@extends('layouts.app')

@section('title', 'Médicaments')

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">Médicaments</h1>
            <p class="text-muted mb-0">Recherchez et trouvez vos médicaments</p>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="search" class="form-label">Rechercher</label>
                    <input type="text" class="form-control" id="search" placeholder="Nom du médicament...">
                </div>
                <div class="col-md-4">
                    <label for="category" class="form-label">Catégorie</label>
                    <select class="form-select" id="category">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary w-100" id="resetFilters">
                        <i class="fas fa-redo me-1"></i>Réinitialiser
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des médicaments -->
    <div class="row g-4" id="medicaments-container">
        @foreach($medicaments as $medicament)
        <div class="col-xl-3 col-lg-4 col-md-6 medicament-card"
             data-name="{{ strtolower($medicament->nom) }}"
             data-category="{{ $medicament->category_id }}"
             data-prescription="{{ $medicament->est_prescription ? '1' : '0' }}">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="">
                            <i class="fas fa-pills"></i>
                        </div>
                    </div>

                    <h6 class="fw-bold text-center mb-2">{{ $medicament->nom }}</h6>

                    <div class="text-center mb-3">
                        <span class="badge medicament-icon-category">{{ $medicament->category->nom }}</span>
                        @if($medicament->est_prescription)
                            <div class="mt-2">
                                 <span class="badge bg-warning text-dark">Prescription</span>
                             </div>
                        @else
                            <div class="mt-2">
                                <span class="badge bg-success">Libre</span>
                            </div>
                        @endif
                    </div>

                    <div class="text-muted small text-center mb-3">
                        <div>{{ $medicament->forme_galenique }}</div>
                        @if($medicament->dosage)
                            <div>{{ $medicament->dosage }}</div>
                        @endif
                    </div>

                    <div class="text-center mb-3">
                        <small class="text-muted">
                            Disponible dans
                            <span class="fw-bold text-primary">
                                {{ $medicament->stocks->where('quantite', '>', 0)->count() }}
                            </span>
                            pharmacies
                        </small>
                    </div>

                    @if($medicament->description)
                    <p class="small text-muted mb-3">
                        {{ Str::limit($medicament->description, 100) }}
                    </p>
                    @endif
                </div>
                <div class="card-footer bg-white border-top py-3">
                    <div class="d-grid">
                        <a href="{{ route('client.medicaments.show', $medicament) }}" class="btn btn-primary btn-sm">
                            <div class="icon-circle-sm client-icon-recherche-me-1">
                                <i class="fas fa-eye"></i>
                            </div>
                            Voir disponibilité
                        </a>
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
        <h5 class="text-muted">Aucun médicament trouvé</h5>
        <p class="text-muted">Aucun médicament ne correspond à vos critères de recherche.</p>
        <button class="btn btn-primary" id="resetSearch">
            <i class="fas fa-redo me-1"></i>Réinitialiser la recherche
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    const categorySelect = document.getElementById('category');
    const resetFiltersBtn = document.getElementById('resetFilters');
    const resetSearchBtn = document.getElementById('resetSearch');
    const medicamentCards = document.querySelectorAll('.medicament-card');
    const noResults = document.getElementById('no-results');

    function filterMedicaments() {
        const searchValue = searchInput.value.toLowerCase();
        const categoryValue = categorySelect.value;

        let visibleCount = 0;

        medicamentCards.forEach(card => {
            const name = card.getAttribute('data-name');
            const category = card.getAttribute('data-category');

            const matchesSearch = name.includes(searchValue);
            const matchesCategory = !categoryValue || category === categoryValue;

            if (matchesSearch && matchesCategory) {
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
    searchInput.addEventListener('input', filterMedicaments);
    categorySelect.addEventListener('change', filterMedicaments);

    resetFiltersBtn.addEventListener('click', function() {
        searchInput.value = '';
        categorySelect.value = '';
        filterMedicaments();
    });

    resetSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        categorySelect.value = '';
        filterMedicaments();
    });
});
</script>
@endpush
