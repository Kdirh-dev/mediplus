@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1 class="display-4 text-primary">Bienvenue sur MediPlus</h1>
            <p class="lead">Votre application de gestion et réservation de pharmacie au Togo</p>
            <div class="mt-4">
                <a href="#" class="btn btn-primary btn-lg me-2">Espace Client</a>
                <a href="#" class="btn btn-outline-primary btn-lg">Espace Pharmacien</a>
            </div>
        </div>
    </div>
</div>
@endsection
