<?php

use App\Http\Controllers\Ajax\ReferentielController;
use App\Http\Controllers\PvController;
use App\Models\Pv;
use Illuminate\Support\Facades\Route;

Route::get('/pv', [PvController::class, 'index'])->name('pv.index');

Route::get('/pv/creer', [PvController::class, 'create'])
    ->name('pv.create')
    ->can('create', Pv::class);

Route::get('/pv/depot-multiple', [PvController::class, 'depotMultiple'])
    ->name('pv.depot-multiple')
    ->can('create', Pv::class);

Route::post('/pv', [PvController::class, 'store'])
    ->name('pv.store')
    ->can('create', Pv::class);

Route::get('/corbeille/pv', [PvController::class, 'corbeille'])
    ->name('pv.corbeille')
    ->can('voir-corbeille');

Route::patch('/corbeille/pv/{id}/restaurer', [PvController::class, 'restaurer'])
    ->name('pv.restaurer')
    ->whereNumber('id')
    ->can('voir-corbeille');

Route::get('/pv/{pv}', [PvController::class, 'show'])
    ->name('pv.show')
    ->whereNumber('pv');

Route::get('/pv/{pv}/apercu', [PvController::class, 'apercu'])
    ->name('pv.apercu')
    ->whereNumber('pv');

Route::get('/pv/{pv}/telecharger', [PvController::class, 'telecharger'])
    ->name('pv.telecharger')
    ->whereNumber('pv');

Route::get('/pv/{pv}/modifier', [PvController::class, 'edit'])
    ->name('pv.edit')
    ->whereNumber('pv');

Route::put('/pv/{pv}', [PvController::class, 'update'])
    ->name('pv.update')
    ->whereNumber('pv');

Route::delete('/pv/{pv}', [PvController::class, 'destroy'])
    ->name('pv.destroy')
    ->whereNumber('pv');

Route::get('/ajax/filieres/{filiere}/sous-filieres', [ReferentielController::class, 'sousFilieres'])
    ->name('ajax.sous-filieres');

Route::get('/ajax/filieres/{filiere}/niveaux', [ReferentielController::class, 'niveaux'])
    ->name('ajax.niveaux');
