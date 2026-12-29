<?php

/**
 * Autenticación
 */
Route::group(['middleware' => ['administrador']], function () {
    Route::resource('user.permiso', 'UserPermisoController');
    Route::resource('rol.permiso', 'RolPermisoController');
    Route::resource('rol', 'RoleController');
    Route::resource('permiso', 'PermisoController');

    Route::get('configuraciones/activar/horarios', 'Web\ConfiguracionController@activarHorarios')->name('configuraciones.activar_horarios');
    Route::patch('configuraciones/activar/horarios/todos', 'Web\ConfiguracionController@togglePermisoTodos')->name('configuraciones.activar_horarios.toggle_todos');
    Route::patch('configuraciones/activar/horarios/{id}', 'Web\ConfiguracionController@togglePermisoUsuario')->name('configuraciones.activar_horarios.toggle');
    Route::get('configuraciones/lecturas-anuncios', 'Web\LecturaAnuncioController@index')->name('configuraciones.lecturas_anuncios');
    Route::patch('configuraciones/lecturas-anuncios', 'Web\LecturaAnuncioController@toggle')->name('configuraciones.lecturas_anuncios.toggle');
    Route::get('configuraciones/firmantes-certificados', 'Web\CertificadoFirmantesController@index')->name('configuraciones.certificado_firmantes');
    Route::patch('configuraciones/firmantes-certificados', 'Web\CertificadoFirmantesController@update')->name('configuraciones.certificado_firmantes.update');
    Route::resource('configuraciones', 'Web\ConfiguracionController');

    Route::get('documentos-normativa', 'Web\Admin\DocumentosNormativaController@index')->name('documentos_normativa.index');
    Route::post('documentos-normativa', 'Web\Admin\DocumentosNormativaController@store')->name('documentos_normativa.store');

    Route::get('/apertura/semestre', 'AperturaSemestreController@semestre');
    Route::resource('trabajador.horario_disponible', 'Web\Trabajador\HorariosDisponiblesController');

    Route::get('test/qr-code', 'TestController@qrCodeTest');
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

Route::group(['middleware' => ['auth:admin']], function () {
    Route::get('escuelas/accesos', 'Web\Admin\EscuelaAccesosController@index')
        ->name('escuelas.accesos.index');
    Route::get('escuelas/formulas-vencidas', 'Web\Admin\FormulasVencidasReporteController@index')
        ->name('escuelas.formulas_vencidas.index');
    Route::get('escuelas/preactas-pendientes', 'Web\Admin\PreactasPendientesReporteController@index')
        ->name('escuelas.preactas_pendientes.index');
    Route::get('escuela/{escuela}/preactas-pendientes', 'Web\Escuela\PreactasPendientesController@index')
        ->name('escuela.preactas_pendientes.index');
    Route::post('escuela/{escuela}/preactas-pendientes/{cursoProgramado}/autorizar', 'Web\Escuela\PreactasPendientesController@autorizar')
        ->name('escuela.preactas_pendientes.autorizar');
    Route::delete('escuela/{escuela}/preactas-pendientes/{cursoProgramado}/autorizar', 'Web\Escuela\PreactasPendientesController@revocar')
        ->name('escuela.preactas_pendientes.revocar');
    Route::get('escuelas/validacion_horario', 'Web\Escuela\ValidacionHorarioEscuelasController@index')
        ->name('escuelas.validacion_horario.index');
    Route::get('escuelas/procesos', 'Web\Escuela\EscuelaProcesosController@index')
        ->name('escuelas.procesos.index');

    Route::get('ambientes/asignacion', 'Web\Maestros\AmbienteAsignacionController@index')
        ->name('ambientes.asignacion.index');
    Route::get('ambientes/reporte', 'Web\Maestros\AmbienteAsignacionReporteController@index')
        ->name('ambientes.reporte.index');
    Route::post('ambientes/reporte', 'Web\Maestros\AmbienteAsignacionReporteController@pdf')
        ->name('ambientes.reporte.pdf');
    Route::get('ambientes/create', 'Web\Maestros\AmbienteController@create')
        ->name('ambientes.create');
    Route::get('ambientes/{sede}/{ambiente}/edit', 'Web\Maestros\AmbienteController@edit')
        ->name('ambientes.edit');
    Route::get('ambientes', 'Web\Maestros\AmbienteController@index')
        ->name('ambientes.index');

    Route::resource('duraciones', 'Web\Maestros\DuracionController', [
        'except' => ['show'],
    ]);

    Route::get('normalizar-matricula', 'Web\Maestros\NormalizarMatriculaController@index')
        ->name('normalizar_matricula.index');
    Route::post('normalizar-matricula', 'Web\Maestros\NormalizarMatriculaController@ejecutar')
        ->name('normalizar_matricula.ejecutar');
});

