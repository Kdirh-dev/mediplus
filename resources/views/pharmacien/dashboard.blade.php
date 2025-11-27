@extends('layouts.app')

@section('title', 'Tableau de Bord Pharmacien')

@section('content')
<div class="container-fluid py-4 pharmacien-dashboard">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">Tableau de Bord Pharmacien</h1>
            <p class="text-muted mb-0">{{ auth()->user()->pharmacie->nom }} - {{ auth()->user()->pharmacie->ville }}</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-success fs-6">Pharmacien</span>
            <span class="badge bg-secondary fs-6">{{ date('d/m/Y') }}</span>
        </div>
    </div>

    <!-- Alertes -->
    @include('components.alert')

    <!-- Cartes de Statistiques -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle pharmacien-icon-alert">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $stats['stocks_alerte'] }}</h4>
                            <p class="text-muted mb-0 small">Stocks en Alerte</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle pharmacien-icon-ventes">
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
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle pharmacien-icon-reservations">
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
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle pharmacien-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ number_format($stats['chiffre_affaires_jour'], 0, ',', ' ') }} FCFA</h4>
                            <p class="text-muted mb-0 small">Chiffre d'Affaires</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Stocks en Alerte -->
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold">
                            <div class="">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            Stocks en Alerte
                        </h5>
                        <a href="{{ route('pharmacien.stocks.index') }}" class="btn btn-sm btn-outline-primary">
                            Voir tous
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($stocksAlerte->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">Médicament</th>
                                        <th class="border-0">Quantité</th>
                                        <th class="border-0">Seuil</th>
                                        <th class="border-0">Prix</th>
                                        <th class="border-0">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stocksAlerte as $stock)
                                    <tr>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="">
                                                    <i class="fas fa-pills"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $stock->medicament->nom }}</div>
                                                    <small class="text-muted">{{ $stock->medicament->forme_galenique }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span class="fw-bold text-danger">{{ $stock->quantite }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="text-muted">{{ $stock->seuil_alerte }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="fw-semibold">{{ number_format($stock->prix_vente, 0, ',', ' ') }} FCFA</span>
                                        </td>
                                        <td class="align-middle">
                                            <a href="{{ route('pharmacien.stocks.edit', $stock) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit me-1"></i>Modifier
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="icon-circle-lg stock-icon-normal mb-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <p class="text-muted">Aucun stock en alerte</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Réservations Récentes -->
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold">
                            <div class="">
                                <i class="fas fa-clock"></i>
                            </div>
                            Réservations Récentes
                        </h5>
                        <span class="badge bg-warning">{{ $reservationsRecentes->count() }}</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($reservationsRecentes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">Client</th>
                                        <th class="border-0">Médicament</th>
                                        <th class="border-0">Quantité</th>
                                        <th class="border-0">Statut</th>
                                        <th class="border-0">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reservationsRecentes as $reservation)
                                    <tr>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $reservation->user->name }}</div>
                                                    <small class="text-muted">{{ $reservation->user->telephone }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="">
                                                    <i class="fas fa-pills"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-semibold">{{ $reservation->medicament->nom }}</span>
                                                    <br>
                                                    <small class="text-muted">{{ $reservation->medicament->forme_galenique }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge bg-primary">{{ $reservation->quantite }}</span>
                                        </td>
                                        <td class="align-middle">
                                            @if($reservation->statut === 'en_attente')
                                                <div class="">
                                                    <i class="fas fa-clock"></i>
                                                </div>
                                            @elseif($reservation->statut === 'confirmee')
                                                <div class="">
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
                                            <small class="text-muted">{{ $reservation->created_at->format('d/m H:i') }}</small>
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
                            <p class="text-muted">Aucune réservation récente</p>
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
                        <div class="">
                            <i class="fas fa-bolt"></i>
                        </div>
                        Actions Rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ route('pharmacien.stocks.index') }}" class="btn btn-outline-primary w-100 h-100 py-3">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="">
                                        <i class="fas fa-boxes"></i>
                                    </div>
                                    <span class="fw-semibold">Gérer les Stocks</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="#" class="btn btn-outline-success w-100 h-100 py-3">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="">
                                        <i class="fas fa-cash-register"></i>
                                    </div>
                                    <span class="fw-semibold">Nouvelle Vente</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="#" class="btn btn-outline-warning w-100 h-100 py-3">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="">
                                        <i class="fas fa-clipboard-list"></i>
                                    </div>
                                    <span class="fw-semibold">Réservations</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="#" class="btn btn-outline-info w-100 h-100 py-3">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="">
                                        <i class="fas fa-moon"></i>
                                    </div>
                                    <span class="fw-semibold">Garde</span>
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
