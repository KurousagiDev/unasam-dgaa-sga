<?php


Route::get('preactas', 'PreactasController@index');
Route::get('asistencia-docente', 'AsistenciaDocenteController@index')->name('asistencia-docente');
Route::get('asistencia-docente/reporte', 'AsistenciaDocenteController@reporte')->name('asistencia-docente.reporte');
Route::get('preactas/{curso_programado}', 'PreactasController@show');
Route::get('preactas/{curso_programado}/data', 'PreactasController@data')->name('preactas.data');

Route::get('curso_programado/{curso_programado}', 'CursoProgramadoController@show')->name('curso_programado.show');
Route::get('curso_programado/{curso_programado}/informe', 'CursoProgramadoController@informe')->name('curso_programado.informe');
