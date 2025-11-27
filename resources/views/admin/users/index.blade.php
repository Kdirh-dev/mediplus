@extends('layouts.app')

@section('title', 'Gestion des Utilisateurs')

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-primary">Gestion des Utilisateurs</h1>
            <p class="text-muted mb-0">Administration de tous les utilisateurs du système</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouvel Utilisateur
            </a>
        </div>
    </div>

    <!-- Alertes -->
    @include('components.alert')

    <!-- Statistiques -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded p-3">
                                <i class="fas fa-users text-primary fa-lg"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $users->count() }}</h4>
                            <p class="text-muted mb-0 small">Total Utilisateurs</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded p-3">
                                <i class="fas fa-user-md text-success fa-lg"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $users->where('role', 'pharmacien')->count() }}</h4>
                            <p class="text-muted mb-0 small">Pharmaciens</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded p-3">
                                <i class="fas fa-user text-info fa-lg"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $users->where('role', 'client')->count() }}</h4>
                            <p class="text-muted mb-0 small">Clients</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded p-3">
                                <i class="fas fa-user-shield text-warning fa-lg"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-0 fw-bold">{{ $users->where('role', 'admin')->count() }}</h4>
                            <p class="text-muted mb-0 small">Administrateurs</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <!-- Filtres -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="role" class="form-label">Filtrer par rôle</label>
                    <select class="form-select" id="role">
                        <option value="">Tous les rôles</option>
                        <option value="admin">Administrateur</option>
                        <option value="pharmacien">Pharmacien</option>
                        <option value="client">Client</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="statut" class="form-label">Filtrer par statut</label>
                    <select class="form-select" id="statut">
                        <option value="">Tous les statuts</option>
                        <option value="actif">Actifs</option>
                        <option value="inactif">Inactifs</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="pharmacie" class="form-label">Filtrer par pharmacie</label>
                    <select class="form-select" id="pharmacie">
                        <option value="">Toutes les pharmacies</option>
                        @foreach($pharmacies as $pharmacie)
                            <option value="{{ $pharmacie->id }}">{{ $pharmacie->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="search" class="form-label">Rechercher</label>
                    <input type="text" class="form-control" id="search" placeholder="Nom ou email...">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="resetFilters">
                        <i class="fas fa-redo me-1"></i>Réinitialiser les filtres
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des utilisateurs -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0 fw-bold">
                <i class="fas fa-list me-2 text-primary"></i>Liste des Utilisateurs
            </h5>
        </div>
        <div class="card-body p-0">
            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0">Utilisateur</th>
                                <th class="border-0">Email</th>
                                <th class="border-0">Rôle</th>
                                <th class="border-0">Pharmacie</th>
                                <th class="border-0">Téléphone</th>
                                <th class="border-0">Date d'inscription</th>
                                <th class="border-0 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-user text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $user->name }}</div>
                                            <small class="text-muted">ID: {{ $user->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <small>{{ $user->email }}</small>
                                </td>
                                <td class="align-middle">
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
                                    <span class="badge bg-{{ $roleColors[$user->role] }}">
                                        <i class="fas fa-{{ $roleIcons[$user->role] }} me-1"></i>
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    @if($user->pharmacie)
                                        <span class="fw-semibold">{{ $user->pharmacie->nom }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <small>{{ $user->telephone ?? '-' }}</small>
                                </td>
                                <td class="align-middle">
                                    <small class="text-muted">{{ $user->created_at->format('d/m/Y') }}</small>
                                </td>
                                <td class="align-middle text-end">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun utilisateur</h5>
                    <p class="text-muted mb-4">Aucun utilisateur n'est enregistré dans le système.</p>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Créer le premier utilisateur
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    const statutSelect = document.getElementById('statut');
    const pharmacieSelect = document.getElementById('pharmacie');
    const searchInput = document.getElementById('search');
    const resetButton = document.getElementById('resetFilters');
    const userRows = document.querySelectorAll('tbody tr');

    function filterUsers() {
        const selectedRole = roleSelect.value;
        const selectedStatut = statutSelect.value;
        const selectedPharmacie = pharmacieSelect.value;
        const searchValue = searchInput.value.toLowerCase();

        userRows.forEach(row => {
            const roleCell = row.cells[2]; // 3ème colonne (Rôle)
            const statutCell = row.cells[6]; // 7ème colonne (Statut - à ajuster)
            const nomCell = row.cells[0]; // 1ère colonne (Nom)
            const emailCell = row.cells[1]; // 2ème colonne (Email)
            const pharmacieCell = row.cells[3]; // 4ème colonne (Pharmacie)

            const roleText = roleCell.textContent.toLowerCase();
            const statutText = statutCell.textContent.toLowerCase();
            const nomText = nomCell.textContent.toLowerCase();
            const emailText = emailCell.textContent.toLowerCase();
            const pharmacieText = pharmacieCell.textContent.toLowerCase();

            const matchesRole = !selectedRole || roleText.includes(selectedRole);
            const matchesStatut = !selectedStatut || statutText.includes(selectedStatut);
            const matchesPharmacie = !selectedPharmacie || pharmacieText.includes(selectedPharmacie);
            const matchesSearch = !searchValue ||
                                nomText.includes(searchValue) ||
                                emailText.includes(searchValue);

            if (matchesRole && matchesStatut && matchesPharmacie && matchesSearch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    roleSelect.addEventListener('change', filterUsers);
    statutSelect.addEventListener('change', filterUsers);
    pharmacieSelect.addEventListener('change', filterUsers);
    searchInput.addEventListener('input', filterUsers);

    resetButton.addEventListener('click', function() {
        roleSelect.value = '';
        statutSelect.value = '';
        pharmacieSelect.value = '';
        searchInput.value = '';
        filterUsers();
    });
});
</script>
@endpush
@endsection
