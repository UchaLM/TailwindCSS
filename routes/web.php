<?php

use App\Http\Controllers\EquipoController;
use Illuminate\Support\Facades\Route;

Route::get('/equipos', [EquipoController::class, 'index'])->name('equipos.index');
Route::post('/equipos/guardar', [EquipoController::class, 'store'])->name('equipos.store');
