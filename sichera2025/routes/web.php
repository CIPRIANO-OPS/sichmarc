<?php

use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\PlatoCategoriaController;
use App\Http\Controllers\PlatoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProductoCategoriaController;
use App\Http\Controllers\EntregaController;



use Illuminate\Support\Facades\Route;
Route::get('/clientes/json', [ClienteController::class, 'json']);
Route::get('/producto_categorias/json', [ProductoCategoriaController::class, 'json']);

Route::resource('clientes', ClienteController::class);
Route::resource('empleados', EmpleadoController::class);
Route::resource('ventas', VentaController::class);
Route::resource('mesas', MesaController::class);
Route::resource('plato_categorias', PlatoCategoriaController::class);
Route::resource('platos', PlatoController::class);
Route::resource('productos', ProductoController::class);
Route::resource('producto_categorias', ProductoCategoriaController::class);
Route::resource('entregas', EntregaController::class);






Route::get('/', function () {
    return view('welcome');
});
