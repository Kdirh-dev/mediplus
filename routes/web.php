<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PharmacieController as AdminPharmacieController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Client\MedicamentController as ClientMedicamentController;
use App\Http\Controllers\Client\PharmacieController as ClientPharmacieController;
use App\Http\Controllers\Client\ReservationController as ClientReservationController;
use App\Http\Controllers\Pharmacien\DashboardController as PharmacienDashboardController;
use App\Http\Controllers\Pharmacien\ReservationController as PharmacienReservationController;
use App\Http\Controllers\Pharmacien\StockController as PharmacienStockController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

// ==================== ROUTES PUBLIQUES ====================
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::get('/search', [WelcomeController::class, 'search'])->name('search');

// ==================== ROUTES D'AUTHENTIFICATION ====================
require __DIR__.'/auth.php';

// ==================== ROUTES PROTÉGÉES ====================
Route::middleware(['auth', 'verified'])->group(function () {

    // Route dashboard principal avec redirection par rôle
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isPharmacien()) {
            return redirect()->route('pharmacien.dashboard');
        } else {
            return redirect()->route('client.dashboard');
        }
    })->name('dashboard');

    // ==================== ADMIN ====================
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', function () {
            if (!auth()->user()->isAdmin()) abort(403);
            return app(AdminDashboardController::class)->index();
        })->name('dashboard');

        // Routes pour les pharmacies
        Route::resource('pharmacies', AdminPharmacieController::class);

        // ✅ AJOUTEZ CETTE LIGNE pour la route toggle-status
        Route::put('/pharmacies/{pharmacie}/toggle-status', [AdminPharmacieController::class, 'toggleStatus'])
            ->name('pharmacies.toggle-status');

        Route::resource('users', AdminUserController::class);
        Route::put('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])
            ->name('users.toggle-status');
        Route::put('/users/{user}/update-password', [AdminUserController::class, 'updatePassword'])
            ->name('users.update-password');
    });

    // ==================== PHARMACIEN ====================
    Route::prefix('pharmacien')->name('pharmacien.')->middleware('role:pharmacien')->group(function () {
        Route::get('/dashboard', function () {
            if (!auth()->user()->isPharmacien()) abort(403);
            return app(PharmacienDashboardController::class)->index();
        })->name('dashboard');

        // Routes stocks - CORRECTION : Utiliser except([]) pour inclure TOUTES les routes
        Route::resource('stocks', PharmacienStockController::class)->except([]);

        // Routes réservations
        Route::get('/reservations', function () {
            if (!auth()->user()->isPharmacien()) abort(403);
            return app(PharmacienReservationController::class)->index();
        })->name('reservations.index');

        Route::get('/reservations/{reservation}', function ($reservation) {
            if (!auth()->user()->isPharmacien()) abort(403);
            return app(PharmacienReservationController::class)->show($reservation);
        })->name('reservations.show');

        Route::put('/reservations/{reservation}/confirmer', function ($reservation) {
            if (!auth()->user()->isPharmacien()) abort(403);
            return app(PharmacienReservationController::class)->confirmer($reservation);
        })->name('reservations.confirmer');

        Route::put('/reservations/{reservation}/annuler', function ($reservation) {
            if (!auth()->user()->isPharmacien()) abort(403);
            return app(PharmacienReservationController::class)->annuler($reservation);
        })->name('reservations.annuler');

        Route::put('/reservations/{reservation}/recuperer', function ($reservation) {
            if (!auth()->user()->isPharmacien()) abort(403);
            return app(PharmacienReservationController::class)->marquerRecuperee($reservation);
        })->name('reservations.recuperer');
    });

    // ==================== CLIENT ====================
    Route::prefix('client')->name('client.')->middleware('role:client')->group(function () {
        Route::get('/dashboard', function () {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientDashboardController::class)->index();
        })->name('dashboard');

        Route::get('/pharmacies', function () {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientPharmacieController::class)->index();
        })->name('pharmacies.index');

        Route::get('/pharmacies/{pharmacie}', function ($pharmacie) {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientPharmacieController::class)->show($pharmacie);
        })->name('pharmacies.show');

        Route::get('/medicaments', function () {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientMedicamentController::class)->index();
        })->name('medicaments.index');

        Route::get('/medicaments/{medicament}', function ($medicament) {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientMedicamentController::class)->show($medicament);
        })->name('medicaments.show');

        Route::get('/reservations', function () {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientReservationController::class)->index();
        })->name('reservations.index');

        Route::post('/reservations', function (Illuminate\Http\Request $request) {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientReservationController::class)->store($request);
        })->name('reservations.store');

        Route::put('/reservations/{reservation}/annuler', function ($reservation) {
            if (!auth()->user()->isClient()) abort(403);
            return app(ClientReservationController::class)->annuler($reservation);
        })->name('reservations.annuler');
    });

    // ==================== PROFIL UTILISATEUR ====================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
