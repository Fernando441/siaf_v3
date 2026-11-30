<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

//TESORERIA
Route::get('/listado-facturas', [App\Http\Controllers\Tesoreria\TesoreriaController::class, 'listadofacturas'])->name('tesoreria.listado-facturas');
Route::get('/obtener-folios',[App\Http\Controllers\Tesoreria\TesoreriaController::class, 'obtenerFolios'])->name('tesoreria.obtener-folios');