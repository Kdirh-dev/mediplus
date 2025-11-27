@extends('layouts.app')

@section('title', 'Modifier l\'Utilisateur')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-edit me-2 text-primary"></i>Modifier l'Utilisateur
                        </h5>
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <!-- Informations personnelles -->
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-user me-2"></i>Informations Personnelles
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <label for="name" class="form-label">Nom complet <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="telephone" class="form-label">Téléphone</label>
                                <input type="text" class="form-control @error('telephone') is-invalid @enderror"
                                       id="telephone" name="telephone" value="{{ old('telephone', $user->telephone) }}">
                                @error('telephone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="role" class="form-label">Rôle <span class="text-danger">*</span></label>
                                <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                                    <option value="">Sélectionner un rôle</option>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrateur</option>
                                    <option value="pharmacien" {{ old('role', $user->role) == 'pharmacien' ? 'selected' : '' }}>Pharmacien</option>
                                    <option value="client" {{ old('role', $user->role) == 'client' ? 'selected' : '' }}>Client</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="adresse" class="form-label">Adresse</label>
                                <textarea class="form-control @error('adresse') is-invalid @enderror"
                                          id="adresse" name="adresse" rows="2">{{ old('adresse', $user->adresse) }}</textarea>
                                @error('adresse')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Pharmacie assignée (seulement pour les pharmaciens) -->
                            <div class="col-12" id="pharmacie-field" style="display: {{ old('role', $user->role) == 'pharmacien' ? 'block' : 'none' }};">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-clinic-medical me-2"></i>Assignation à une Pharmacie
                                </h6>

                                <div class="col-md-8">
                                    <label for="pharmacie_id" class="form-label">Pharmacie assignée <span class="text-danger">*</span></label>
                                    <select class="form-select @error('pharmacie_id') is-invalid @enderror" id="pharmacie_id" name="pharmacie_id">
                                        <option value="">Sélectionner une pharmacie</option>
                                        @foreach($pharmacies as $pharmacie)
                                            <option value="{{ $pharmacie->id }}"
                                                {{ old('pharmacie_id', $user->pharmacie_id) == $pharmacie->id ? 'selected' : '' }}>
                                                {{ $pharmacie->nom }} - {{ $pharmacie->ville }}, {{ $pharmacie->quartier }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('pharmacie_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        Les pharmaciens doivent être associés à une pharmacie active.
                                    </div>
                                </div>
                            </div>

                            <!-- Statut du compte -->
                            <div class="col-12">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-cog me-2"></i>Paramètres du Compte
                                </h6>

                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                           value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="is_active">
                                        Compte actif
                                    </label>
                                    <div class="form-text">
                                        Un compte inactif ne peut pas se connecter au système.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Section changement de mot de passe -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-key me-2 text-warning"></i>Changer le Mot de Passe
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.users.update-password', $user) }}" method="POST" id="passwordForm">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="new_password" class="form-label">Nouveau mot de passe</label>
                                <input type="password" class="form-control @error('new_password') is-invalid @enderror"
                                       id="new_password" name="new_password">
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="new_password_confirmation" class="form-label">Confirmer le mot de passe</label>
                                <input type="password" class="form-control"
                                       id="new_password_confirmation" name="new_password_confirmation">
                            </div>

                            <div class="col-12">
                                <div class="form-text">
                                    Laissez vide pour ne pas modifier le mot de passe. Le mot de passe doit contenir au moins 8 caractères.
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-key me-1"></i>Changer le mot de passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    const pharmacieField = document.getElementById('pharmacie-field');
    const pharmacieSelect = document.getElementById('pharmacie_id');

    // Afficher/masquer le champ pharmacie en fonction du rôle
    function togglePharmacieField() {
        if (roleSelect.value === 'pharmacien') {
            pharmacieField.style.display = 'block';
            pharmacieSelect.required = true;
        } else {
            pharmacieField.style.display = 'none';
            pharmacieSelect.required = false;
            pharmacieSelect.value = '';
        }
    }

    roleSelect.addEventListener('change', togglePharmacieField);

    // Validation pour empêcher l'envoi du formulaire de mot de passe si vide
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        const newPassword = document.getElementById('new_password').value;
        const confirmPassword = document.getElementById('new_password_confirmation').value;

        if (newPassword === '' && confirmPassword === '') {
            e.preventDefault();
            return;
        }

        if (newPassword !== confirmPassword) {
            e.preventDefault();
            alert('Les mots de passe ne correspondent pas.');
            return;
        }

        if (newPassword.length > 0 && newPassword.length < 8) {
            e.preventDefault();
            alert('Le mot de passe doit contenir au moins 8 caractères.');
            return;
        }
    });
});
</script>
@endpush
