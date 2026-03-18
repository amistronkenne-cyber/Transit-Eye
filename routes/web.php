<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\ColisController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HistoriqueController;

// --- ACCUEIL & AUTHENTIFICATION ---
Route::get('/', fn() => view('welcome'));
require __DIR__.'/auth.php';

// --- ESPACE ADMINISTRATION (Protégé par prefix admin) ---
Route::prefix('admin')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // AGENCES (Gère index, create, store, show, edit, update, destroy automatiquement)
    Route::resource('agences', AgencyController::class);

    // COLIS (Gère toutes les routes CRUD sous le nom 'packages')
    Route::resource('colis', ColisController::class)->names('packages');
    
    // Actions spécifiques aux colis
    Route::patch('/colis/{id}/status', [ColisController::class, 'updateStatus'])->name('packages.updateStatus');

    // INCIDENTS
    Route::get('/incidents/create/{id_colis}', [IncidentController::class, 'create'])->name('incidents.create');
    Route::post('/incidents/store', [IncidentController::class, 'store'])->name('incidents.store');
});

// --- SUIVI CLIENT (Public) ---
Route::controller(ColisController::class)->group(function () {
    Route::get('/suivi', 'trackingPage')->name('tracking.search');
    Route::post('/suivi/resultat', 'trackColis')->name('tracking.result');
});

//--- PDF
Route::get('/admin/colis/{id}/pdf', [ColisController::class, 'generatePDF'])->name('packages.pdf');

 // --- HISTORIQUES DES COLIS
Route::post('/admin/historiques', [HistoriqueController::class, 'store'])->name('historiques.store');

// Route pour le scan direct (ex: transit-eye.cm/track/ABC123)
Route::get('/track/{code}', [App\Http\Controllers\PublicController::class, 'track'])->name('public.track');

// Route pour le formulaire de recherche manuelle
Route::post('/track/search', function (Illuminate\Http\Request $request) {
    return redirect()->route('public.track', $request->code_suivi);
})->name('public.search');