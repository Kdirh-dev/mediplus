@extends('layouts.app')

@section('title', 'Modifier le Stock')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-edit me-2 text-primary"></i>Modifier le Stock
                        </h5>
                        <a href="{{ route('pharmacien.stocks.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('pharmacien.stocks.update', $stock) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <!-- Informations du médicament -->
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-pills me-2"></i>Informations du Médicament
                                </h6>
                            </div>

                            <div class="col-12">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <strong>Médicament:</strong>
                                                <p class="mb-0 fw-semibold">{{ $stock->medicament->nom }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Forme galénique:</strong>
                                                <p class="mb-0">{{ $stock->medicament->forme_galenique }}</p>
                                            </div>
                                        </div>
                                        @if($stock->medicament->dosage)
                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <strong>Dosage:</strong>
                                                <p class="mb-0">{{ $stock->medicament->dosage }}</p>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Gestion du stock -->
                            <div class="col-12 mt-4">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-boxes me-2"></i>Gestion du Stock
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <label for="quantite" class="form-label">Quantité en stock <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('quantite') is-invalid @enderror"
                                       id="quantite" name="quantite" value="{{ old('quantite', $stock->quantite) }}"
                                       min="0" required>
                                @error('quantite')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="seuil_alerte" class="form-label">Seuil d'alerte <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('seuil_alerte') is-invalid @enderror"
                                       id="seuil_alerte" name="seuil_alerte" value="{{ old('seuil_alerte', $stock->seuil_alerte) }}"
                                       min="1" required>
                                @error('seuil_alerte')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Alerte lorsque la quantité atteint ce niveau.
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="prix_vente" class="form-label">Prix de vente (FCFA) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('prix_vente') is-invalid @enderror"
                                       id="prix_vente" name="prix_vente" value="{{ old('prix_vente', $stock->prix_vente) }}"
                                       min="0" required>
                                @error('prix_vente')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="date_expiration" class="form-label">Date d'expiration <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('date_expiration') is-invalid @enderror"
                                       id="date_expiration" name="date_expiration"
                                       value="{{ old('date_expiration', $stock->date_expiration->format('Y-m-d')) }}" required>
                                @error('date_expiration')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Indicateurs de statut -->
                            <div class="col-12">
                                <div class="alert alert-{{ $stock->estEnAlerte() ? 'warning' : 'success' }} mb-0">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            @if($stock->quantite == 0)
                                                <i class="fas fa-times-circle text-danger fa-lg"></i>
                                            @elseif($stock->estEnAlerte())
                                                <i class="fas fa-exclamation-triangle text-warning fa-lg"></i>
                                            @else
                                                <i class="fas fa-check-circle text-success fa-lg"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <strong>Statut actuel:</strong>
                                            @if($stock->quantite == 0)
                                                <span class="text-danger">Rupture de stock</span>
                                            @elseif($stock->estEnAlerte())
                                                <span class="text-warning">Stock faible ({{ $stock->joursAvantExpiration() }} jours avant expiration)</span>
                                            @else
                                                <span class="text-success">Stock normal ({{ $stock->joursAvantExpiration() }} jours avant expiration)</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('pharmacien.stocks.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Mettre à jour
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
    // Calcul automatique des jours avant expiration
    const dateExpiration = document.getElementById('date_expiration');

    function updateExpirationStatus() {
        const selectedDate = new Date(dateExpiration.value);
        const today = new Date();
        const diffTime = selectedDate - today;
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        // Vous pouvez ajouter une logique pour afficher un avertissement si nécessaire
        console.log('Jours avant expiration:', diffDays);
    }

    dateExpiration.addEventListener('change', updateExpirationStatus);
});
</script>
@endpush
