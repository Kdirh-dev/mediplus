@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

<!-- Hero Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Bienvenue sur MediPlus</h1>
                <p class="lead mb-4">Votre application de gestion et réservation pour pharmacies au Togo. Trouvez facilement vos médicaments et réservez-les en ligne.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('client.pharmacies.index') }}" class="btn btn-light btn-lg px-4">
                        <div class="">
                            <i class="fas fa-search"></i>
                        </div>
                        Trouver une Pharmacie
                    </a>
                    <a href="{{ route('client.medicaments.index') }}" class="btn btn-outline-light btn-lg px-4">
                        <div class="">
                            <i class="fas fa-pills"></i>
                        </div>
                        Chercher un Médicament
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="icon-circle-lg feature-icon">
                    <i class="fas fa-clinic-medical"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="fw-bold mb-3">Nos Services</h2>
                <p class="text-muted">Découvrez comment MediPlus révolutionne l'accès aux soins pharmaceutiques</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="icon-circle-lg feature-icon mb-3">
                        <i class="fas fa-search-location"></i>
                    </div>
                    <h5 class="fw-bold">Pharmacies de Garde</h5>
                    <p class="text-muted">Trouvez rapidement les pharmacies de garde près de chez vous, disponibles 24h/24.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="icon-circle-lg feature-icon mb-3">
                        <i class="fas fa-pills"></i>
                    </div>
                    <h5 class="fw-bold">Réservation en Ligne</h5>
                    <p class="text-muted">Réservez vos médicaments en ligne et évitez les déplacements inutiles.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="icon-circle-lg feature-icon mb-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5 class="fw-bold">Gestion Simplifiée</h5>
                    <p class="text-muted">Outils complets pour la gestion des stocks, ventes et réservations des pharmacies.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pharmacies de Garde Section -->
@if($pharmaciesDeGarde->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="fw-bold">
                    <div class="icon-circle-sm pharmacien-icon-garde me-2">
                        <i class="fas fa-moon"></i>
                    </div>
                    Pharmacies de Garde
                </h3>
                <p class="text-muted">Pharmacies disponibles actuellement</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($pharmaciesDeGarde as $pharmacie)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="card-title fw-bold">{{ $pharmacie->nom }}</h5>
                            <div class="icon-circle-sm pharmacien-icon-garde">
                                <i class="fas fa-moon"></i>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <div class="icon-circle-sm client-icon-pharmacies me-2">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <p class="text-muted mb-0">{{ $pharmacie->adresse }}, {{ $pharmacie->ville }}</p>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-circle-sm client-icon me-2">
                                <i class="fas fa-phone"></i>
                            </div>
                            <p class="text-muted mb-0">{{ $pharmacie->telephone }}</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <div class="icon-circle-sm status-icon-pending me-1">
                                    <i class="fas fa-clock"></i>
                                </div>
                                {{ $pharmacie->heure_ouverture->format('H:i') }} - {{ $pharmacie->heure_fermeture->format('H:i') }}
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
</section>
@endif

<!-- Médicaments Populaires Section -->
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="fw-bold">
                    <div class="">
                        <i class="fas fa-pills"></i>
                    </div>
                    Médicaments Populaires
                </h3>
                <p class="text-muted">Médicaments fréquemment recherchés</p>
            </div>
        </div>
        <div class="row g-3">
            @foreach($medicamentsPopulaires as $medicament)
            <div class="col-6 col-md-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center bg-primary bg-opacity-10">
                        <div class="">
                            <i class="fas fa-pills"></i>
                        </div>
                        <h6 class="fw-bold">{{ $medicament->nom }}</h6>
                        <small class="text-muted">{{ $medicament->forme_galenique }}</small>
                        @if($medicament->est_prescription)
                            <div class="mt-2">
                                 <span class="badge bg-warning text-dark">Prescription</span>
                             </div>
                        @else
                             <div class="mt-2">
                                <span class="badge bg-success">Libre</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .card:hover {
        transform: translateY(-2px);
        transition: transform 0.2s ease-in-out;
    }
</style>
@endpush
