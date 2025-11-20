<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AgenciaController;
use App\Http\Controllers\Admin\Lista_mpController;
use App\Http\Controllers\Admin\TipoIdentidadController;
use App\Http\Controllers\Admin\ListaCreditoController;
use App\Http\Controllers\Admin\ReportesController;
use App\Http\Controllers\Admin\ReportesMpCreditosController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UsuarioRolController;
use App\Http\Controllers\Solicitud\SolicitudAutorizacionController;
use App\Http\Controllers\Admin\ConsultaSinResultadoController;
use App\Http\Controllers\Admin\ExportGeneralController;




// Route::get('/login', [AuthController::class, 'login'])->name('login');
// Route::post('/login', [AuthController::class, 'auth_login'])->name('login.post');
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route::get('/', function () {
//    return redirect()->route('login');
// });


Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'auth_login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Panel principal (protegido por auth)
Route::middleware('auth')->group(function () {
    Route::get('/mp/panel_principal', function () {
        return view('mp.panel_principal'); // nombre de tu vista
    })->name('panel_principal');



 // Route::resource('permisos', PermisoController::class);
    Route::resource('roles', RoleController::class);
    Route::get('usuarios/{usuario}/asignar-rol', [UsuarioRolController::class, 'edit'])->name('usuarios.roles.edit');
    Route::put('usuarios/{usuario}/asignar-rol', [UsuarioRolController::class, 'update'])->name('usuarios.roles.update');
  


//rutas para ususarios
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
    Route::get('/users/{user}/clave', [UserController::class, 'showClave'])->name('users.show-clave');
    Route::get('users/data', [UserController::class, 'getData'])->name('users.data');

 /** agencias */
    Route::get('agencias/data', [AgenciaController::class, 'getData'])->name('agencias.data');
    Route::resource('agencias', AgenciaController::class);

     /** Listas MP */

    Route::resource('listamp', Lista_mpController::class);
    Route::get('/listasmp/data', [Lista_mpController::class, 'getFilteredData'])->name('listamp.data');
    Route::resource('tipo_identidad', TipoIdentidadController::class)->except(['show', 'destroy']);

     /** Listas Negras Credito */
    Route::get('/listaCredito/data', [ListaCreditoController::class, 'getData'])->name('listaCredito.data');
    Route::resource('listaCredito', ListaCreditoController::class);


/** ----------------------------------
 * REPORTES
 * ----------------------------------
 */

// 1. VISTAS Y CARGA INICIAL (GET)
// -------------------------------------------------------------------------
// ruta para msotras la vista y la tabla de la lista mp pero ahora solo listamos que nos iiteresa id,nombre,cui y pasaporte.
Route::get('/reportes/lista-mp', [ReportesController::class, 'index'])
    ->name('reportes.listaMP.index');

// 2. CARGA DE DATATABLES (AJAX - Paginada)
// -------------------------------------------------------------------------
// Pasamos los datos del controlador a la vista usando ajax al datatables, para que se muestre en la tabla
Route::get('/reportes/lista-mp/data', [ReportesController::class, 'getFilteredData'])
    ->name('reportes.listaMP.data');

// 3. OBTENCIÓN DE DATOS COMPLETOS (AJAX - Filtrada y Completa)
// al buscador solo pasamos los datos que se hayan filtrado, con eso nos ahorramos el problema
//de que al generar una nuevo reprote nos jale datos inciiales de la tabla pero no de als filtradas

Route::get('/reportes/lista-mp/data-filtrada', [ReportesController::class, 'getFilteredDataForValidation'])
    ->name('reportes.datosFiltrados');

// 4. GENERACIÓN DEL REPORTE (POST)
// -------------------------------------------------------------------------


    // 4. GENERACIÓN DEL REPORTE (POST) - Nombre Normalizado
Route::post('/reportes/lista-mp/pdf', [ReportesController::class, 'generarPDF'])
    ->name('reportes.lista-mp.generar_pdf'); // 👈 CORREGIDO: Usar 'reportes.lista-mp.generar_pdf'

// 5. REGISTRO DE SOLICITUD (POST)
Route::post('/reportes/lista-mp/registrar-solicitud', [ReportesController::class, 'registrarSolicitud'])
    ->name('reportes.lista-mp.registrarSolicitud'); // Se mantiene


// 5. GENERAr Vista para los datos

Route::get('/reportes/lista-mp-creditos', [ReportesMpCreditosController::class, 'index'])
    ->name('mpCredito.index');

    
    // ✅ NUEVAS RUTAS DE BÚSQUEDA ASÍNCRONA
Route::get('/reportes/mp-credito/search/mp', [ReportesMpCreditosController::class, 'searchMP'])
    ->name('mpCredito.searchMP');

Route::get('/reportes/mp-credito/search/creditos', [ReportesMpCreditosController::class, 'searchCreditos'])
    ->name('mpCredito.searchCreditos');

// Endpoint para generar el PDF Consolidado (POST)
// Route::post('/reportes/mp-credito/pdf', [ReportesMpCreditosController::class, 'generarPDFConsolidado'])
//     ->name('mpCredito.generarPDF');
Route::post('/mp-credito/generar-pdf-decision', [ReportesMpCreditosController::class, 'generarPDFDecision'])
     ->name('mpCredito.generarPDFDecision');

    // 🚀 NUEVA RUTA PARA REGISTRAR SOLICITUD DE AUTORIZACIÓN  aun en desuso(POST)
// Route::post('/mp-credito/registrar-solicitud', [ReportesMpCreditosController::class, 'registrarSolicitudConsolidada'])
//      ->name('mpCredito.registrarSolicitudConsolidada');



// RUTAS PARA LAS SOLICITUDES

// Lista de solicitudes pendientes
Route::get('/solicitudes', [SolicitudAutorizacionController::class, 'index'])
    ->name('solicitudes.index');
    // Data para datatbles del index
    Route::get('/solicitudes/data', [SolicitudAutorizacionController::class, 'getSolicitudes'])
    ->name('solicitudes.data');


// Solicitudes ya procesadas (poner antes de {solicitud})
 Route::get('/solicitudes/autorizadas', [SolicitudAutorizacionController::class, 'autorizadas'])
     ->name('solicitudes.autorizadas');
    Route::get('/solicitudes/autorizadas/data', [SolicitudAutorizacionController::class, 'getSolicitudesAutorizadas'])
    ->name('solicitudes.autorizadas.data');


Route::get('/solicitudes/rechazadas', [SolicitudAutorizacionController::class, 'rechazadas'])
    ->name('solicitudes.rechazadas');
    Route::get('/solicitudes/rechazadas/data', [SolicitudAutorizacionController::class, 'getRechazadasData'])
    ->name('solicitudes.rechazadas.data');


// Descargar PDF de solicitud
Route::get('/solicitudes/{solicitud}/descargar', [SolicitudAutorizacionController::class, 'descargarPDF'])
    ->name('solicitudes.descargar');

// Actualizar estado de autorización (PUT)
Route::put('/solicitudes/{solicitud}/estado', [SolicitudAutorizacionController::class, 'actualizarEstado'])
    ->name('solicitudes.actualizar');

// Detalle de una solicitud
Route::get('/solicitudes/{solicitud}', [SolicitudAutorizacionController::class, 'show'])
    ->name('solicitudes.show');





// Route::post('/consultas-sin-resultados', [ConsultaSinResultadoController::class, 'store'])->name('consultas-sin-resultados.store');
Route::get('/consultas-sin-resultados', [ConsultaSinResultadoController::class, 'index'])->name('consultas-sin-resultados.index');
Route::get('/consultas/sinResultados/data', [ConsultaSinResultadoController::class, 'getFilteredData'])
    ->name('sinResultados.data');

Route::post('/consultas/verificar/{id}', [ConsultaSinResultadoController::class, 'verificar'])
    ->name('consultas.verificar');

Route::delete('/consultas/sinResultados/{id}', 
    [ConsultaSinResultadoController::class, 'destroy']
)->name('consultas.sinResultados.destroy');




    Route::prefix('export')->controller(ExportGeneralController::class)->group(function () {

    Route::get('/listas-mp', 'exportListaMp')->name('export.listasmp');

    Route::get('/lista-credito', 'exportListaCredito')->name('export.listacredito');

    Route::get('/lista-autorizacion', 'exportSolicitudesAutorizadas')->name('export.soliaut');
});



});



// NO uses redirect en fallback
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
