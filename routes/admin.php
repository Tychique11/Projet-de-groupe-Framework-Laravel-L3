<?php

use App\Http\Controllers\Admin\AnneeAcademiqueController;
use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\DepartementController;
use App\Http\Controllers\Admin\FiliereController;
use App\Http\Controllers\Admin\SousFiliereController;
use App\Http\Controllers\Admin\UtilisateurController;
use Illuminate\Support\Facades\Route;

Route::patch('utilisateurs/{utilisateur}/basculer', [UtilisateurController::class, 'basculer'])
    ->name('utilisateurs.basculer');

Route::patch('utilisateurs/{id}/restaurer', [UtilisateurController::class, 'restaurer'])
    ->name('utilisateurs.restaurer')
    ->whereNumber('id');

Route::resource('utilisateurs', UtilisateurController::class)
    ->parameters(['utilisateurs' => 'utilisateur']);

Route::resource('departements', DepartementController::class)
    ->except('show')
    ->parameters(['departements' => 'departement']);

Route::resource('filieres', FiliereController::class)
    ->except('show')
    ->parameters(['filieres' => 'filiere']);

Route::resource('sous-filieres', SousFiliereController::class)
    ->except('show')
    ->parameters(['sous-filieres' => 'sous_filiere']);

Route::resource('annees', AnneeAcademiqueController::class)
    ->except('show')
    ->parameters(['annees' => 'annee']);

Route::get('audit', [AuditController::class, 'index'])->name('audit.index');
