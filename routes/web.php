<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\ColisController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\PublicController;

// --- 1. ACCUEIL & AUTHENTIFICATION ---
Route::get('/', function () {
    return view('welcome');
})->name('home');

require __DIR__.'/auth.php';

// --- 2. ESPACE ADMINISTRATION (Protégé par 'auth' et préfixe 'admin') ---
Route::middleware('auth')->prefix('admin')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // AGENCES
    Route::resource('agences', AgencyController::class);

    // COLIS (On garde 'packages' pour tes vues existantes)
    Route::resource('colis', ColisController::class)->names('packages');
    
    // Actions spécifiques aux colis
    Route::patch('/colis/{id}/status', [ColisController::class, 'updateStatus'])->name('packages.updateStatus');
    Route::get('/colis/{id}/pdf', [ColisController::class, 'generatePDF'])->name('packages.pdf');

    // INCIDENTS
    Route::get('/incidents/create/{id_colis}', [IncidentController::class, 'create'])->name('incidents.create');
    Route::post('/incidents/store', [IncidentController::class, 'store'])->name('incidents.store');

    // HISTORIQUES
    Route::post('/historiques', [HistoriqueController::class, 'store'])->name('historiques.store');
});

// --- 3. SUIVI CLIENT (Public) ---
// Utilise un seul nom cohérent pour éviter les erreurs "Route not found"
Route::controller(ColisController::class)->group(function () {
    // Cette route est celle appelée par ton formulaire sur l'accueil
    Route::get('/tracking/search', 'trackPublic')->name('tracking.search');
});

// Scan direct QR Code (ex: transit-eye.cm/track/TE-2026-XXXX)
Route::get('/track/{code}', [PublicController::class, 'track'])->name('public.track');

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

Route::get('/logout', function () {
    Auth::logout();
    Session::flush();
    return redirect('/');
});