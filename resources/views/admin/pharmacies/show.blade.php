@extends('layouts.app')

@section('title', 'Détails de la Pharmacie')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-8">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 fw-bold text-primary">Détails de la Pharmacie</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.pharmacies.index') }}">Pharmacies</a></li>
                            <li class="breadcrumb-item active">{{ $pharmacie->nom }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.pharmacies.edit', $pharmacie) }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-1"></i>Modifier
                    </a>
                    <a href="{{ route('admin.pharmacies.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Retour
                    </a>
                </div>
            </div>

            <!-- Carte informations principales -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Informations Générales
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-clinic-medical text-primary fa-lg"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">{{ $pharmacie->nom }}</h4>
                                    <span class="badge bg-{{ $pharmacie->est_actif ? 'success' : 'secondary' }}">
                                        {{ $pharmacie->est_actif ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-map-marker-alt text-info fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Localisation</h6>
                                    <p class="mb-0">{{ $pharmacie->ville }}, {{ $pharmacie->quartier }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Adresse complète</label>
                            <p class="text-muted">{{ $pharmacie->adresse }}</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Horaires d'ouverture</label>
                            <p class="text-muted">
                                {{ $pharmacie->heure_ouverture->format('H:i') }} - {{ $pharmacie->heure_fermeture->format('H:i') }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Téléphone</label>
                            <p class="text-muted">
                                <i class="fas fa-phone me-1 text-muted"></i>
                                {{ $pharmacie->telephone }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <p class="text-muted">
                                <i class="fas fa-envelope me-1 text-muted"></i>
                                {{ $pharmacie->email }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-user-md text-primary fa-lg"></i>
                            </div>
                            <h3 class="fw-bold text-primary">{{ $pharmacie->users->where('role', 'pharmacien')->count() }}</h3>
                            <p class="text-muted mb-0">Pharmaciens</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-pills text-success fa-lg"></i>
                            </div>
                            <h3 class="fw-bold text-success">{{ $pharmacie->stocks_disponibles }}</h3>
                            <p class="text-muted mb-0">Stocks Disponibles</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-calendar-check text-warning fa-lg"></i>
                            </div>
                            <h3 class="fw-bold text-warning">{{ $pharmacie->reservations->count() }}</h3>
                            <p class="text-muted mb-0">Réservations</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Statut de garde -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-moon me-2 text-warning"></i>Statut de Garde
                    </h5>
                </div>
                <div class="card-body text-center">
                    @php
                        $gardeActuelle = $pharmacie->gardes->where('est_active', true)
                            ->where('date_debut', '<=', now())
                            ->where('date_fin', '>=', now())
                            ->first();
                    @endphp

                    @if($gardeActuelle)
                        <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-moon text-danger fa-2x"></i>
                        </div>
                        <h5 class="text-danger fw-bold">En Garde Actuelle</h5>
                        <p class="text-muted mb-2">
                            Du {{ $gardeActuelle->date_debut->format('d/m/Y') }}
                            au {{ $gardeActuelle->date_fin->format('d/m/Y') }}
                        </p>
                    @else
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-sun text-success fa-2x"></i>
                        </div>
                        <h5 class="text-success fw-bold">Pas de Garde</h5>
                        <p class="text-muted">Aucune garde programmée actuellement</p>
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
                        <form action="{{ route('admin.pharmacies.toggle-status', $pharmacie) }}" method="POST" class="d-grid">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-{{ $pharmacie->est_actif ? 'warning' : 'success' }}">
                                <i class="fas {{ $pharmacie->est_actif ? 'fa-pause' : 'fa-play' }} me-1"></i>
                                {{ $pharmacie->est_actif ? 'Désactiver' : 'Activer' }} la Pharmacie
                            </button>
                        </form>

                        <a href="#" class="btn btn-outline-info">
                            <i class="fas fa-eye me-1"></i>Voir les Stocks
                        </a>

                        <a href="#" class="btn btn-outline-primary">
                            <i class="fas fa-users me-1"></i>Gérer les Pharmaciens
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des pharmaciens -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-user-md me-2 text-primary"></i>Pharmaciens Associés
                        </h5>
                        <span class="badge bg-primary">{{ $pharmacie->users->where('role', 'pharmacien')->count() }}</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($pharmacie->users->where('role', 'pharmacien')->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Téléphone</th>
                                        <th>Statut</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pharmacie->users->where('role', 'pharmacien') as $pharmacien)
                                    <tr>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                                    <i class="fas fa-user text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $pharmacien->name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">{{ $pharmacien->email }}</td>
                                        <td class="align-middle">{{ $pharmacien->telephone ?? 'Non renseigné' }}</td>
                                        <td class="align-middle">
                                            <span class="badge bg-{{ $pharmacien->is_active ? 'success' : 'secondary' }}">
                                                {{ $pharmacien->is_active ? 'Actif' : 'Inactif' }}
                                            </span>
                                        </td>
                                        <td class="align-middle text-end">
                                            <a href="#" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-user-md fa-2x text-muted mb-3"></i>
                            <h6 class="text-muted">Aucun pharmacien associé</h6>
                            <p class="text-muted mb-0">Aucun pharmacien n'est actuellement assigné à cette pharmacie.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
