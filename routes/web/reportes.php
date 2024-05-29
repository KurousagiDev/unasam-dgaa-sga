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

});