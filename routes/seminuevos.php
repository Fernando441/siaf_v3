<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;


//CFE: 5373517
//SAT: 2472087
Route::get('/inicio/{id}', [App\Http\Controllers\Seminuevos\VentaSeminuevosClienteController::class, 'verinicio'])->name('seminuevos.inicio');
Route::get('/catalogo-unidades/{id}', [App\Http\Controllers\Seminuevos\VentaSeminuevosClienteController::class, 'CatalogoUnidades'])->name('seminuevos.catalogo-unidades');
Route::get('/contacto/{id}', [App\Http\Controllers\Seminuevos\VentaSeminuevosClienteController::class, 'contacto'])->name('seminuevos.contacto');
Route::post('/guardar-contacto/{id}', [App\Http\Controllers\Seminuevos\VentaSeminuevosClienteController::class, 'GuardarContacto'])->name('seminuevos.guardarContacto');
Route::get('/nosotros/{id}', [App\Http\Controllers\Seminuevos\VentaSeminuevosClienteController::class, 'nosotros'])->name('seminuevos.nosotros');
Route::get('/ver-unidad/{tipo}/{id}', [App\Http\Controllers\Seminuevos\VentaSeminuevosClienteController::class, 'VerUnidad'])->name('seminuevos.ver-unidad');
Route::post('/guardar-formulario/{id}', [App\Http\Controllers\Seminuevos\VentaSeminuevosClienteController::class, 'GuardarFormulario'])->name('seminuevos.guardarFormulario');
Route::get('/agradecimineto/{tipo}/{id}', [App\Http\Controllers\Seminuevos\VentaSeminuevosClienteController::class, 'agradecimiento'])->name('seminuevos.agradecimineto');

// Listado De unidades
Route::get('/catalogo-Unidad', [App\Http\Controllers\Unidad\SeminuevosController::class, 'catalogounidad'])->name('seminuevos.catalogo_vehi')->middleware('permission:unidad-list');
Route::post('/unidad-datatable', [App\Http\Controllers\Unidad\SeminuevosController::class, 'unidaddatatable'])->name('seminuevos.unidaddatatable')->middleware('permission:unidad-list');
Route::get('/ver-unidad/{unidad}', [App\Http\Controllers\Unidad\SeminuevosController::class, 'verUnidad'])->name('seminuevos.verunidad');
Route::get('/venta-documento-pdf/{unidad}', [App\Http\Controllers\Unidad\SeminuevosController::class, 'ventaDocumentoPDF'])->name('seminuevos.ventaDocumentoPDF')->middleware('permission:unidad-list');
Route::get('/catalogo-unidad-venta', [App\Http\Controllers\Unidad\SeminuevosController::class, 'catalogoUnidadVenta'])->name('seminuevos.catalogoUnidadVenta')->middleware('permission:unidad-venta');
Route::post('/unidad-venta-datatable', [App\Http\Controllers\Unidad\SeminuevosController::class, 'unidadVentaDatatable'])->name('seminuevos.unidadVenta')->middleware('permission:unidad-venta');
Route::get('/venta-ver-unidad/{unidad}', [App\Http\Controllers\Unidad\SeminuevosController::class, 'ventaFinalVer'])->name('seminuevos.VentaVerUnidadFinal');
Route::get('/venta-final/{unidad}', [App\Http\Controllers\Unidad\SeminuevosController::class, 'ventaFinal'])->name('seminuevos.ventaFinal')->middleware('permission:unidad-venta');
Route::post('/venta-final-guardar', [App\Http\Controllers\Unidad\SeminuevosController::class, 'ventaFinalGuardar'])->name('seminuevos.ventaFinalGuardar')->middleware('permission:unidad-venta');
Route::post('/venta-final-cancelar', [App\Http\Controllers\Unidad\SeminuevosController::class, 'ventaFinalCancelar'])->name('seminuevos.ventaFinalCancelar')->middleware('permission:unidad-venta');
Route::post('/venta-final-eliminar-documento', [App\Http\Controllers\Unidad\SeminuevosController::class, 'eliminarDocumento'])->name('seminuevos.eliminarDocumento');
Route::post('/venta-apartar', [App\Http\Controllers\Unidad\SeminuevosController::class, 'apartar'])->name('seminuevos.apartar');
Route::get('/catalogo-unidad-venta-apartado', [App\Http\Controllers\Unidad\SeminuevosController::class, 'catalogoUnidadVentaApartado'])->name('seminuevos.catalogoUnidadVentaApartado')->middleware('permission:unidad-venta');
Route::get('/catalogo-unidad-apartado-editar/{unidad}', [App\Http\Controllers\Unidad\SeminuevosController::class, 'apartadoEditar'])->name('seminuevos.catalogoApartadoEditar')->middleware('permission:unidad-venta');
Route::post('/catalogo-unidad-apartado-guardar', [App\Http\Controllers\Unidad\SeminuevosController::class, 'apartadoGuardar'])->name('seminuevos.catalogoApartadoGuardar')->middleware('permission:unidad-venta');
Route::post('/catalogo-unidad-apartado-facturacion-guardar', [App\Http\Controllers\Unidad\SeminuevosController::class, 'apartadoFacturacionGuardar'])->name('seminuevos.catalogoApartadoFacturacionGuardar')->middleware('permission:unidad-venta');

