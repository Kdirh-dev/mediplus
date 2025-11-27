@extends('layouts.app')

@section('title', 'Mes Réservations')

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">Mes Réservations</h1>
            <p class="text-muted mb-0">Historique et suivi de vos réservations</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('client.pharmacies.index') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouvelle Réservation
            </a>
        </div>
    </div>

    <!-- Alertes -->
    @include('components.alert')

    <!-- Statistiques -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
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
        <div class="col-md-3 col-sm-6">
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
        <div class="col-md-3 col-sm-6">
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
        <div class="col-md-3 col-sm-6">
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

    <!-- Liste des réservations -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0 fw-bold">
                <i class="fas fa-list-alt me-2 text-primary"></i>Liste de mes Réservations
            </h5>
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
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-pills text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $reservation->medicament->nom }}</div>
                                            <small class="text-muted">{{ $reservation->medicament->forme_galenique }}</small>
                                            @if($reservation->medicament->dosage)
                                                <br>
                                                <small class="text-muted">{{ $reservation->medicament->dosage }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <div class="fw-semibold">{{ $reservation->pharmacie->nom }}</div>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        {{ $reservation->pharmacie->ville }}
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-phone me-1"></i>
                                        {{ $reservation->pharmacie->telephone }}
                                    </small>
                                </td>
                                <td class="align-middle">
                                    <span class="badge bg-primary rounded-pill fs-6">{{ $reservation->quantite }}</span>
                                </td>
                                <td class="align-middle">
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
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune réservation</h5>
                    <p class="text-muted mb-4">Vous n'avez pas encore effectué de réservation.</p>
                    <a href="{{ route('client.pharmacies.index') }}" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i>Trouver une Pharmacie
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Informations importantes -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-info-circle me-2 text-info"></i>Informations importantes
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-clock text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold">Réservation en attente</h6>
                                    <p class="text-muted mb-0 small">Votre réservation est en cours de traitement par la pharmacie. Vous pouvez l'annuler à tout moment.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-check text-success"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold">Réservation confirmée</h6>
                                    <p class="text-muted mb-0 small">La pharmacie a confirmé votre réservation. Rendez-vous pour récupérer vos médicaments.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
