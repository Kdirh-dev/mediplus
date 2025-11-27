@extends('layouts.app')

@section('title', 'Détails de l\'Utilisateur')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-8">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 fw-bold text-primary">Détails de l'Utilisateur</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Utilisateurs</a></li>
                            <li class="breadcrumb-item active">{{ $user->name }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-1"></i>Modifier
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Retour
                    </a>
                </div>
            </div>

            <!-- Carte informations utilisateur -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-user me-2 text-primary"></i>Informations Personnelles
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 80px; height: 80px;">
                                    <i class="fas fa-user text-primary fa-2x"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1">{{ $user->name }}</h3>
                                    <div class="d-flex gap-2 align-items-center">
                                        @php
                                            $roleColors = [
                                                'admin' => 'warning',
                                                'pharmacien' => 'success',
                                                'client' => 'info'
                                            ];
                                            $roleIcons = [
                                                'admin' => 'user-shield',
                                                'pharmacien' => 'user-md',
                                                'client' => 'user'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $roleColors[$user->role] }} fs-6">
                                            <i class="fas fa-{{ $roleIcons[$user->role] }} me-1"></i>
                                            {{ ucfirst($user->role) }}
                                        </span>
                                        <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                                            {{ $user->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <p class="text-muted">
                                <i class="fas fa-envelope me-1 text-muted"></i>
                                {{ $user->email }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Téléphone</label>
                            <p class="text-muted">
                                <i class="fas fa-phone me-1 text-muted"></i>
                                {{ $user->telephone ?? 'Non renseigné' }}
                            </p>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Adresse</label>
                            <p class="text-muted">
                                <i class="fas fa-map-marker-alt me-1 text-muted"></i>
                                {{ $user->adresse ?? 'Non renseignée' }}
                            </p>
                        </div>

                        @if($user->pharmacie)
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pharmacie assignée</label>
                            <div class="d-flex align-items-center mt-1">
                                <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="fas fa-clinic-medical text-success"></i>
                                </div>
                                <div>
                                    <a href="{{ route('admin.pharmacies.show', $user->pharmacie) }}" class="fw-semibold text-decoration-none">
                                        {{ $user->pharmacie->nom }}
                                    </a>
                                    <br>
                                    <small class="text-muted">{{ $user->pharmacie->ville }}, {{ $user->pharmacie->quartier }}</small>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date d'inscription</label>
                            <p class="text-muted">
                                <i class="fas fa-calendar me-1 text-muted"></i>
                                {{ $user->created_at->format('d/m/Y à H:i') }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Dernière mise à jour</label>
                            <p class="text-muted">
                                <i class="fas fa-clock me-1 text-muted"></i>
                                {{ $user->updated_at->format('d/m/Y à H:i') }}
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
                            <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-calendar-check text-info fa-lg"></i>
                            </div>
                            <h3 class="fw-bold text-info">{{ $user->reservations->count() }}</h3>
                            <p class="text-muted mb-0">Réservations</p>
                        </div>
                    </div>
                </div>

                @if($user->isPharmacien())
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-cash-register text-warning fa-lg"></i>
                            </div>
                            <h3 class="fw-bold text-warning">{{ $user->ventes->count() }}</h3>
                            <p class="text-muted mb-0">Ventes</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Actions rapides -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-bolt me-2 text-warning"></i>Actions Rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" class="d-grid">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-{{ $user->is_active ? 'warning' : 'success' }}">
                                    <i class="fas {{ $user->is_active ? 'fa-pause' : 'fa-play' }} me-1"></i>
                                    {{ $user->is_active ? 'Désactiver' : 'Activer' }} l'utilisateur
                                </button>
                            </form>

                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-grid" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fas fa-trash me-1"></i>Supprimer l'utilisateur
                                </button>
                            </form>
                        @else
                            <button class="btn btn-outline-secondary" disabled>
                                <i class="fas fa-info-circle me-1"></i>Actions non disponibles
                            </button>
                            <small class="text-muted text-center">Vous ne pouvez pas modifier votre propre compte</small>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Informations de connexion -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-shield-alt me-2 text-info"></i>Sécurité
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Statut du compte</label>
                        <div>
                            <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                                {{ $user->is_active ? 'Compte actif' : 'Compte désactivé' }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email vérifié</label>
                        <div>
                            <span class="badge bg-{{ $user->email_verified_at ? 'success' : 'warning' }}">
                                {{ $user->email_verified_at ? 'Vérifié' : 'Non vérifié' }}
                            </span>
                        </div>
                    </div>

                    @if($user->email_verified_at)
                    <div>
                        <label class="form-label fw-semibold">Date de vérification</label>
                        <p class="text-muted mb-0">{{ $user->email_verified_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Historique des réservations -->
    @if($user->reservations->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-history me-2 text-primary"></i>Historique des Réservations
                        </h5>
                        <span class="badge bg-primary">{{ $user->reservations->count() }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Médicament</th>
                                    <th>Pharmacie</th>
                                    <th>Quantité</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->reservations->sortByDesc('created_at') as $reservation)
                                <tr>
                                    <td class="align-middle">
                                        <div class="fw-semibold">{{ $reservation->medicament->nom }}</div>
                                        <small class="text-muted">{{ $reservation->medicament->forme_galenique }}</small>
                                    </td>
                                    <td class="align-middle">
                                        <div class="fw-semibold">{{ $reservation->pharmacie->nom }}</div>
                                        <small class="text-muted">{{ $reservation->pharmacie->ville }}</small>
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge bg-primary">{{ $reservation->quantite }}</span>
                                    </td>
                                    <td class="align-middle">
                                        @php
                                            $statusColors = [
                                                'en_attente' => 'warning',
                                                'confirmee' => 'success',
                                                'annulee' => 'danger',
                                                'recuperee' => 'info'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$reservation->statut] }}">
                                            {{ ucfirst($reservation->statut) }}
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <small class="text-muted">{{ $reservation->created_at->format('d/m/Y H:i') }}</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
