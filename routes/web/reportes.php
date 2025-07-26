<?php
/**
 * Created by PhpStorm.
 * User: Jaime Correa
 * Date: 19/09/2016
 * Time: 9:58
 */

/**
 * Reportes
 */
Route::group(['middleware' => ['auth:admin']], function () {
    Route::get('report/fotos', 'ReporteEscuelaController@fotos_general')->name('report.alumno.fotos');
    Route::get('report/{escuela}/recibos', 'ReporteEscuelaController@recibos')->name('report.alumno.recibos');
    Route::resource('foto', 'FotoController');
    Route::get('escuela/{escuela}/silabo', 'ReporteEscuelaController@silabo')->name('report.silabo');
});


Route::group(['middleware' => ['auth:admin']], function () {
    Route::get('escuela/{escuela}/alumno', 'EscuelaAlumnoController@passwordIndex')->name('escuela.alumno.password.index');
    Route::get('escuela/matriculados', 'EscuelaAlumnoController@matriculadosSinPago')->name('escuela.matricula.sinpago.index');
    Route::get('escuela/desaprobados', 'ReporteEscuelaController@desaprobados')->name('report.terceravez');
    Route::get('escuela/egresados', 'ReporteEscuelaController@egresados')->name('reportes.escuela.egresados');
    Route::get('escuela/riesgo_desercion', 'ReporteEscuelaController@riesgo_desercion')->name('reportes.escuela.riesgo_desercion');
    Route::get('escuela/suspendidos', 'ReporteEscuelaController@suspendidos')->name('reportes.escuela.suspendidos');
    Route::get('escuela/separados', 'ReporteEscuelaController@separados')->name('reportes.escuela.separados');
    Route::get('estp/alumnos', 'ReporteEstpController@alumnos')->name('reportes.estp.alumnos');
    Route::get('estp/docentes', 'ReporteEstpController@docentes')->name('reportes.estp.docentes');
    Route::get('estp/egresados', 'ReporteEstpController@egresados')->name('reportes.estp.egresados');
    Route::get('reportes/departamento/carga', 'ReporteDepartamentoController@carga')->name('reportes.departamento.carga');
});