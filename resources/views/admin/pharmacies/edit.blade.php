@extends('layouts.app')

@section('title', 'Modifier la Pharmacie')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-edit me-2 text-primary"></i>Modifier la Pharmacie
                        </h5>
                        <a href="{{ route('admin.pharmacies.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.pharmacies.update', $pharmacie) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nom" class="form-label">Nom de la pharmacie <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                       id="nom" name="nom" value="{{ old('nom', $pharmacie->nom) }}" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email', $pharmacie->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="adresse" class="form-label">Adresse <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('adresse') is-invalid @enderror"
                                       id="adresse" name="adresse" value="{{ old('adresse', $pharmacie->adresse) }}" required>
                                @error('adresse')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="ville" class="form-label">Ville <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('ville') is-invalid @enderror"
                                       id="ville" name="ville" value="{{ old('ville', $pharmacie->ville) }}" required>
                                @error('ville')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="quartier" class="form-label">Quartier <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('quartier') is-invalid @enderror"
                                       id="quartier" name="quartier" value="{{ old('quartier', $pharmacie->quartier) }}" required>
                                @error('quartier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="telephone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('telephone') is-invalid @enderror"
                                       id="telephone" name="telephone" value="{{ old('telephone', $pharmacie->telephone) }}" required>
                                @error('telephone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="heure_ouverture" class="form-label">Heure d'ouverture <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('heure_ouverture') is-invalid @enderror"
                                       id="heure_ouverture" name="heure_ouverture"
                                       value="{{ old('heure_ouverture', $pharmacie->heure_ouverture->format('H:i')) }}" required>
                                @error('heure_ouverture')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="heure_fermeture" class="form-label">Heure de fermeture <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('heure_fermeture') is-invalid @enderror"
                                       id="heure_fermeture" name="heure_fermeture"
                                       value="{{ old('heure_fermeture', $pharmacie->heure_fermeture->format('H:i')) }}" required>
                                @error('heure_fermeture')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="est_actif" name="est_actif"
                                           value="1" {{ old('est_actif', $pharmacie->est_actif) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="est_actif">
                                        Pharmacie active
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.pharmacies.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
