@extends('layouts.app')

@section('title', 'Réserver un médicament')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Réserver {{ $medicament->nom }}
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Pharmacie</h5>
                            <p class="mb-1"><strong>{{ $pharmacie->nom }}</strong></p>
                            <p class="mb-1">{{ $pharmacie->adresse }}</p>
                            <p class="mb-0">{{ $pharmacie->telephone }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Médicament</h5>
                            <p class="mb-1"><strong>{{ $medicament->nom }}</strong></p>
                            <p class="mb-1">{{ $medicament->forme_galenique }} • {{ $medicament->dosage }}</p>
                            <p class="mb-0 text-success">
                                <strong>En stock: {{ $stock->quantite }}</strong>
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('client.reservations.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="pharmacie_id" value="{{ $pharmacie->id }}">
                        <input type="hidden" name="medicament_id" value="{{ $medicament->id }}">

                        <div class="mb-3">
                            <label for="quantite" class="form-label">Quantité à réserver</label>
                            <input type="number"
                                   class="form-control"
                                   id="quantite"
                                   name="quantite"
                                   value="1"
                                   min="1"
                                   max="{{ $stock->quantite }}"
                                   required>
                            <div class="form-text">
                                Quantité disponible: <strong>{{ $stock->quantite }}</strong>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes (optionnel)</label>
                            <textarea class="form-control"
                                      id="notes"
                                      name="notes"
                                      rows="3"
                                      placeholder="Informations supplémentaires..."></textarea>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Votre réservation sera confirmée par la pharmacie. Vous recevrez une notification une fois traitée.
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('client.pharmacies.show', $pharmacie->id) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check me-1"></i>Confirmer la réservation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
