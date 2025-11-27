@extends('layouts.app')

@section('title', $pharmacie->nom)

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">{{ $pharmacie->nom }}</h1>
            <p class="text-muted mb-0">
                <i class="fas fa-map-marker-alt me-1"></i>
                {{ $pharmacie->adresse }}, {{ $pharmacie->ville }}
            </p>
        </div>
        <div class="d-flex gap-2">
            @if($pharmacie->gardes->where('est_active', true)->where('date_debut', '<=', now())->where('date_fin', '>=', now())->count() > 0)
                <span class="badge bg-danger fs-6">De Garde</span>
            @endif
            <a href="{{ route('client.pharmacies.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <!-- Alertes -->
    @include('components.alert')

    <div class="row g-4">
        <!-- Informations de la pharmacie -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Informations
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong class="text-muted">Adresse:</strong>
                        <p class="mb-1">{{ $pharmacie->adresse }}</p>
                        <p class="mb-0">{{ $pharmacie->quartier }}, {{ $pharmacie->ville }}</p>
                    </div>

                    <div class="mb-3">
                        <strong class="text-muted">Téléphone:</strong>
                        <p class="mb-0">
                            <a href="tel:{{ $pharmacie->telephone }}" class="text-decoration-none">
                                {{ $pharmacie->telephone }}
                            </a>
                        </p>
                    </div>

                    <div class="mb-3">
                        <strong class="text-muted">Email:</strong>
                        <p class="mb-0">
                            <a href="mailto:{{ $pharmacie->email }}" class="text-decoration-none">
                                {{ $pharmacie->email }}
                            </a>
                        </p>
                    </div>

                    <div class="mb-3">
                        <strong class="text-muted">Horaires:</strong>
                        <p class="mb-0">
                            {{ $pharmacie->heure_ouverture->format('H:i') }} - {{ $pharmacie->heure_fermeture->format('H:i') }}
                        </p>
                    </div>

                    @if($pharmacie->gardes->where('est_active', true)->count() > 0)
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-moon me-2"></i>
                        <strong>Pharmacie de garde</strong><br>
                        @foreach($pharmacie->gardes->where('est_active', true) as $garde)
                            Du {{ $garde->date_debut->format('d/m/Y') }} au {{ $garde->date_fin->format('d/m/Y') }}
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Stocks de la pharmacie -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-pills me-2 text-primary"></i>Médicaments en Stock
                        </h5>
                        <div class="d-flex gap-2">
                            <input type="text" class="form-control form-control-sm" id="searchMedicament" placeholder="Rechercher un médicament...">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($stocks->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="stocksTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">Médicament</th>
                                        <th class="border-0">Catégorie</th>
                                        <th class="border-0 text-center">Disponibilité</th>
                                        <th class="border-0 text-end">Prix</th>
                                        <th class="border-0 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stocks as $stock)
                                    <tr class="medicament-row" data-name="{{ strtolower($stock->medicament->nom) }}">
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
                                                        <small class="text-warning">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>Sur ordonnance
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge bg-secondary">{{ $stock->medicament->category->nom }}</span>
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
                                                <button class="btn btn-primary btn-sm reservation-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#reservationModal"
                                                        data-medicament-id="{{ $stock->medicament->id }}"
                                                        data-medicament-name="{{ $stock->medicament->nom }}"
                                                        data-stock-quantite="{{ $stock->quantite }}"
                                                        data-medicament-prescription="{{ $stock->medicament->est_prescription }}">
                                                    <i class="fas fa-shopping-cart me-1"></i>Réserver
                                                </button>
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
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucun médicament en stock</h5>
                            <p class="text-muted">Cette pharmacie n'a pas encore de médicaments enregistrés en stock.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de réservation unique -->
<div class="modal fade" id="reservationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Réserver le médicament</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('client.reservations.store') }}" method="POST" id="reservationForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="pharmacie_id" value="{{ $pharmacie->id }}">
                    <input type="hidden" name="medicament_id" id="modalMedicamentId">

                    <div class="mb-3">
                        <label for="modalQuantite" class="form-label">Quantité à réserver <span class="text-danger">*</span></label>
                        <input type="number"
                               class="form-control"
                               id="modalQuantite"
                               name="quantite"
                               value="1"
                               min="1"
                               max="1"
                               required>
                        <div class="form-text">
                            Quantité disponible: <strong id="modalStockDisponible">0</strong>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="modalNotes" class="form-label">Notes (optionnel)</label>
                        <textarea class="form-control"
                                  id="modalNotes"
                                  name="notes"
                                  rows="3"
                                  placeholder="Informations supplémentaires..."></textarea>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Votre réservation sera confirmée par la pharmacie. Vous recevrez une notification une fois traitée.
                    </div>

                    <div class="alert alert-warning" id="prescriptionWarning" style="display: none;">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Attention:</strong> Ce médicament nécessite une ordonnance médicale.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary" id="confirmReservationBtn">
                        <i class="fas fa-check me-1"></i>Confirmer la réservation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchMedicament');
    const medicamentRows = document.querySelectorAll('.medicament-row');
    const reservationModal = document.getElementById('reservationModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalMedicamentId = document.getElementById('modalMedicamentId');
    const modalQuantite = document.getElementById('modalQuantite');
    const modalStockDisponible = document.getElementById('modalStockDisponible');
    const prescriptionWarning = document.getElementById('prescriptionWarning');
    const confirmReservationBtn = document.getElementById('confirmReservationBtn');

    // Filtre des médicaments
    function filterMedicaments() {
        const searchValue = searchInput.value.toLowerCase();
        medicamentRows.forEach(row => {
            const medicamentName = row.getAttribute('data-name');
            if (medicamentName.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterMedicaments);

    // Gestion du modal de réservation
    reservationModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const medicamentId = button.getAttribute('data-medicament-id');
        const medicamentName = button.getAttribute('data-medicament-name');
        const stockQuantite = button.getAttribute('data-stock-quantite');
        const needsPrescription = button.getAttribute('data-medicament-prescription') === '1';

        // Mettre à jour le modal
        modalTitle.textContent = 'Réserver ' + medicamentName;
        modalMedicamentId.value = medicamentId;
        modalQuantite.max = stockQuantite;
        modalQuantite.value = 1;
        modalStockDisponible.textContent = stockQuantite;

        // Afficher/masquer l'alerte prescription
        if (needsPrescription) {
            prescriptionWarning.style.display = 'block';
        } else {
            prescriptionWarning.style.display = 'none';
        }

        // Activer le bouton de confirmation
        confirmReservationBtn.disabled = false;
        confirmReservationBtn.classList.remove('disabled');

        console.log('Modal ouvert:', { medicamentId, medicamentName, stockQuantite, needsPrescription });
    });

    // Validation de la quantité
    modalQuantite.addEventListener('input', function() {
        const max = parseInt(this.max);
        const value = parseInt(this.value);

        if (value > max) {
            this.value = max;
        }
        if (value < 1) {
            this.value = 1;
        }
    });

    // Réinitialiser le modal quand il se ferme
    reservationModal.addEventListener('hidden.bs.modal', function() {
        modalQuantite.value = 1;
        prescriptionWarning.style.display = 'none';
    });
});
</script>
@endpush
