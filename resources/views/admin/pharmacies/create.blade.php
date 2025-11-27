@extends('layouts.app')

@section('title', 'Créer une Pharmacie')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-plus-circle me-2 text-primary"></i>Créer une Nouvelle Pharmacie
                        </h5>
                        <a href="{{ route('admin.pharmacies.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.pharmacies.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <!-- Informations générales -->
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-info-circle me-2"></i>Informations Générales
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <label for="nom" class="form-label">Nom de la pharmacie <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                       id="nom" name="nom" value="{{ old('nom') }}" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="adresse" class="form-label">Adresse complète <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('adresse') is-invalid @enderror"
                                       id="adresse" name="adresse" value="{{ old('adresse') }}" required>
                                @error('adresse')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Localisation -->
                            <div class="col-12 mt-4">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-map-marker-alt me-2"></i>Localisation
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <label for="ville" class="form-label">Ville <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('ville') is-invalid @enderror"
                                       id="ville" name="ville" value="{{ old('ville') }}" required>
                                @error('ville')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="quartier" class="form-label">Quartier <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('quartier') is-invalid @enderror"
                                       id="quartier" name="quartier" value="{{ old('quartier') }}" required>
                                @error('quartier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Contact -->
                            <div class="col-12 mt-4">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-phone me-2"></i>Contact
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <label for="telephone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('telephone') is-invalid @enderror"
                                       id="telephone" name="telephone" value="{{ old('telephone') }}" required>
                                @error('telephone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Horaires -->
                            <div class="col-12 mt-4">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-clock me-2"></i>Horaires d'Ouverture
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <label for="heure_ouverture" class="form-label">Heure d'ouverture <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('heure_ouverture') is-invalid @enderror"
                                       id="heure_ouverture" name="heure_ouverture" value="{{ old('heure_ouverture') }}" required>
                                @error('heure_ouverture')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="heure_fermeture" class="form-label">Heure de fermeture <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('heure_fermeture') is-invalid @enderror"
                                       id="heure_fermeture" name="heure_fermeture" value="{{ old('heure_fermeture') }}" required>
                                @error('heure_fermeture')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Statut -->
                            <div class="col-12">
                                <div class="form-check form-switch mt-3">
                                    <input class="form-check-input" type="checkbox" id="est_actif" name="est_actif"
                                           value="1" {{ old('est_actif', true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="est_actif">
                                        Pharmacie active
                                    </label>
                                    <div class="form-text">
                                        Une pharmacie inactive ne sera pas visible pour les clients.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.pharmacies.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Créer la pharmacie
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validation des heures
    const heureOuverture = document.getElementById('heure_ouverture');
    const heureFermeture = document.getElementById('heure_fermeture');

    function validateHeures() {
        if (heureOuverture.value && heureFermeture.value) {
            if (heureOuverture.value >= heureFermeture.value) {
                heureFermeture.setCustomValidity('L\'heure de fermeture doit être après l\'heure d\'ouverture.');
            } else {
                heureFermeture.setCustomValidity('');
            }
        }
    }

    heureOuverture.addEventListener('change', validateHeures);
    heureFermeture.addEventListener('change', validateHeures);
});
</script>
@endpush
