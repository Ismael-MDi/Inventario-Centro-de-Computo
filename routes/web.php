<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\MantenimientoController;

Route::get('/', function () {
    return view('menu');
});

// Rutas Resource que crean todas las URLs del CRUD automáticamente
Route::resource('equipos', EquipoController::class);
Route::resource('ubicaciones', UbicacionController::class);
Route::resource('mantenimientos', MantenimientoController::class);