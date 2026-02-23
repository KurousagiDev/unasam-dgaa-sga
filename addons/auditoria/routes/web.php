<?php


Route::get('preactas', 'PreactasController@index');
Route::get('asistencia-docente', 'AsistenciaDocenteController@index')->name('asistencia-docente');
Route::get('asistencia-docente/reporte', 'AsistenciaDocenteController@reporte')->name('asistencia-docente.reporte');
Route::get('preactas/{curso_programado}', 'PreactasController@show');
Route::get('preactas/{curso_programado}/data', 'PreactasController@data')->name('preactas.data');
