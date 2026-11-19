<?php

/**
 * --------------------------------------------------------------------------
 * Certificados
 * --------------------------------------------------------------------------
 *
 * Rutas para el Sistema de emisión, firma y verificación de certificados
 *
 */

use Illuminate\Support\Facades\Route;

Route::get('/verificar/{uuid}', 'PregradoController@verificar'); // Verifica la autenticidad de un certificado
/**
 * Rutas para que el alumno gestione sus solicitudes de certificado
 * Requieren autenticación de alumno o administrador
 */
Route::group(['middleware' => ['auth:admin,alumno']], function () {
   Route::get('alumno/{alumno}/solicitudes/cursos', 'Alumno\SolicitudController@cursos')->name('alumno.solicitudes.cursos');
   Route::resource('alumno.solicitudes', 'Alumno\SolicitudController');
});

/**
 * Rutas para que el Director de Escuela gestione consolidados
 * Requieren autenticación de administrador
 */
Route::group(['middleware' => ['auth:admin']], function () {
   Route::get('escuela/{escuela}/consolidados', 'Escuela\ConsolidadoController@index')->name('escuela.consolidados.index');
   Route::get('escuela/{escuela}/consolidados/tramites', 'Escuela\ConsolidadoController@tramites')->name('escuela.consolidados.tramites');
   Route::post('escuela/{escuela}/consolidados/{tramite}/generar', 'Escuela\ConsolidadoController@generar')->name('escuela.consolidados.generar');
   
   Route::get('escuela/{escuela}/biblioteca', 'Escuela\BibliotecaController@index')->name('escuela.biblioteca.index');
   Route::get('escuela/{escuela}/biblioteca/tramites', 'Escuela\BibliotecaController@tramites')->name('escuela.biblioteca.tramites');
   Route::post('escuela/{escuela}/biblioteca/{tramite}/generar', 'Escuela\BibliotecaController@generar')->name('escuela.biblioteca.generar');
   
   Route::get('admin/listos-certificado', 'Admin\ListosCertificadoController@index')->name('admin.listos_certificado.index');
   Route::get('admin/listos-certificado/tramites', 'Admin\ListosCertificadoController@tramites')->name('admin.listos_certificado.tramites');
   Route::post('admin/listos-certificado/{tramite}/iniciar-emision', 'Admin\ListosCertificadoController@iniciarEmision')->name('admin.listos_certificado.iniciar_emision');
   Route::post('admin/listos-certificado/{tramite}/reiniciar-emision', 'Admin\ListosCertificadoController@reiniciarEmision')->name('admin.listos_certificado.reiniciar_emision');
   Route::get('admin/listos-certificado/{tramite}/descargar-certificado', 'Admin\ListosCertificadoController@descargarCertificado')->name('admin.listos_certificado.descargar');
   
   // Rutas para bandejas de firmas - DRCA
   Route::get('admin/firmas/drca', 'Admin\DrcaFirmasController@index')->name('admin.firmas.drca.index');
   Route::get('admin/firmas/drca/tramites', 'Admin\DrcaFirmasController@tramites')->name('admin.firmas.drca.tramites');
   Route::get('admin/firmas/drca/{tramite}/descargar', 'Admin\DrcaFirmasController@descargar')->name('admin.firmas.drca.descargar');
   Route::post('admin/firmas/drca/{tramite}/subir-firmado', 'Admin\DrcaFirmasController@subirFirmado')->name('admin.firmas.drca.subir_firmado');
   Route::post('admin/firmas/drca/{tramite}/firmar-en-linea', 'Admin\DrcaFirmasController@firmarEnLinea')->name('admin.firmas.drca.firmar_en_linea');
   
   // Rutas para bandejas de firmas - OGA
   Route::get('admin/firmas/oga', 'Admin\OgaFirmasController@index')->name('admin.firmas.oga.index');
   Route::get('admin/firmas/oga/tramites', 'Admin\OgaFirmasController@tramites')->name('admin.firmas.oga.tramites');
   Route::get('admin/firmas/oga/{tramite}/descargar', 'Admin\OgaFirmasController@descargar')->name('admin.firmas.oga.descargar');
   Route::post('admin/firmas/oga/{tramite}/subir-firmado', 'Admin\OgaFirmasController@subirFirmado')->name('admin.firmas.oga.subir_firmado');
   Route::post('admin/firmas/oga/{tramite}/firmar-en-linea', 'Admin\OgaFirmasController@firmarEnLinea')->name('admin.firmas.oga.firmar_en_linea');
   
   // Rutas para bandejas de firmas - Secretaría General
   Route::get('admin/firmas/sg', 'Admin\SgFirmasController@index')->name('admin.firmas.sg.index');
   Route::get('admin/firmas/sg/tramites', 'Admin\SgFirmasController@tramites')->name('admin.firmas.sg.tramites');
   Route::get('admin/firmas/sg/{tramite}/descargar', 'Admin\SgFirmasController@descargar')->name('admin.firmas.sg.descargar');
   Route::post('admin/firmas/sg/{tramite}/subir-firmado', 'Admin\SgFirmasController@subirFirmado')->name('admin.firmas.sg.subir_firmado');
   Route::post('admin/firmas/sg/{tramite}/firmar-en-linea', 'Admin\SgFirmasController@firmarEnLinea')->name('admin.firmas.sg.firmar_en_linea');
   
   // Rutas para bandeja de trámites completos
   Route::get('admin/completos', 'Admin\CompletosController@index')->name('admin.completos.index');
   Route::get('admin/completos/tramites', 'Admin\CompletosController@tramites')->name('admin.completos.tramites');
   Route::post('admin/completos/{tramite}/marcar-emitido', 'Admin\CompletosController@marcarEmitido')->name('admin.completos.marcar_emitido');
   Route::get('admin/completos/{tramite}/descargar-certificado', 'Admin\CompletosController@descargarCertificado')->name('admin.completos.descargar');
});