// V E H I C U L O S  D I S P O N I B L E S
Route::get('/catalogo-vehiculos-disponibles', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'vehiculosdisponibles'])->name('seminuevos.vehiculosdisponibles');
Route::post('/disponibles-sem-datatable', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'disponiblesdatatable'])->name('seminuevos.disponiblesdatatable');
Route::post('/cargamasiva-vehiculos', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'cargamasivaunidades'])->name('seminuevos.cargamasivaunidades');
Route::get('/editar-vehiculo-disponible/{id}', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'editarvehiculo'])->name('seminuevos.editarvehiculo');
Route::post('/edit-vehiculo', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'editvehiculo'])->name('seminuevos.editvehiculo');
Route::post('/delete-evidencia-seminuevo', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'deleteevidenciasem'])->name('seminuevos.deleteevidenciasem');
Route::post('/delete-fotografia-seminuevo', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'deletefotoseminuevo'])->name('seminuevos.deletefotoseminuevo');
Route::get('/ver-vehiculo-disponible/{id}', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'vervehiculoseminuevo'])->name('seminuevos.vervehiculoseminuevo');
Route::get('/ver-pdf-seminuevo/{id}', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'pdfseminuevo'])->name('seminuevos.pdfseminuevo');
Route::get('/excel-vehiculo-disponible', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'descargadisponiblesexcel'])->name('seminuevos.descargadisponiblesexcel');


// V E H I C U L O S  A P A R T A D O S
Route::get('/catalogo-vehiculos-apartados', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'vehiculosapartados'])->name('seminuevos.vehiculosapartados');
Route::get('/ver-vehiculo-apartado/{id}', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'vervehiculoapartado'])->name('seminuevos.vervehiculoapartado');
Route::get('/editar-vehiculo-apartado/{id}', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'editarvehiculoapartado'])->name('seminuevos.editarvehiculoapartado');
Route::post('/edit-vehiculo-apartado', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'editvehiculoapartado'])->name('seminuevos.editvehiculoapartado');
Route::post('/send-mail-apartado', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'senmailapartado'])->name('seminuevos.senmailapartado');
Route::get('/excel-vehiculo-apartado', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'descargaapartadosexcel'])->name('seminuevos.descargaapartadosexcel');
Route::post('/estatus-corro-apartado', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'estatuscorreoapartado'])->name('seminuevos.estatuscorreoapartado');


// V E H I C U L O S   V E N D I D O S
Route::get('/catalogo-vehiculos-vendidos', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'vehiculosvendidos'])->name('seminuevos.vehiculosvendidos');
Route::get('/ver-vehiculo-vendido/{id}', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'vervehiculovendido'])->name('seminuevos.vervehiculovendido');
Route::get('/editar-vehiculo-vendido/{id}', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'editarvehiculovendido'])->name('seminuevos.editarvehiculovendido');
Route::post('/edit-vehiculo-vendido', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'editvehiculovendido'])->name('seminuevos.editvehiculovendido');
Route::post('/end-proceso-vendido', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'finalizarproceso'])->name('seminuevos.finalizarproceso');
Route::get('/excel-vehiculo-vendido', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'descargavendidosexcel'])->name('seminuevos.descargavendidosexcel');

// C O N T A C T O
Route::get('/catalogo-contacto', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'listadocontacto'])->name('seminuevos.listadocontacto');
Route::post('/correo-contacto', [App\Http\Controllers\Seminuevos\SeminuevosAdminController::class, 'correocontacto'])->name('seminuevos.correocontacto');
Route::get('/agradecimiento-contacto/{id}', [App\Http\Controllers\Seminuevos\VentaSeminuevosClienteController::class, 'agradecimientoContacto'])->name('seminuevos.agradeciminetoContacto');