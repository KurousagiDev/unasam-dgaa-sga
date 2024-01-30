<?php

/**
 * Autenticación
 */
Route::group(['middleware' => ['administrador']], function () {
    Route::resource('user.permiso', 'UserPermisoController');
    Route::resource('rol.permiso', 'RolPermisoController');
    Route::resource('rol', 'RoleController');
    Route::resource('permiso', 'PermisoController');

    Route::resource('configuraciones', 'Web\ConfiguracionController');

    Route::get('/apertura/semestre', 'AperturaSemestreController@semestre');
    Route::resource('trabajador.horario_disponible', 'Web\Trabajador\HorariosDisponiblesController');
});

Route::group(['middleware' => ['administrador'], 'prefix' => 'indicadores'], function () {
    Route::resource('actas', 'Web\Indicadores\ActasController');
    Route::resource('cumplimiento_sga', 'Web\Indicadores\CumplimientoSGAController');
    Route::get('docentes', 'Web\Indicadores\DocenteController@index')->name('indicadores.docentes.index');
    Route::get('docentes/{semestre_inicio}/{semestre_fin}', 'Web\Indicadores\DocenteController@show')->name('indicadores.docentes.show');
});
Route::group(['middleware' => ['web'], 'prefix' => 'indicadores'], function () {
    Route::resource('encuestas_academicas', 'Web\Indicadores\EncuestasAcademicasController');
});

Route::group(['middleware' => ['administrador'], 'prefix' => 'minedu'], function () {
    Route::resource('matriculados', 'Web\Misc\MineduMatriculadosController@matriculados');
});
/**
 * Suspensión de clases
 */
Route::get('suspension/', 'Escuela\SuspensionController@index')->name('suspension.index');
Route::patch('suspension/', 'Escuela\SuspensionController@suspender_general')->name('suspension.suspender_general');

/**
 * asistencia
 */
Route::get('asistencia/uso/{semestre}', 'Web\Departamento\AsistenciaController@index')->name('departamento.asistencia.index');
/**
 * sva
 */
Route::get('sva/uso/departamento/{semestre}', 'Web\Departamento\SvaController@index')->name('departamento.sva.index');
Route::get('sva/uso/{semestre}', 'Web\Escuela\SvaController@index')->name('escuela.sva.index');
/**
 * Reporte de cruces de horario
 */
Route::get('horario/cruces/{semestre}/{tipo}', 'Web\Escuela\CrucesHorarioController@index')->name('escuela.horario.cruces.index');



Route::group(['middleware' => ['permisos'],  'prefix' => 'supervision'], function () {
    Route::resource('asistencia', 'Web\Supervision\AsistenciaController');
});




Route::get('facultad/{facultad}/docentes/{semestre}/edit', 'Web\Facultad\DocentesController@edit');
Route::patch('facultad/{facultad}/docentes/{semestre}', 'Web\Facultad\DocentesController@update');

/*
 * Reportes
 */

Route::get('reportes/rci', 'Reportes\RciController@index');
Route::post('reportes/rci', 'Reportes\RciController@printRci')->name('reportes.rci');


/** Impresión de actas */

Route::group(['middleware' => ['auth:admin']], function () {
    Route::get('escuelas/actas', 'Web\Escuela\ActasController@index')->name('escuela.actas.index');
    Route::get('escuelas/actas/configuracion', 'Web\Escuela\ActasController@configuracion')->name('escuela.actas.configuracion');
    Route::get('escuelas/actas/configuracion/datos', 'Web\Escuela\ActasController@configuracionDatos')->name('escuela.actas.configuracion.datos');
    Route::post('escuelas/actas/configuracion/datos', 'Web\Escuela\ActasController@configuracionDatosStore')->name('escuela.actas.configuracion.store');
    Route::get('escuelas/actas/datos', 'Web\Escuela\ActasController@datos')->name('escuela.actas.datos');
    Route::get('escuelas/actas/escuelas', 'Web\Escuela\ActasController@escuelas')->name('escuela.actas.escuelas');
    Route::get('escuelas/{escuela}/actas/maestro', 'Web\Escuela\ActasController@maestro')->name('escuela.actas.maestro');
    Route::get('escuelas/{escuela}/actas/cursos', 'Web\Escuela\ActasController@cursos')->name('escuela.actas.cursos');
    Route::get('escuelas/{escuela}/actas/imprimir', 'Web\Escuela\ActasController@imprimir')->name('escuela.actas.imprimir');
    Route::get('escuelas/actas/{carga}', 'Web\Escuela\ActasController@imprimirIndividual')->name('escuela.actas.imprimirIndividual');
});
