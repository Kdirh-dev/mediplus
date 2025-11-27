@extends('layouts.app')

@section('title', 'Détails du Stock')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-8">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 fw-bold text-primary">Détails du Stock</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('pharmacien.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('pharmacien.stocks.index') }}">Stocks</a></li>
                            <li class="breadcrumb-item active">{{ $stock->medicament->nom }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('pharmacien.stocks.edit', $stock) }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-1"></i>Modifier
                    </a>
                    <a href="{{ route('pharmacien.stocks.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Retour
                    </a>
                </div>
            </div>

            <!-- Carte informations principales -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Informations du Stock
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Médicament -->
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 80px; height: 80px;">
                                    <i class="fas fa-pills text-primary fa-2x"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1">{{ $stock->medicament->nom }}</h3>
                                    <div class="d-flex gap-2 align-items-center">
                                        <span class="badge bg-secondary">{{ $stock->medicament->category->nom }}</span>
                                        @if($stock->medicament->est_prescription)
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-file-prescription me-1"></i>Prescription
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Statut du stock -->
                        <div class="col-md-6">
                            <div class="text-center">
                                @if($stock->quantite == 0)
                                    <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-times-circle text-danger fa-2x"></i>
                                    </div>
                                    <h5 class="text-danger fw-bold">Rupture de Stock</h5>
                                @elseif($stock->estEnAlerte())
                                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-exclamation-triangle text-warning fa-2x"></i>
                                    </div>
                                    <h5 class="text-warning fw-bold">Stock Faible</h5>
                                @else
                                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-check-circle text-success fa-2x"></i>
                                    </div>
                                    <h5 class="text-success fw-bold">Stock Normal</h5>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Forme galénique</label>
                            <p class="text-muted">{{ $stock->medicament->forme_galenique }}</p>
                        </div>

                        @if($stock->medicament->dosage)
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Dosage</label>
                            <p class="text-muted">{{ $stock->medicament->dosage }}</p>
                        </div>
                        @endif

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Laboratoire</label>
                            <p class="text-muted">{{ $stock->medicament->laboratoire ?? 'Non spécifié' }}</p>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Code</label>
                            <p class="text-muted">{{ $stock->medicament->code ?? 'Non spécifié' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Détails du stock -->
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-boxes text-info fa-lg"></i>
                            </div>
                            <h3 class="fw-bold text-info">{{ $stock->quantite }}</h3>
                            <p class="text-muted mb-0">Quantité en stock</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-bell text-warning fa-lg"></i>
                            </div>
                            <h3 class="fw-bold text-warning">{{ $stock->seuil_alerte }}</h3>
                            <p class="text-muted mb-0">Seuil d'alerte</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-money-bill-wave text-success fa-lg"></i>
                            </div>
                            <h3 class="fw-bold text-success">{{ number_format($stock->prix_vente, 0, ',', ' ') }} FCFA</h3>
                            <p class="text-muted mb-0">Prix de vente</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Date d'expiration -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-calendar-alt me-2 text-danger"></i>Date d'Expiration
                    </h5>
                </div>
                <div class="card-body text-center">
                    @php
                        $daysUntilExpiration = $stock->joursAvantExpiration();
                        $expirationClass = $daysUntilExpiration < 0 ? 'text-danger' : ($daysUntilExpiration <= 30 ? 'text-warning' : 'text-success');
                    @endphp

                    <div class="mb-3">
                        <span class="fw-bold fs-4 {{ $expirationClass }}">
                            {{ $stock->date_expiration->format('d/m/Y') }}
                        </span>
                    </div>

                    @if($daysUntilExpiration < 0)
                        <div class="alert alert-danger mb-0">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            Ce médicament est expiré
                        </div>
                    @elseif($daysUntilExpiration <= 30)
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Expire dans {{ $daysUntilExpiration }} jour(s)
                        </div>
                    @else
                        <div class="alert alert-success mb-0">
                            <i class="fas fa-check-circle me-2"></i>
                            Expire dans {{ $daysUntilExpiration }} jour(s)
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-bolt me-2 text-warning"></i>Actions Rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('pharmacien.stocks.edit', $stock) }}" class="btn btn-outline-primary">
                            <i class="fas fa-edit me-1"></i>Modifier le stock
                        </a>

                        <form action="{{ route('pharmacien.stocks.destroy', $stock) }}" method="POST" class="d-grid"
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce stock ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-trash me-1"></i>Supprimer le stock
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Informations supplémentaires -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-history me-2 text-info"></i>Historique
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Date de création</label>
                        <p class="text-muted mb-0">{{ $stock->created_at->format('d/m/Y à H:i') }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Dernière modification</label>
                        <p class="text-muted mb-0">{{ $stock->updated_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
