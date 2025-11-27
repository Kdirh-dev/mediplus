@extends('layouts.app')

@section('title', 'Ajouter un Stock')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-plus me-2 text-primary"></i>Ajouter un Stock
                        </h5>
                        <a href="{{ route('pharmacien.stocks.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @include('components.alert')

                    <form action="{{ route('pharmacien.stocks.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <!-- Médicament -->
                            <div class="col-md-12">
                                <label for="medicament_id" class="form-label required">Médicament</label>
                                <select class="form-select @error('medicament_id') is-invalid @enderror"
                                        id="medicament_id" name="medicament_id" required>
                                    <option value="">Sélectionnez un médicament</option>
                                    @foreach($medicaments as $medicament)
                                        <option value="{{ $medicament->id }}"
                                                {{ old('medicament_id') == $medicament->id ? 'selected' : '' }}
                                                data-category="{{ $medicament->category->nom }}"
                                                data-forme="{{ $medicament->forme_galenique }}"
                                                data-dosage="{{ $medicament->dosage }}"
                                                data-prescription="{{ $medicament->est_prescription ? 'Oui' : 'Non' }}">
                                            {{ $medicament->nom }}
                                            @if($medicament->forme_galenique)
                                                - {{ $medicament->forme_galenique }}
                                            @endif
                                            @if($medicament->dosage)
                                                ({{ $medicament->dosage }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('medicament_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Informations du médicament -->
                            <div class="col-12">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <h6 class="card-title">Informations du médicament</h6>
                                        <div class="row" id="medicament-info">
                                            <div class="col-md-6">
                                                <small class="text-muted">Catégorie: <span id="info-category" class="fw-semibold">-</span></small>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted">Forme: <span id="info-forme" class="fw-semibold">-</span></small>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted">Dosage: <span id="info-dosage" class="fw-semibold">-</span></small>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted">Prescription: <span id="info-prescription" class="fw-semibold">-</span></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Quantité et Prix -->
                            <div class="col-md-6">
                                <label for="quantite" class="form-label required">Quantité en stock</label>
                                <input type="number" class="form-control @error('quantite') is-invalid @enderror"
                                       id="quantite" name="quantite" value="{{ old('quantite', 0) }}"
                                       min="0" required>
                                @error('quantite')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="prix_vente" class="form-label required">Prix de vente (FCFA)</label>
                                <div class="input-group">
                                    <input type="number" class="form-control @error('prix_vente') is-invalid @enderror"
                                           id="prix_vente" name="prix_vente" value="{{ old('prix_vente') }}"
                                           step="0.01" min="0" required>
                                    <span class="input-group-text">FCFA</span>
                                </div>
                                @error('prix_vente')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Seuil d'alerte et Date d'expiration -->
                            <div class="col-md-6">
                                <label for="seuil_alerte" class="form-label">Seuil d'alerte</label>
                                <input type="number" class="form-control @error('seuil_alerte') is-invalid @enderror"
                                       id="seuil_alerte" name="seuil_alerte" value="{{ old('seuil_alerte', 10) }}"
                                       min="1" required>
                                @error('seuil_alerte')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Alerte lorsque la quantité atteint ce seuil
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="date_expiration" class="form-label required">Date d'expiration</label>
                                <input type="date" class="form-control @error('date_expiration') is-invalid @enderror"
                                       id="date_expiration" name="date_expiration"
                                       value="{{ old('date_expiration') }}" min="{{ date('Y-m-d') }}" required>
                                @error('date_expiration')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Boutons -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('pharmacien.stocks.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-1"></i>Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i>Enregistrer
                                    </button>
                                </div>
                            </div>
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
    const medicamentSelect = document.getElementById('medicament_id');
    const medicamentInfo = document.getElementById('medicament-info');
    const infoCategory = document.getElementById('info-category');
    const infoForme = document.getElementById('info-forme');
    const infoDosage = document.getElementById('info-dosage');
    const infoPrescription = document.getElementById('info-prescription');

    function updateMedicamentInfo() {
        const selectedOption = medicamentSelect.options[medicamentSelect.selectedIndex];

        if (selectedOption.value) {
            infoCategory.textContent = selectedOption.getAttribute('data-category') || '-';
            infoForme.textContent = selectedOption.getAttribute('data-forme') || '-';
            infoDosage.textContent = selectedOption.getAttribute('data-dosage') || '-';
            infoPrescription.textContent = selectedOption.getAttribute('data-prescription') || '-';
            medicamentInfo.style.display = 'block';
        } else {
            medicamentInfo.style.display = 'none';
        }
    }

    medicamentSelect.addEventListener('change', updateMedicamentInfo);

    // Initialiser l'affichage
    updateMedicamentInfo();
});
</script>
@endpush

@push('styles')
<style>
.required::after {
    content: " *";
    color: #dc3545;
}
</style>
@endpush
