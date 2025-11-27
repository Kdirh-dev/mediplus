@extends('layouts.app')

@section('title', 'Gestion des Réservations')

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">Gestion des Réservations</h1>
            <p class="text-muted mb-0">Pharmacie: {{ auth()->user()->pharmacie->nom }}</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-success fs-6">Pharmacien</span>
        </div>
    </div>

    <!-- Alertes -->
    @include('components.alert')

    <!-- Statistiques -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-clock text-warning fa-2x"></i>
                    </div>
                    <h4 class="fw-bold text-warning">{{ $reservations->where('statut', 'en_attente')->count() }}</h4>
                    <p class="text-muted mb-0">En Attente</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-check text-success fa-2x"></i>
                    </div>
                    <h4 class="fw-bold text-success">{{ $reservations->where('statut', 'confirmee')->count() }}</h4>
                    <p class="text-muted mb-0">Confirmées</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-check-double text-info fa-2x"></i>
                    </div>
                    <h4 class="fw-bold text-info">{{ $reservations->where('statut', 'recuperee')->count() }}</h4>
                    <p class="text-muted mb-0">Récupérées</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-secondary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-history text-secondary fa-2x"></i>
                    </div>
                    <h4 class="fw-bold text-secondary">{{ $reservations->count() }}</h4>
                    <p class="text-muted mb-0">Total</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="statut" class="form-label">Filtrer par statut</label>
                    <select class="form-select" id="statut">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente">En attente</option>
                        <option value="confirmee">Confirmée</option>
                        <option value="recuperee">Récupérée</option>
                        <option value="annulee">Annulée</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="search" class="form-label">Rechercher</label>
                    <input type="text" class="form-control" id="search" placeholder="Nom du client ou médicament...">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary w-100" id="resetFilters">
                        <i class="fas fa-redo me-1"></i>Réinitialiser
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des réservations -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0 fw-bold">
                <i class="fas fa-list-alt me-2 text-primary"></i>Liste des Réservations
            </h5>
        </div>
        <div class="card-body p-0">
            @if($reservations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0">Client</th>
                                <th class="border-0">Médicament</th>
                                <th class="border-0">Quantité</th>
                                <th class="border-0">Statut</th>
                                <th class="border-0">Date</th>
                                <th class="border-0 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $statusColors = [
                                    'en_attente' => 'warning',
                                    'confirmee' => 'success',
                                    'annulee' => 'danger',
                                    'recuperee' => 'info'
                                ];
                                $statusIcons = [
                                    'en_attente' => 'clock',
                                    'confirmee' => 'check',
                                    'annulee' => 'times',
                                    'recuperee' => 'check-double'
                                ];
                            @endphp
                            @foreach($reservations as $reservation)
                            <tr class="reservation-row"
                                data-statut="{{ $reservation->statut }}"
                                data-client="{{ strtolower($reservation->user->name) }}"
                                data-medicament="{{ strtolower($reservation->medicament->nom) }}">
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-user text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $reservation->user->name }}</div>
                                            <small class="text-muted">{{ $reservation->user->email }}</small>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-phone me-1"></i>{{ $reservation->user->telephone ?? 'Non renseigné' }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <div class="fw-semibold">{{ $reservation->medicament->nom }}</div>
                                    <small class="text-muted">
                                        {{ $reservation->medicament->forme_galenique }}
                                        @if($reservation->medicament->dosage)
                                            • {{ $reservation->medicament->dosage }}
                                        @endif
                                    </small>
                                    @if($reservation->medicament->est_prescription)
                                        <br>
                                        <small class="text-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Sur ordonnance
                                        </small>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <span class="badge bg-primary rounded-pill fs-6">{{ $reservation->quantite }}</span>
                                </td>
                                <td class="align-middle">
                                    <span class="badge bg-{{ $statusColors[$reservation->statut] }}">
                                        <i class="fas fa-{{ $statusIcons[$reservation->statut] }} me-1"></i>
                                        {{ ucfirst(str_replace('_', ' ', $reservation->statut)) }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <small class="text-muted">{{ $reservation->created_at->format('d/m/Y H:i') }}</small>
                                    @if($reservation->date_recuperation)
                                        <br>
                                        <small class="text-success">
                                            Récupérée: {{ $reservation->date_recuperation->format('d/m/Y H:i') }}
                                        </small>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    <div class="btn-group" role="group">
                                        @if($reservation->statut === 'en_attente')
                                            <form action="{{ route('pharmacien.reservations.confirmer', $reservation) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-success"
                                                        data-bs-toggle="tooltip" title="Confirmer la réservation">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif

                                        @if($reservation->statut === 'confirmee')
                                            <form action="{{ route('pharmacien.reservations.recuperer', $reservation) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-info"
                                                        data-bs-toggle="tooltip" title="Marquer comme récupérée">
                                                    <i class="fas fa-check-double"></i>
                                                </button>
                                            </form>
                                        @endif

                                        @if(in_array($reservation->statut, ['en_attente', 'confirmee']))
                                            <form action="{{ route('pharmacien.reservations.annuler', $reservation) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?')"
                                                        data-bs-toggle="tooltip" title="Annuler la réservation">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <button type="button" class="btn btn-sm btn-outline-primary detail-btn"
                                                data-bs-toggle="modal" data-bs-target="#detailModal"
                                                data-reservation-id="{{ $reservation->id }}"
                                                data-client-name="{{ $reservation->user->name }}"
                                                data-client-email="{{ $reservation->user->email }}"
                                                data-client-telephone="{{ $reservation->user->telephone ?? 'Non renseigné' }}"
                                                data-medicament-name="{{ $reservation->medicament->nom }}"
                                                data-medicament-forme="{{ $reservation->medicament->forme_galenique }}"
                                                data-medicament-dosage="{{ $reservation->medicament->dosage ?? '' }}"
                                                data-medicament-category="{{ $reservation->medicament->category->nom }}"
                                                data-medicament-prescription="{{ $reservation->medicament->est_prescription }}"
                                                data-quantite="{{ $reservation->quantite }}"
                                                data-statut="{{ $reservation->statut }}"
                                                data-date-creation="{{ $reservation->created_at->format('d/m/Y H:i') }}"
                                                data-date-recuperation="{{ $reservation->date_recuperation ? $reservation->date_recuperation->format('d/m/Y H:i') : '' }}"
                                                data-notes="{{ $reservation->notes ?? '' }}"
                                                data-bs-toggle="tooltip" title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune réservation</h5>
                    <p class="text-muted mb-4">Aucune réservation n'a été effectuée pour votre pharmacie.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal de détail unique -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Détails de la Réservation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informations Client</h6>
                        <p><strong>Nom:</strong> <span id="modalClientName"></span></p>
                        <p><strong>Email:</strong> <span id="modalClientEmail"></span></p>
                        <p><strong>Téléphone:</strong> <span id="modalClientTelephone"></span></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Informations Réservation</h6>
                        <p><strong>Date:</strong> <span id="modalDateCreation"></span></p>
                        <p><strong>Statut:</strong> <span id="modalStatut"></span></p>
                        <p><strong>Quantité:</strong> <span id="modalQuantite"></span></p>
                        <p id="modalDateRecuperation" style="display: none;">
                            <strong>Récupérée le:</strong> <span id="modalRecuperationDate"></span>
                        </p>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Médicament</h6>
                        <p><strong>Nom:</strong> <span id="modalMedicamentName"></span></p>
                        <p><strong>Forme:</strong> <span id="modalMedicamentForme"></span></p>
                        <p id="modalMedicamentDosage" style="display: none;">
                            <strong>Dosage:</strong> <span id="modalDosageValue"></span>
                        </p>
                        <p><strong>Catégorie:</strong> <span id="modalMedicamentCategory"></span></p>
                        <div class="alert alert-warning mt-2 mb-0" id="modalPrescriptionWarning" style="display: none;">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Ce médicament nécessite une prescription médicale.
                        </div>
                    </div>
                </div>
                <div class="row mt-3" id="modalNotesSection" style="display: none;">
                    <div class="col-12">
                        <h6>Notes</h6>
                        <p class="bg-light p-3 rounded" id="modalNotes"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statutSelect = document.getElementById('statut');
    const searchInput = document.getElementById('search');
    const resetButton = document.getElementById('resetFilters');
    const reservationRows = document.querySelectorAll('.reservation-row');
    const detailModal = document.getElementById('detailModal');
    const detailButtons = document.querySelectorAll('.detail-btn');

    // Filtrage des réservations
    function filterReservations() {
        const selectedStatut = statutSelect.value;
        const searchValue = searchInput.value.toLowerCase();

        reservationRows.forEach(row => {
            const statut = row.getAttribute('data-statut');
            const client = row.getAttribute('data-client');
            const medicament = row.getAttribute('data-medicament');

            const matchesStatut = !selectedStatut || statut === selectedStatut;
            const matchesSearch = !searchValue ||
                                client.includes(searchValue) ||
                                medicament.includes(searchValue);

            if (matchesStatut && matchesSearch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    statutSelect.addEventListener('change', filterReservations);
    searchInput.addEventListener('input', filterReservations);

    resetButton.addEventListener('click', function() {
        statutSelect.value = '';
        searchInput.value = '';
        filterReservations();
    });

    // Gestion du modal de détail
    detailModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;

        // Récupérer les données du bouton
        const clientName = button.getAttribute('data-client-name');
        const clientEmail = button.getAttribute('data-client-email');
        const clientTelephone = button.getAttribute('data-client-telephone');
        const medicamentName = button.getAttribute('data-medicament-name');
        const medicamentForme = button.getAttribute('data-medicament-forme');
        const medicamentDosage = button.getAttribute('data-medicament-dosage');
        const medicamentCategory = button.getAttribute('data-medicament-category');
        const needsPrescription = button.getAttribute('data-medicament-prescription') === '1';
        const quantite = button.getAttribute('data-quantite');
        const statut = button.getAttribute('data-statut');
        const dateCreation = button.getAttribute('data-date-creation');
        const dateRecuperation = button.getAttribute('data-date-recuperation');
        const notes = button.getAttribute('data-notes');

        // Mettre à jour le contenu du modal
        document.getElementById('modalClientName').textContent = clientName;
        document.getElementById('modalClientEmail').textContent = clientEmail;
        document.getElementById('modalClientTelephone').textContent = clientTelephone;
        document.getElementById('modalMedicamentName').textContent = medicamentName;
        document.getElementById('modalMedicamentForme').textContent = medicamentForme;
        document.getElementById('modalMedicamentCategory').textContent = medicamentCategory;
        document.getElementById('modalQuantite').textContent = quantite;
        document.getElementById('modalDateCreation').textContent = dateCreation;

        // Gérer le dosage
        const dosageElement = document.getElementById('modalMedicamentDosage');
        const dosageValue = document.getElementById('modalDosageValue');
        if (medicamentDosage) {
            dosageValue.textContent = medicamentDosage;
            dosageElement.style.display = 'block';
        } else {
            dosageElement.style.display = 'none';
        }

        // Gérer la prescription
        const prescriptionWarning = document.getElementById('modalPrescriptionWarning');
        if (needsPrescription) {
            prescriptionWarning.style.display = 'block';
        } else {
            prescriptionWarning.style.display = 'none';
        }

        // Gérer le statut
        const statutElement = document.getElementById('modalStatut');
        const statusColors = {
            'en_attente': 'warning',
            'confirmee': 'success',
            'annulee': 'danger',
            'recuperee': 'info'
        };
        const statusIcons = {
            'en_attente': 'clock',
            'confirmee': 'check',
            'annulee': 'times',
            'recuperee': 'check-double'
        };

        statutElement.innerHTML = `<span class="badge bg-${statusColors[statut]}">
            <i class="fas fa-${statusIcons[statut]} me-1"></i>
            ${statut.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())}
        </span>`;

        // Gérer la date de récupération
        const dateRecupElement = document.getElementById('modalDateRecuperation');
        const dateRecupValue = document.getElementById('modalRecuperationDate');
        if (dateRecuperation) {
            dateRecupValue.textContent = dateRecuperation;
            dateRecupElement.style.display = 'block';
        } else {
            dateRecupElement.style.display = 'none';
        }

        // Gérer les notes
        const notesSection = document.getElementById('modalNotesSection');
        const notesElement = document.getElementById('modalNotes');
        if (notes) {
            notesElement.textContent = notes;
            notesSection.style.display = 'block';
        } else {
            notesSection.style.display = 'none';
        }
    });

    // Initialiser les tooltips Bootstrap
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(tooltip => new bootstrap.Tooltip(tooltip));
});
</script>
@endpush
