@extends('layouts.app')

@section('title', 'Pharmacie Désactivée')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <div class="bg-secondary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                            <i class="fas fa-store-slash fa-3x text-secondary"></i>
                        </div>
                    </div>

                    <h2 class="h3 fw-bold text-secondary mb-3">Pharmacie Temporairement Indisponible</h2>

                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body">
                            <h4 class="fw-bold mb-2">{{ $pharmacie->nom }}</h4>
                            <p class="text-muted mb-1">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                {{ $pharmacie->adresse }}, {{ $pharmacie->ville }}
                            </p>
                            <p class="text-muted mb-0">
                                <i class="fas fa-phone me-2"></i>
                                {{ $pharmacie->telephone }}
                            </p>
                        </div>
                    </div>

                    <p class="text-muted mb-4">
                        Cette pharmacie est temporairement désactivée et ne peut pas recevoir de nouvelles réservations pour le moment.
                    </p>

                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('client.pharmacies.index') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left me-2"></i>Voir les autres pharmacies
                        </a>
                        <a href="{{ route('client.dashboard') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>Retour au dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
