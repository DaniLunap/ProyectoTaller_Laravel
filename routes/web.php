<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\TipoReparacionController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\ReparacionController;

// index general
Route::get('/', function () {
    return view('index'); 
});

//cliente rutas
Route::get('/clientes', [ClienteController::class, 'listar'])->name('clientes.listar');
Route::get('/clientes/crear', [ClienteController::class, 'formularioCrear'])->name('clientes.crear');
Route::post('/clientes/guardar', [ClienteController::class, 'guardar'])->name('clientes.guardar');
Route::get('/clientes/editar/{id}', [ClienteController::class, 'editar']);
Route::post('/clientes/actualizar/{id}', [ClienteController::class, 'actualizar']);
Route::post('/clientes/eliminar/{id}', [ClienteController::class, 'eliminar']);

//tipo reparacion rutas
Route::get('/tipos-reparacion', [TipoReparacionController::class, 'listar']);
Route::get('/tipos-reparacion/crear', [TipoReparacionController::class, 'crear']);
Route::post('/tipos-reparacion/guardar', [TipoReparacionController::class, 'guardar']);
Route::get('/tipos-reparacion/editar/{id}', [TipoReparacionController::class, 'editar']);
Route::post('/tipos-reparacion/actualizar/{id}', [TipoReparacionController::class, 'actualizar']);
Route::delete('/tipos-reparacion/eliminar/{id}', [TipoReparacionController::class, 'eliminar']);

//vehiculos rutas
Route::get('/vehiculos', [VehiculoController::class, 'listar']);
Route::get('/vehiculos/crear', [VehiculoController::class, 'crear']);
Route::post('/vehiculos/guardar', [VehiculoController::class, 'guardar']);
Route::get('/vehiculos/editar/{id}', [VehiculoController::class, 'editar']);
Route::post('/vehiculos/actualizar/{id}', [VehiculoController::class, 'actualizar']);
Route::delete('/vehiculos/eliminar/{id}', [VehiculoController::class, 'eliminar']);

//reparaciones rutas
Route::get('/reparaciones', [ReparacionController::class, 'listar']);
Route::get('/reparaciones/crear', [ReparacionController::class, 'crear']);
Route::post('/reparaciones/guardar', [ReparacionController::class, 'guardar']);
Route::get('/reparaciones/editar/{id}', [ReparacionController::class, 'editar']);
Route::post('/reparaciones/actualizar/{id}', [ReparacionController::class, 'actualizar']);
Route::delete('/reparaciones/eliminar/{id}', [ReparacionController::class, 'eliminar'])->name('reparaciones.eliminar');

//consultas
use App\Http\Controllers\ConsultaController;
Route::get('/consultas', [ConsultaController::class, 'index']);