<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\Agent\AgentDashboardController;
use App\Http\Controllers\Agent\PackageController as AgentPackageController;
use App\Http\Controllers\PublicController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. ROUTES PUBLIQUES
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('welcome'))->name('home');

Route::controller(PublicController::class)->group(function () {
    Route::get('/suivi-colis', 'showSearchPage')->name('tracking.index');
    Route::get('/suivi/{code}', 'track')->name('public.track');
});

Route::match(['get', 'post'], '/recherche-suivi', function (Request $request) {
    $code = $request->input('code') ?? $request->input('code_suivi') ?? $request->input('tracking_code');
    if ($code) {
        return redirect()->route('public.track', ['code' => $code]);
    }

    return redirect()->route('home')->with('error', 'Veuillez entrer un code de suivi valide.');
})->name('tracking.search');

/*
|--------------------------------------------------------------------------
| 2. AUTHENTIFICATION
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| 3. ESPACES SÉCURISÉS (Connexion requise)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    /** 👑 ESPACE ADMINISTRATION **/
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('agences', AgencyController::class);
        Route::resource('users', AdminUserController::class);

        // Gestion des colis version Admin
        Route::get('/packages/{id}/pdf', [AdminPackageController::class, 'generatePDF'])->name('packages.pdf');
        Route::resource('packages', AdminPackageController::class);
    });

    /** 📦 ESPACE AGENT **/
    Route::middleware(['auth', 'agent'])->prefix('agent')->name('agent.')->group(function () {
        Route::get('/dashboard', [AgentDashboardController::class, 'index'])->name('dashboard');

        // Actions spécifiques (toujours avant le resource)
        // On nomme le paramètre {package} pour correspondre au Model Binding si nécessaire
        Route::get('/packages/{package}/print', [AgentPackageController::class, 'printTicket'])
            ->name('packages.print')
            ->where('package', '[0-9]+');

        Route::patch('/packages/{package}/status', [AgentPackageController::class, 'updateStatus'])
            ->name('packages.update-status')
            ->where('package', '[0-9]+');

        // CRUD
        Route::resource('packages', AgentPackageController::class);
    });

    /** 🔔 NOTIFICATIONS **/
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/read/{id}', function ($id) {
            $notification = Auth::user()->notifications()->findOrFail($id);
            $notification->markAsRead();

            return redirect()->route('agent.packages.index', ['search' => $notification->data['code'] ?? '']);
        })->name('read');

        Route::get('/read-all', function () {
            Auth::user()->unreadNotifications->markAsRead();

            return back()->with('success', 'Notifications marquées comme lues.');
        })->name('readAll');
    });
});
