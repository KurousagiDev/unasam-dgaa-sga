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
    Route::resource('foto', 'FotoController');
    Route::get('desaprobados', 'ReporteEscuelaController@desaprobados')->name('report.terceravez');
    Route::get('escuela/{escuela}/silabo', 'ReporteEscuelaController@silabo')->name('report.silabo');
});
Route::group(['middleware' => ['auth:admin,alumno']], function () {
   Route::get('alumno/{alumno}/analisis_academico/{semestre}', 'ReporteAlumnoController@analisisAcademico')->name('report.cuartaMatricula');
});


Route::group(['middleware' => ['auth:admin', 'permisos']], function () {
    Route::get('escuela/{escuela}/alumno', 'EscuelaAlumnoController@passwordIndex')->name('escuela.alumno.password.index');
    Route::get('escuela/{escuela}/matriculados/sinpago', 'EscuelaAlumnoController@matriculadosSinPago')->name('escuela.matricula.sinpago.index');
});