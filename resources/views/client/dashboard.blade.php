@extends('layouts.app')

@section('title', 'Mon Espace Client')

@section('content')
<div class="container-fluid py-4 client-dashboard">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">Mon Espace Client</h1>
            <p class="text-muted mb-0">Bienvenue, {{ auth()->user()->name }} !</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-info fs-6">Client</span>
        </div>
    </div>

    <!-- Alertes -->
    @include('components.alert')

    <!-- Statistiques Rapides -->
    <div class="row g-4 mb-5">
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="icon-circle-lg client-icon-reservations-mb-3">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4 class="fw-bold text-warning">{{ $reservations->where('statut', 'en_attente')->count() }}</h4>
                    <p class="text-muted mb-0">En Attente</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="icon-circle-lg status-icon-confirmed-mb-3">
                        <i class="fas fa-check"></i>
                    </div>
                    <h4 class="fw-bold text-success">{{ $reservations->where('statut', 'confirmee')->count() }}</h4>
                    <p class="text-muted mb-0">Confirmées</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="icon-circle-lg status-icon-completed-mb-3">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <h4 class="fw-bold text-info">{{ $reservations->where('statut', 'recuperee')->count() }}</h4>
                    <p class="text-muted mb-0">Récupérées</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="icon-circle-lg client-icon-mb-3">
                        <i class="fas fa-history"></i>
                    </div>
                    <h4 class="fw-bold text-secondary">{{ $reservations->count() }}</h4>
                    <p class="text-muted mb-0">Total</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Mes Réservations -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold">
                            <div class="icon-circle-sm client-icon-reservations-me-2">
                                <i class="fas fa-list-alt"></i>
                            </div>
                            Mes Réservations
                        </h5>
                        <a href="{{ route('client.pharmacies.index') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i>Nouvelle Réservation
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($reservations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">Médicament</th>
                                        <th class="border-0">Pharmacie</th>
                                        <th class="border-0">Quantité</th>
                                        <th class="border-0">Statut</th>
                                        <th class="border-0">Date</th>
                                        <th class="border-0">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reservations as $reservation)
                                    <tr>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="">
                                                    <i class="fas fa-pills"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $reservation->medicament->nom }}</div>
                                                    <small class="text-muted">{{ $reservation->medicament->forme_galenique }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="">
                                                    <i class="fas fa-clinic-medical"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $reservation->pharmacie->nom }}</div>
                                                    <small class="text-muted">{{ $reservation->pharmacie->ville }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge bg-primary rounded-pill">{{ $reservation->quantite }}</span>
                                        </td>
                                        <td class="align-middle">
                                            @if($reservation->statut === 'en_attente')
                                                <div class="icon-circle-sm status-icon-pending">
                                                    <i class="fas fa-clock"></i>
                                                </div>
                                            @elseif($reservation->statut === 'confirmee')
                                                <div class="icon-circle-sm status-icon-confirmed">
                                                    <i class="fas fa-check"></i>
                                                </div>
                                            @elseif($reservation->statut === 'annulee')
                                                <div class="">
                                                    <i class="fas fa-times"></i>
                                                </div>
                                            @else
                                                <div class="">
                                                    <i class="fas fa-check-double"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <small class="text-muted">{{ $reservation->created_at->format('d/m/Y H:i') }}</small>
                                        </td>
                                        <td class="align-middle">
                                            @if($reservation->statut === 'en_attente')
                                                <form action="{{ route('client.reservations.annuler', $reservation) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?')">
                                                        <i class="fas fa-times me-1"></i>Annuler
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted small">Aucune action</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="icon-circle-lg text-muted mb-3">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <h5 class="text-muted">Aucune réservation</h5>
                            <p class="text-muted mb-4">Vous n'avez pas encore effectué de réservation.</p>
                            <a href="{{ route('client.pharmacies.index') }}" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i>Trouver une Pharmacie
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Actions Rapides -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <div class="icon-circle-sm client-icon-me-2">
                            <i class="fas fa-bolt"></i>
                        </div>
                        Actions Rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('client.pharmacies.index') }}" class="btn btn-outline-primary w-100 h-100 py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="icon-circle-lg client-icon-pharmacies-mb-2">
                                        <i class="fas fa-clinic-medical"></i>
                                    </div>
                                    <span class="fw-semibold">Trouver une Pharmacie</span>
                                    <small class="text-muted mt-1">Rechercher par localisation</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('client.medicaments.index') }}" class="btn btn-outline-success w-100 h-100 py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="icon-circle-lg client-icon-medicaments-mb-2">
                                        <i class="fas fa-pills"></i>
                                    </div>
                                    <span class="fw-semibold">Chercher un Médicament</span>
                                    <small class="text-muted mt-1">Par nom ou catégorie</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('search') }}" class="btn btn-outline-info w-100 h-100 py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="icon-circle-lg client-icon-recherche-mb-2">
                                        <i class="fas fa-search"></i>
                                    </div>
                                    <span class="fw-semibold">Recherche Avancée</span>
                                    <small class="text-muted mt-1">Pharmacies et médicaments</small>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
