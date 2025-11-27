@extends('layouts.app')

@section('title', 'Gestion des Pharmacies')

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">Gestion des Pharmacies</h1>
            <p class="text-muted mb-0">Administration de toutes les pharmacies du système</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.pharmacies.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouvelle Pharmacie
            </a>
        </div>
    </div>

    <!-- Alertes -->
    @include('components.alert')

    <!-- Statistiques -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded p-3">
                                <i class="fas fa-clinic-medical text-primary fa-lg"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $pharmacies->count() }}</h4>
                            <p class="text-muted mb-0 small">Total Pharmacies</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded p-3">
                                <i class="fas fa-check-circle text-success fa-lg"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $pharmacies->where('est_actif', true)->count() }}</h4>
                            <p class="text-muted mb-0 small">Pharmacies Actives</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded p-3">
                                <i class="fas fa-moon text-warning fa-lg"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $pharmaciesDeGarde->count() }}</h4>
                            <p class="text-muted mb-0 small">En Garde Actuelle</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded p-3">
                                <i class="fas fa-user-md text-info fa-lg"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $totalPharmaciens }}</h4>
                            <p class="text-muted mb-0 small">Pharmaciens Associés</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="ville" class="form-label">Filtrer par ville</label>
                    <select class="form-select" id="ville">
                        <option value="">Toutes les villes</option>
                        @foreach($villes as $ville)
                            <option value="{{ $ville }}">{{ $ville }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="statut" class="form-label">Filtrer par statut</label>
                    <select class="form-select" id="statut">
                        <option value="">Tous les statuts</option>
                        <option value="actif">Actives</option>
                        <option value="inactif">Inactives</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="search" class="form-label">Rechercher</label>
                    <input type="text" class="form-control" id="search" placeholder="Nom ou quartier...">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="resetFilters">
                        <i class="fas fa-redo me-1"></i>Réinitialiser les filtres
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des pharmacies -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0 fw-bold">
                <i class="fas fa-list me-2 text-primary"></i>Liste des Pharmacies
            </h5>
        </div>
        <div class="card-body p-0">
            @if($pharmacies->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0">Pharmacie</th>
                                <th class="border-0">Localisation</th>
                                <th class="border-0">Contact</th>
                                <th class="border-0">Horaires</th>
                                <th class="border-0 text-center">Statut</th>
                                <th class="border-0 text-center">Pharmaciens</th>
                                <th class="border-0 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pharmacies as $pharmacie)
                            <tr class="pharmacy-row"
                                data-ville="{{ $pharmacie->ville }}"
                                data-statut="{{ $pharmacie->est_actif ? 'actif' : 'inactif' }}"
                                data-nom="{{ strtolower($pharmacie->nom) }}"
                                data-quartier="{{ strtolower($pharmacie->quartier) }}">
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-clinic-medical text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $pharmacie->nom }}</div>
                                            <small class="text-muted">ID: {{ $pharmacie->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <div class="fw-semibold">{{ $pharmacie->ville }}</div>
                                    <small class="text-muted">{{ $pharmacie->quartier }}</small>
                                    <br>
                                    <small class="text-muted">{{ $pharmacie->adresse }}</small>
                                </td>
                                <td class="align-middle">
                                    <small>
                                        <i class="fas fa-phone me-1 text-muted"></i>
                                        {{ $pharmacie->telephone }}
                                    </small>
                                    <br>
                                    <small>
                                        <i class="fas fa-envelope me-1 text-muted"></i>
                                        {{ $pharmacie->email }}
                                    </small>
                                </td>
                                <td class="align-middle">
                                    <small class="text-muted">
                                        {{ $pharmacie->heure_ouverture->format('H:i') }} - {{ $pharmacie->heure_fermeture->format('H:i') }}
                                    </small>
                                </td>
                                <td class="align-middle text-center">
                                    @if($pharmacie->est_actif)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Active
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-times me-1"></i>Inactive
                                        </span>
                                    @endif
                                    <br>
                                    <small class="text-muted">
                                        @php
                                            $enGarde = $pharmacie->gardes->where('est_active', true)
                                                ->where('date_debut', '<=', now())
                                                ->where('date_fin', '>=', now())
                                                ->count() > 0;
                                        @endphp
                                        @if($enGarde)
                                            <span class="badge bg-danger mt-1">De Garde</span>
                                        @endif
                                    </small>
                                </td>
                                <td class="align-middle text-center">
                                    <span class="fw-semibold">{{ $pharmacie->users->where('role', 'pharmacien')->count() }}</span>
                                    <br>
                                    <small class="text-muted">pharmacien(s)</small>
                                </td>
                                <td class="align-middle text-end">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.pharmacies.show', $pharmacie) }}" class="btn btn-sm btn-outline-info"
                                           data-bs-toggle="tooltip" title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.pharmacies.edit', $pharmacie) }}" class="btn btn-sm btn-outline-primary"
                                           data-bs-toggle="tooltip" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.pharmacies.toggle-status', $pharmacie) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm {{ $pharmacie->est_actif ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                                    data-bs-toggle="tooltip" title="{{ $pharmacie->est_actif ? 'Désactiver' : 'Activer' }}">
                                                <i class="fas {{ $pharmacie->est_actif ? 'fa-pause' : 'fa-play' }}"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-clinic-medical fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune pharmacie</h5>
                    <p class="text-muted mb-4">Aucune pharmacie n'est enregistrée dans le système.</p>
                    <a href="{{ route('admin.pharmacies.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Créer la première pharmacie
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const villeSelect = document.getElementById('ville');
    const statutSelect = document.getElementById('statut');
    const searchInput = document.getElementById('search');
    const resetButton = document.getElementById('resetFilters');
    const pharmacyRows = document.querySelectorAll('.pharmacy-row');

    function filterPharmacies() {
        const selectedVille = villeSelect.value;
        const selectedStatut = statutSelect.value;
        const searchValue = searchInput.value.toLowerCase();

        pharmacyRows.forEach(row => {
            const ville = row.getAttribute('data-ville');
            const statut = row.getAttribute('data-statut');
            const nom = row.getAttribute('data-nom');
            const quartier = row.getAttribute('data-quartier');

            const matchesVille = !selectedVille || ville === selectedVille;
            const matchesStatut = !selectedStatut || statut === selectedStatut;
            const matchesSearch = !searchValue ||
                                nom.includes(searchValue) ||
                                quartier.includes(searchValue);

            if (matchesVille && matchesStatut && matchesSearch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    villeSelect.addEventListener('change', filterPharmacies);
    statutSelect.addEventListener('change', filterPharmacies);
    searchInput.addEventListener('input', filterPharmacies);

    resetButton.addEventListener('click', function() {
        villeSelect.value = '';
        statutSelect.value = '';
        searchInput.value = '';
        filterPharmacies();
    });

    // Initialiser les tooltips Bootstrap
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(tooltip => new bootstrap.Tooltip(tooltip));
});
</script>
@endpush
