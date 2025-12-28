<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmploiDuTempsController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\GroupeController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\ModuleController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Authentification
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// ====================
// ROUTES ADMIN (réservées aux admins uniquement)
// ====================
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->as('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Gestion des séances
        Route::get('/seances', [AdminController::class, 'indexSeances'])->name('seances.index');
        Route::get('/seances/create', [AdminController::class, 'createSeance'])->name('seances.create');
        Route::post('/seances', [AdminController::class, 'storeSeance'])->name('seances.store');

        // CRUD entités
        Route::resource('professeurs', ProfesseurController::class)->except(['show']);
        Route::resource('groupes', GroupeController::class)->except(['show']);
        Route::resource('salles', SalleController::class)->except(['show']);
        Route::resource('modules', ModuleController::class)->except(['show']);
    });

// ====================
// ROUTES UTILISATEURS (professeurs et étudiants connectés)
// ====================
Route::middleware('auth')->group(function () {

    // Emploi du temps - Vue jour (avec date optionnelle : /emploi-du-temps ou /emploi-du-temps/2025-12-28)
    Route::get('/emploi-du-temps/{date?}', [EmploiDuTempsController::class, 'index'])
        ->name('emploi.index')
        ->where('date', '[0-9]{4}-[0-9]{2}-[0-9]{2}');

    // Vue semaine
    Route::get('/emploi-du-temps/semaine', [EmploiDuTempsController::class, 'semaine'])->name('emploi.semaine');

    // Recherche de disponibilité
    Route::get('/recherche-disponibilite', [EmploiDuTempsController::class, 'rechercheDisponibilite'])->name('emploi.recherche');
    Route::post('/recherche-disponibilite', [EmploiDuTempsController::class, 'postRechercheDisponibilite'])->name('emploi.recherche.post');
});