Route::group(['middleware' => ['auth:admin']], function () {
   // Rutas comentadas para futura implementación
   // Route::resource('solicitudes', 'Certificados\Admin\SolicitudController');

   /**
    * Rutas para la gestión de alumnos y certificados de pregrado
    */
   Route::get('alumnos', 'PregradoController@index')->name('alumnos'); // Lista todos los alumnos
   Route::get('/', 'PregradoController@getAll'); // Obtiene todos los registros de pregrado

   // Rutas para obtener datos de configuración de pregrado
   Route::get('pregrado/anios', 'PregradoController@getAnios'); // Obtiene los años disponibles
   Route::get('pregrado/certificados', 'PregradoController@getCertificados'); // Obtiene los tipos de certificados

   // Rutas para gestionar certificados individuales de pregrado
   Route::get('alumnos/{alumno}/certificado/imprimir', 'PregradoController@imprimir'); // Imprime certificado de pregrado
   Route::get('alumnos/{alumno}/certificado/imprimir-digital', 'PregradoController@imprimirDigital')->name('pregrado.certificado.imprimir_digital'); // Imprime certificado de pregrado (versión digital)
   Route::get('alumnos/{alumno}/certificado', 'PregradoController@show'); // Muestra certificado de pregrado

   // Reimpresión de certificados históricos (dbo.Certificado)
   Route::get('historicos', 'HistoricosController@index')->name('historicos.index');
   Route::get('historicos/emitidos', 'HistoricosController@emitidos')->name('historicos.emitidos');
   Route::get('historicos/semestres', 'HistoricosController@getSemestres')->name('historicos.semestres');
   Route::get('historicos/certificados', 'HistoricosController@getCertificados')->name('historicos.certificados');
   Route::get('historicos/{numero}/{alumno}/vista-previa', 'HistoricosController@vistaPrevia')->name('historicos.vista_previa');
   Route::get('historicos/{numero}/{alumno}/imprimir', 'HistoricosController@imprimir')->name('historicos.imprimir');
   Route::get('historicos/{numero}/{alumno}', 'HistoricosController@show')->name('historicos.show');

   // Rutas para gestionar certificados individuales de posgrado
   Route::get('alumnos/{alumno}/posgrado/imprimir', 'PosgradoController@imprimir'); // Imprime certificado de posgrado
   Route::get('alumnos/{alumno}/posgrado', 'PosgradoController@show'); // Muestra certificado de posgrado

   /**
    * Rutas para la gestión de posgrado
    */
   Route::get('posgrado/buscar', 'PosgradoController@index'); // Búsqueda de registros de posgrado
   Route::get('posgrado', 'PosgradoController@getAll'); // Obtiene todos los registros de posgrado
   Route::get('posgrado/anios', 'PosgradoController@getAnios'); // Obtiene los años disponibles
   Route::get('posgrado/certificados', 'PosgradoController@getCertificados'); // Obtiene los tipos de certificados

   /**
    * Rutas para la gestión general de certificados
    */
   Route::delete('/certificados/{certificado}', 'PregradoController@destroy'); // Elimina un certificado
   Route::get('/certificados/{certificado}', 'PregradoController@view'); // Visualiza un certificado específico
});

/**
 * --------------------------------------------------------------------------
 * Impresión de actas
 * --------------------------------------------------------------------------
 * 
 * Grupo de rutas para la gestión e impresión de actas
 * Todas las rutas requieren autenticación de administrador
 */
Route::group(['middleware' => ['auth:admin']], function () {
   /** 
    * Rutas principales para la gestión de actas
    */
   Route::get('escuelas/actas', 'ActasController@index')->name('escuela.actas.index'); // Lista todas las actas
   Route::get('escuelas/actas/configuracion', 'ActasController@configuracion')->name('escuela.actas.configuracion'); // Configuración general
   Route::get('escuelas/actas/configuracion/datos', 'ActasController@configuracionDatos')->name('escuela.actas.configuracion.datos'); // Datos de configuración
   Route::post('escuelas/actas/configuracion/datos', 'ActasController@configuracionDatosStore')->name('escuela.actas.configuracion.store'); // Guarda datos de configuración
   Route::get('escuelas/actas/datos', 'ActasController@datos')->name('escuela.actas.datos'); // Obtiene datos para actas
   Route::get('escuelas/actas/escuelas', 'ActasController@escuelas')->name('escuela.actas.escuelas'); // Lista escuelas disponibles

   /**
    * Rutas para la gestión de actas por escuela
    */
   Route::get('escuelas/{escuela}/actas/maestro', 'ActasController@maestro')->name('escuela.actas.maestro'); // Vista maestro de actas
   Route::get('escuelas/{escuela}/actas/cursos', 'ActasController@cursos')->name('escuela.actas.cursos'); // Lista cursos por escuela
   Route::get('escuelas/{escuela}/actas/imprimir', 'ActasController@imprimir')->name('escuela.actas.imprimir'); // Imprime actas por escuela
   Route::get('escuelas/actas/{carga}', 'ActasController@imprimirIndividual')->name('escuela.actas.imprimirIndividual'); // Imprime acta individual
});
