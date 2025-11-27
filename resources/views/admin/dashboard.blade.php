@extends('layouts.app')

@section('title', 'Tableau de Bord Admin')

@section('content')
<div class="container-fluid py-4 admin-dashboard">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">Tableau de Bord Administrateur</h1>
            <p class="text-muted mb-0">Vue d'ensemble du système MediPlus</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-primary fs-6">Admin</span>
        </div>
    </div>

    <!-- Alertes -->
    @include('components.alert')

    <!-- Cartes de Statistiques -->
    <div class="row g-4 mb-5">
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle admin-icon-pharmacies">
                            <i class="fas fa-clinic-medical"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $stats['total_pharmacies'] }}</h4>
                            <p class="text-muted mb-0 small">Pharmacies</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle admin-icon-users">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $stats['total_pharmaciens'] }}</h4>
                            <p class="text-muted mb-0 small">Pharmaciens</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle admin-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $stats['total_clients'] }}</h4>
                            <p class="text-muted mb-0 small">Clients</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle admin-icon-statistics">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $stats['ventes_du_jour'] }}</h4>
                            <p class="text-muted mb-0 small">Ventes Aujourd'hui</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle status-icon-pending">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $stats['reservations_en_attente'] }}</h4>
                            <p class="text-muted mb-0 small">Réservations en Attente</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle pharmacien-icon-garde">
                            <i class="fas fa-moon"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $stats['pharmacies_de_garde'] }}</h4>
                            <p class="text-muted mb-0 small">En Garde</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Réservations Récentes -->
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <div class="icon-circle-sm status-icon-pending-me-2">
                            <i class="fas fa-clock"></i>
                        </div>
                        Réservations Récentes
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($recentReservations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">Client</th>
                                        <th class="border-0">Médicament</th>
                                        <th class="border-0">Pharmacie</th>
                                        <th class="border-0">Statut</th>
                                        <th class="border-0">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentReservations as $reservation)
                                    <tr>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-circle-sm admin-icon-me-2">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $reservation->user->name }}</div>
                                                    <small class="text-muted">{{ $reservation->user->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-circle-sm medicament-icon-me-2">
                                                    <i class="fas fa-pills"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-semibold">{{ $reservation->medicament->nom }}</span>
                                                    <br>
                                                    <small class="text-muted">Qte: {{ $reservation->quantite }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-circle-sm admin-icon-pharmacies-me-2">
                                                    <i class="fas fa-clinic-medical"></i>
                                                </div>
                                                <div>
                                                    <small class="fw-semibold">{{ $reservation->pharmacie->nom }}</small>
                                                <br>
                                                    <small class="text-muted">{{ $reservation->pharmacie->ville }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            @if($reservation->statut === 'en_attente')
                                                <div class="icon-circle-sm status-icon-pending-me-2">
                                                    <i class="fas fa-clock"></i>
                                                </div>
                                            @elseif($reservation->statut === 'confirmee')
                                                <div class="icon-circle-sm status-icon-confirmed-me-2">
                                                    <i class="fas fa-check"></i>
                                                </div>
                                            @elseif($reservation->statut === 'annulee')
                                                <div class="icon-circle-sm status-icon-cancelled-me-2">
                                                    <i class="fas fa-times"></i>
                                                </div>
                                            @else
                                                <div class="icon-circle-sm status-icon-completed-me-2">
                                                    <i class="fas fa-check-double"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <small class="text-muted">{{ $reservation->created_at->format('d/m/Y H:i') }}</small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="icon-circle-lg text-muted-mb-3">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <p class="text-muted">Aucune réservation récente</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Ventes Récentes -->
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <div class="icon-circle-sm admin-icon-statistics-me-2">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        Ventes Récentes
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($recentVentes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">N° Vente</th>
                                        <th class="border-0">Pharmacie</th>
                                        <th class="border-0">Montant</th>
                                        <th class="border-0">Paiement</th>
                                        <th class="border-0">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentVentes as $vente)
                                    <tr>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-circle-sm admin-icon-statistics">
                                                    <i class="fas fa-receipt"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-semibold text-primary">{{ $vente->numero_vente }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-circle-sm admin-icon-pharmacies">
                                                    <i class="fas fa-clinic-medical"></i>
                                                </div>
                                                <div>
                                                    <small class="fw-semibold">{{ $vente->pharmacie->nom }}</small>
                                                    <br>
                                                    <small class="text-muted">{{ $vente->pharmacie->ville }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span class="fw-bold text-success">{{ number_format($vente->montant_total, 0, ',', ' ') }} FCFA</span>
                                        </td>
                                        <td class="align-middle">
                                            @if($vente->mode_paiement === 'especes')
                                                <div class="icon-circle-sm bg-secondary">
                                                    <i class="fas fa-money-bill"></i>
                                                </div>
                                            @elseif($vente->mode_paiement === 'mobile_money')
                                                <div class="icon-circle-sm bg-primary">
                                                    <i class="fas fa-mobile-alt"></i>
                                                </div>
                                            @else
                                                <div class="icon-circle-sm bg-info">
                                                    <i class="fas fa-credit-card"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <small class="text-muted">{{ $vente->created_at->format('d/m/Y H:i') }}</small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="icon-circle-lg text-muted mb-3">
                                <i class="fas fa-receipt"></i>
                            </div>
                            <p class="text-muted">Aucune vente récente</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
