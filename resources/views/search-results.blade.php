@extends('layouts.app')

@section('title', 'Résultats de recherche')

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">Résultats de recherche</h1>
            <p class="text-muted mb-0">Recherche: "{{ $search }}"</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('welcome') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <!-- Résultats -->
    <div class="row">
        <!-- Médicaments -->
        @if($medicaments->count() > 0)
        <div class="col-12 mb-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-pills me-2 text-primary"></i>
                        Médicaments ({{ $medicaments->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($medicaments as $medicament)
                        <div class="col-md-6 col-lg-4">
                            <div class="card border-0 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-start mb-3">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="fas fa-pills text-primary"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold mb-1">{{ $medicament->nom }}</h6>
                                            <p class="text-muted small mb-1">
                                                {{ $medicament->forme_galenique }}
                                                @if($medicament->dosage)
                                                    • {{ $medicament->dosage }}
                                                @endif
                                            </p>
                                            <span class="badge bg-secondary">{{ $medicament->category->nom }}</span>
                                        </div>
                                    </div>

                                    @if($medicament->stocks->count() > 0)
                                    <div class="mb-3">
                                        <small class="text-muted">Disponible dans {{ $medicament->stocks->where('quantite', '>', 0)->count() }} pharmacies</small>
                                    </div>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            @if($medicament->est_prescription)
                                                <i class="fas fa-exclamation-triangle text-warning me-1"></i>Sur ordonnance
                                            @else
                                                <i class="fas fa-check text-success me-1"></i>Sans ordonnance
                                            @endif
                                        </small>
                                        <a href="{{ route('client.medicaments.show', $medicament) }}" class="btn btn-sm btn-outline-primary">
                                            Voir détails
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Pharmacies -->
        @if($pharmacies->count() > 0)
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-clinic-medical me-2 text-primary"></i>
                        Pharmacies ({{ $pharmacies->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($pharmacies as $pharmacie)
                        <div class="col-md-6 col-lg-4">
                            <div class="card border-0 h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="fw-bold mb-0">{{ $pharmacie->nom }}</h6>
                                        @if($pharmacie->gardes->where('est_active', true)->where('date_debut', '<=', now())->where('date_fin', '>=', now())->count() > 0)
                                            <span class="badge bg-danger small">De Garde</span>
                                        @endif
                                    </div>

                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        {{ $pharmacie->adresse }}, {{ $pharmacie->ville }}
                                    </p>

                                    <p class="text-muted small mb-3">
                                        <i class="fas fa-phone me-1"></i>
                                        {{ $pharmacie->telephone }}
                                    </p>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            {{ $pharmacie->stocks->where('quantite', '>', 0)->count() }} médicaments
                                        </small>
                                        <a href="{{ route('client.pharmacies.show', $pharmacie) }}" class="btn btn-sm btn-outline-primary">
                                            Voir détails
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Aucun résultat -->
        @if($medicaments->count() === 0 && $pharmacies->count() === 0)
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucun résultat trouvé</h5>
                <p class="text-muted mb-4">Aucun médicament ou pharmacie ne correspond à votre recherche "{{ $search }}".</p>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="{{ route('client.pharmacies.index') }}" class="btn btn-primary">
                        <i class="fas fa-clinic-medical me-1"></i>Voir toutes les pharmacies
                    </a>
                    <a href="{{ route('client.medicaments.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-pills me-1"></i>Voir tous les médicaments
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
