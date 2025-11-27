@extends('layouts.app')

@section('title', 'Gestion des Stocks')

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">Gestion des Stocks</h1>
            <p class="text-muted mb-0">Pharmacie: {{ auth()->user()->pharmacie->nom }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('pharmacien.stocks.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Ajouter un Stock
            </a>
        </div>
    </div>

    <!-- Alertes -->
    @include('components.alert')

    <!-- Filtres et Recherche -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Rechercher</label>
                    <input type="text" class="form-control" id="search" placeholder="Nom du médicament...">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Statut</label>
                    <select class="form-select" id="status">
                        <option value="">Tous les statuts</option>
                        <option value="alerte">En alerte</option>
                        <option value="normal">Normal</option>
                        <option value="rupture">Rupture</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="expiration" class="form-label">Expiration</label>
                    <select class="form-select" id="expiration">
                        <option value="">Tous</option>
                        <option value="expire">Expirés</option>
                        <option value="bientot">Bientôt expirés</option>
                        <option value="normal">Normaux</option>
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

    <!-- Cartes de Statistiques -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 rounded p-3 me-3">
                            <i class="fas fa-boxes text-primary fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h4 class="mb-0 fw-bold">{{ $stocks->count() }}</h4>
                            <p class="text-muted mb-0 small">Médicaments en Stock</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 rounded p-3 me-3">
                            <i class="fas fa-exclamation-triangle text-warning fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h4 class="mb-0 fw-bold">{{ $stocks->where('quantite', '>', 0)->where('quantite', '<=', \DB::raw('seuil_alerte'))->count() }}</h4>
                            <p class="text-muted mb-0 small">Stocks en Alerte</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-danger bg-opacity-10 rounded p-3 me-3">
                            <i class="fas fa-times-circle text-danger fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h4 class="mb-0 fw-bold">{{ $stocks->where('quantite', 0)->count() }}</h4>
                            <p class="text-muted mb-0 small">Ruptures de Stock</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 rounded p-3 me-3">
                            <i class="fas fa-check-circle text-success fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h4 class="mb-0 fw-bold">{{ $stocks->where('quantite', '>', \DB::raw('seuil_alerte'))->count() }}</h4>
                            <p class="text-muted mb-0 small">Stocks Normaux</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des Stocks -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold">
                    <i class="fas fa-list me-2 text-primary"></i>Liste des Stocks
                </h5>
                <span class="badge bg-primary">{{ $stocks->count() }} médicament(s)</span>
            </div>
        </div>
        <div class="card-body p-0">
            @if($stocks->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="stocksTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0">Médicament</th>
                                <th class="border-0 text-center">Quantité</th>
                                <th class="border-0 text-center">Seuil Alerte</th>
                                <th class="border-0 text-end">Prix de Vente</th>
                                <th class="border-0">Expiration</th>
                                <th class="border-0 text-center">Statut</th>
                                <th class="border-0 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stocks as $stock)
                            @php
                                $daysUntilExpiration = $stock->joursAvantExpiration();
                                $expirationStatus = $daysUntilExpiration < 0 ? 'expire' : ($daysUntilExpiration <= 30 ? 'bientot' : 'normal');
                                $stockStatus = $stock->quantite == 0 ? 'rupture' : ($stock->quantite <= $stock->seuil_alerte ? 'alerte' : 'normal');
                            @endphp
                            <tr class="stock-row"
                                data-medicament="{{ strtolower($stock->medicament->nom) }}"
                                data-status="{{ $stockStatus }}"
                                data-expiration="{{ $expirationStatus }}">
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-pills text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $stock->medicament->nom }}</div>
                                            <small class="text-muted">
                                                {{ $stock->medicament->forme_galenique }}
                                                @if($stock->medicament->dosage)
                                                    • {{ $stock->medicament->dosage }}
                                                @endif
                                            </small>
                                            @if($stock->medicament->est_prescription)
                                                <br>
                                                <small class="badge bg-warning text-dark">
                                                    <i class="fas fa-file-prescription me-1"></i>Prescription
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle text-center">
                                    <span class="fw-bold fs-5 {{ $stock->quantite == 0 ? 'text-danger' : ($stock->quantite <= $stock->seuil_alerte ? 'text-warning' : 'text-success') }}">
                                        {{ $stock->quantite }}
                                    </span>
                                </td>
                                <td class="align-middle text-center">
                                    <span class="text-muted">{{ $stock->seuil_alerte }}</span>
                                </td>
                                <td class="align-middle text-end">
                                    <span class="fw-semibold">{{ number_format($stock->prix_vente, 0, ',', ' ') }} FCFA</span>
                                </td>
                                <td class="align-middle">
                                    @php
                                        $expirationClass = $daysUntilExpiration < 0 ? 'text-danger' : ($daysUntilExpiration <= 30 ? 'text-warning' : 'text-success');
                                    @endphp
                                    <span class="{{ $expirationClass }} fw-semibold">
                                        {{ $stock->date_expiration->format('d/m/Y') }}
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        @if($daysUntilExpiration < 0)
                                            <i class="fas fa-exclamation-circle me-1"></i>Expiré
                                        @else
                                            {{ $daysUntilExpiration }} jour(s)
                                        @endif
                                    </small>
                                </td>
                                <td class="align-middle text-center">
                                    @if($stock->quantite == 0)
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times me-1"></i>Rupture
                                        </span>
                                    @elseif($stock->estEnAlerte())
                                        <span class="badge bg-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Alerte
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Normal
                                        </span>
                                    @endif
                                </td>
                                <td class="align-middle text-end">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('pharmacien.stocks.edit', $stock) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('pharmacien.stocks.show', $stock) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('pharmacien.stocks.destroy', $stock) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce stock ?')">
                                                <i class="fas fa-trash"></i>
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
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-box-open fa-2x text-muted"></i>
                    </div>
                    <h5 class="text-muted">Aucun stock enregistré</h5>
                    <p class="text-muted mb-4">Commencez par ajouter vos premiers médicaments en stock.</p>
                    <a href="{{ route('pharmacien.stocks.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Ajouter un Stock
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
    const searchInput = document.getElementById('search');
    const statusSelect = document.getElementById('status');
    const expirationSelect = document.getElementById('expiration');
    const resetButton = document.getElementById('resetFilters');
    const stockRows = document.querySelectorAll('.stock-row');

    function filterStocks() {
        const searchValue = searchInput.value.toLowerCase();
        const statusValue = statusSelect.value;
        const expirationValue = expirationSelect.value;

        stockRows.forEach(row => {
            const medicament = row.getAttribute('data-medicament');
            const status = row.getAttribute('data-status');
            const expiration = row.getAttribute('data-expiration');

            const matchesSearch = !searchValue || medicament.includes(searchValue);
            const matchesStatus = !statusValue || status === statusValue;
            const matchesExpiration = !expirationValue || expiration === expirationValue;

            if (matchesSearch && matchesStatus && matchesExpiration) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterStocks);
    statusSelect.addEventListener('change', filterStocks);
    expirationSelect.addEventListener('change', filterStocks);

    resetButton.addEventListener('click', function() {
        searchInput.value = '';
        statusSelect.value = '';
        expirationSelect.value = '';
        filterStocks();
    });

    // Initialiser les tooltips Bootstrap
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(tooltip => new bootstrap.Tooltip(tooltip));
});
</script>
@endpush
