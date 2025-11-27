@extends('layouts.app')

@section('title', $medicament->nom)

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">{{ $medicament->nom }}</h1>
            <p class="text-muted mb-0">
                <span class="badge bg-secondary">{{ $medicament->category->nom }}</span>
                @if($medicament->est_prescription)
                    <span class="badge bg-warning ms-1">Sur ordonnance</span>
                @endif
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('client.medicaments.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Informations du médicament -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Informations
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                            <i class="fas fa-pills text-primary fa-3x"></i>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong class="text-muted">Nom:</strong>
                        <p class="mb-0">{{ $medicament->nom }}</p>
                    </div>

                    <div class="mb-3">
                        <strong class="text-muted">Catégorie:</strong>
                        <p class="mb-0">{{ $medicament->category->nom }}</p>
                    </div>

                    @if($medicament->forme_galenique)
                    <div class="mb-3">
                        <strong class="text-muted">Forme galénique:</strong>
                        <p class="mb-0">{{ $medicament->forme_galenique }}</p>
                    </div>
                    @endif

                    @if($medicament->dosage)
                    <div class="mb-3">
                        <strong class="text-muted">Dosage:</strong>
                        <p class="mb-0">{{ $medicament->dosage }}</p>
                    </div>
                    @endif

                    <div class="mb-3">
                        <strong class="text-muted">Prescription:</strong>
                        <p class="mb-0">
                            @if($medicament->est_prescription)
                                <span class="text-warning">
                                    <i class="fas fa-exclamation-triangle me-1"></i>Nécessite une ordonnance
                                </span>
                            @else
                                <span class="text-success">
                                    <i class="fas fa-check me-1"></i>En vente libre
                                </span>
                            @endif
                        </p>
                    </div>

                    @if($medicament->description)
                    <div class="mb-0">
                        <strong class="text-muted">Description:</strong>
                        <p class="mb-0">{{ $medicament->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Pharmacies avec ce médicament -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-clinic-medical me-2 text-primary"></i>
                            Disponible dans {{ $stocks->count() }} pharmacies
                        </h5>
                        <div class="d-flex gap-2">
                            <input type="text" class="form-control form-control-sm" id="searchPharmacy" placeholder="Rechercher une pharmacie...">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($stocks->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="pharmaciesTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">Pharmacie</th>
                                        <th class="border-0">Localisation</th>
                                        <th class="border-0 text-center">Disponibilité</th>
                                        <th class="border-0 text-end">Prix</th>
                                        <th class="border-0 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stocks as $stock)
                                    <tr class="pharmacy-row" data-name="{{ strtolower($stock->pharmacie->nom) }}">
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-clinic-medical text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $stock->pharmacie->nom }}</div>
                                                    <small class="text-muted">
                                                        <i class="fas fa-phone me-1"></i>{{ $stock->pharmacie->telephone }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <small class="text-muted">
                                                {{ $stock->pharmacie->adresse }}, {{ $stock->pharmacie->ville }}
                                            </small>
                                            <br>
                                            <small>
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $stock->pharmacie->heure_ouverture->format('H:i') }} - {{ $stock->pharmacie->heure_fermeture->format('H:i') }}
                                            </small>
                                        </td>
                                        <td class="align-middle text-center">
                                            @if($stock->quantite > 0)
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>En stock
                                                </span>
                                                <br>
                                                <small class="text-muted">Quantité: {{ $stock->quantite }}</small>
                                            @else
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times me-1"></i>Rupture
                                                </span>
                                            @endif
                                        </td>
                                        <td class="align-middle text-end">
                                            <span class="fw-semibold">{{ number_format($stock->prix_vente, 0, ',', ' ') }} FCFA</span>
                                        </td>
                                        <td class="align-middle text-center">
                                            @if($stock->quantite > 0)
                                                <a href="{{ route('client.pharmacies.show', $stock->pharmacie) }}" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-shopping-cart me-1"></i>Réserver
                                                </a>
                                            @else
                                                <button class="btn btn-outline-secondary btn-sm" disabled>
                                                    Indisponible
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Médicament non disponible</h5>
                            <p class="text-muted">Ce médicament n'est actuellement disponible dans aucune pharmacie.</p>
                            <a href="{{ route('client.medicaments.index') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left me-1"></i>Retour aux médicaments
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchPharmacy');
    const pharmacyRows = document.querySelectorAll('.pharmacy-row');

    function filterPharmacies() {
        const searchValue = searchInput.value.toLowerCase();

        pharmacyRows.forEach(row => {
            const pharmacyName = row.getAttribute('data-name');

            if (pharmacyName.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterPharmacies);
});
</script>
@endpush
