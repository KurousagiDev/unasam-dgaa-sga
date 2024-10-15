<?php

/** Alumnos */
Route::get('alumnos/{alumno}/retiro_materias/crear','Web\RetiroMateriasController@create')->name('alumnos.retiro_materias.create');
Route::get('alumnos/{alumno}/retiro_materias/{semestre}','Web\RetiroMateriasController@show')->name('alumnos.retiro_materias.show');
Route::post('alumnos/{alumno}/retiro_materias','Web\RetiroMateriasController@store')->name('alumnos.retiro_materias.store');


Route::get('alumnos/{alumno}/solicitudes/crear','Web\SolicitudesController@create')->name('alumnos.solicitudes.create');
Route::post('alumnos/{alumno}/solicitudes','Web\SolicitudesController@store')->name('alumnos.solicitudes.store');
Route::get('solicitudes/{solicitud}','Web\SolicitudesController@show')->name('alumnos.solicitudes.show');


Route::get('alumnos/{alumno}/retiro_semestre/crear','Web\RetiroSemestreController@create')->name('alumnos.retiro_semestre.create');
Route::get('alumnos/{alumno}/retiro_semestre/{semestre}','Web\RetiroSemestreController@show')->name('alumnos.retiro_semestre.show');
Route::post('alumnos/{alumno}/retiro_semestre','Web\RetiroSemestreController@store')->name('alumnos.retiro_semestre.store');


Route::get('alumnos/{alumno}/academicos','Web\AcademicosController@index')->name('alumnos.academicos.index');
Route::get('alumnos/{alumno}/academicos/crear','Web\AcademicosController@create')->name('alumnos.academicos.create');
Route::post('alumnos/{alumno}/academicos','Web\AcademicosController@store')->name('alumnos.academicos.store');
Route::get('academicos/{academico}','Web\AcademicosController@show')->name('alumnos.academicos.show');

/** Escuelas */

Route::get('escuelas/{escuela}/solicitudes','Web\SolicitudesController@index')->name('escuelas.solicitudes.index');

Route::get('escuelas/{escuela}/retiro_materias','Web\RetiroMateriasController@index')->name('escuelas.retiro_materias.index');
Route::get('alumnos/{alumno}/retiro_materias/{semestre}/editar','Web\RetiroMateriasController@edit')->name('alumnos.retiro_materias.edit');
Route::patch('alumnos/{alumno}/retiro_materias/{semestre}','Web\RetiroMateriasController@update')->name('alumnos.retiro_materias.update');

Route::get('escuelas/{escuela}/retiro_semestre','Web\RetiroSemestreController@index')->name('escuelas.retiro_semestre.index');
Route::get('escuelas/retiro_semestre/{solicitud}/editar','Web\RetiroSemestreController@edit')->name('escuelas.retiro_semestre.edit');
Route::patch('escuelas/retiro_semestre/{solicitud}','Web\RetiroSemestreController@update')->name('escuelas.retiro_semestre.update');


Route::get('escuelas/{escuela}/academicos','Web\AcademicosController@viewAll')->name('escuelas.academicos.viewAll');
Route::get('academicos/{academico}/editar','Web\AcademicosController@edit')->name('escuelas.academicos.edit');
Route::patch('academicos/{academico}','Web\AcademicosController@update')->name('escuelas.academicos.update');
