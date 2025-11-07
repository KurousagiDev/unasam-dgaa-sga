<?php

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::resource('revisionformula', 'RevisionFormulaController');
    Route::get('departamento/{departamentoacademico}/mismodocente/alternativas', 'ReporteDirectorDepartamentoController@alternativasMismoDocente')->name('departamento.report.alternativas_mismodocente');
    Route::get('departamento/{departamentoacademico}/mismodocente', 'ReporteDirectorDepartamentoController@alternativasMismoDocenteShow')->name('departamento.report.alternativas_mismodocente.show');

    Route::resource('departamento.ajuste', 'Programacion\Departamentos\AjusteCargaController');
    Route::resource('departamento.actas', 'Web\Departamento\Supervision\ActasController');
    Route::resource('departamento.encuesta_academica', 'Web\Departamento\EncuestaController');
    Route::resource('encuesta_academica', 'Web\Departamento\EncuestaController');
    Route::resource('departamento.horario', 'Web\Departamento\HorarioController');
    Route::get('departamento/{departamento}/carga/imprimir', 'Web\Departamento\CargaController@create_print')->name('departamento.carga.imprimir');

    Route::resource('escuela.dni', 'Web\Escuela\DniController');
    Route::resource('escuela.voucher', 'Web\Escuela\VoucherController');


    /**
     * Distribución de carga académica
     */
    Route::get('departamento/{departamento}/procesos/carga_academica', 'Web\Departamento\ProcesosController@carga_academica')->name('departamento.procesos.carga_academica');
    Route::resource('departamento.requerimiento_materia', 'Web\Departamento\RequerimientoMateriaController');

    Route::get('departamentos/carga/cambios', 'Web\Departamento\CargaController@prepararCambioCarga')->name('departamentos.carga.cambios.index');
    Route::patch('departamentos/carga/cambios', 'Web\Departamento\CargaController@ejecutarCambioCarga')->name('departamentos.carga.cambios.update');


    Route::get('departamentos/{departamento}/trabajador_semestre', 'Web\Departamento\TrabajadorSemestreController@index');

    //Nueva carga a partir de 2023-1 - Migrado de Dev-Carga
    Route::get('departamento/cargas/mensual/crear', 'Web\CursoModalidadDictadoController@createMensual')->name('departamento.cargas.createMensual');
    Route::get('departamento/cargas/mensual/cursos', 'Web\CursoModalidadDictadoController@getCursosMensuales')->name('departamento.cargas.cursosMensuales');
    Route::get('departamento/cargas/mensual/gestionar', 'Web\CursoModalidadDictadoController@gestionarCargaMensual')->name('departamento.cargas.gestionarMensual');
    Route::get('departamento/cargas/{departamento}/crear', 'Web\CargaController@create')->name('departamento.cargas.create');
    
    // Gestión de modalidad de dictado (mensual/semestral)
    Route::get('curso-modalidad-dictado', 'Web\CursoModalidadDictadoController@index')->name('curso-modalidad-dictado.index');
    Route::get('curso-modalidad-dictado/curriculas', 'Web\CursoModalidadDictadoController@getCurriculas')->name('curso-modalidad-dictado.curriculas');
    Route::get('curso-modalidad-dictado/cursos', 'Web\CursoModalidadDictadoController@getCursos')->name('curso-modalidad-dictado.cursos');
    Route::post('curso-modalidad-dictado/guardar', 'Web\CursoModalidadDictadoController@guardarModalidad')->name('curso-modalidad-dictado.guardar');
    
    //TODO - Antigua carga, obsolencia planeada
    Route::resource('departamento.carga', 'Web\Departamento\CargaController');
    Route::resource('departamento.integracion', 'Web\Departamento\IntegracionController');

    /**
     * Supervisión de cumplimiento de ingreso de recursos al SGA
     */
    Route::get('departamento/{departamento}/procesos/cumplimiento', 'Web\Departamento\ProcesosController@cumplimiento')->name('departamento.procesos.cumplimiento');
    Route::get('departamento/cumplimiento_notas', 'Web\Departamento\Supervision\CumplimientoController@indexNotasTodo')->name('departamento.cumplimiento.indexNotasTodo');
    Route::get('departamento/{departamento}/cumplimiento_notas', 'Web\Departamento\Supervision\CumplimientoController@indexNotas')->name('departamento.cumplimiento.indexNotas');
    Route::get('departamento/{departamento}/cumplimiento_notas/{semestre}', 'Web\Departamento\Supervision\CumplimientoController@showNotas')->name('departamento.cumplimiento.showNotas');
    Route::get('departamento/{departamento}/cumplimiento2', 'Web\Departamento\Supervision\CumplimientoController@index2')->name('departamento.cumplimiento.index2');
    Route::get('departamento/{departamento}/cumplimiento2/{semestre}', 'Web\Departamento\Supervision\CumplimientoController@show2')->name('departamento.cumplimiento.show2');
    Route::resource('departamento.cumplimiento', 'Web\Departamento\Supervision\CumplimientoController');

    /**
     * Sílabos
     */
    Route::get('departamento/{departamento}/silabos', 'Web\Departamento\SilabosController@index')->name('departamento.silabos.index');
   /**
     * Validación de fórmulas - TODO: No sirve más, antiguo, reemplazado por Sílabos
     */
    //Route::resource('departamento.formula', 'Web\Departamento\ValidacionFormulasController');

    /**
     * Reportes
     */
    Route::get('departamento/{departamento}/cursos', 'Web\Departamento\ReportesController@cursos')->name('departamento.reportes.cursos');



    Route::resource('departamento', 'Web\Departamento\DepartamentoController');
});


Route::group(['middleware' => ['web', 'auth:admin'], 'prefix' => 'nivelacion'], function () {
    Route::resource('departamento.precarga', 'Programacion\Departamentos\CargaController');
    Route::resource('departamento.carga', 'Nivelacion\Departamentos\CargaController');
    Route::resource('boletas', 'Nivelacion\BoletaController');
});
Route::group(['prefix' => 'supervision', 'middleware' => ['web', 'auth:admin']], function () {
    Route::resource('s06', 'Web\Supervision\S06Controller');
});
/**
 * Uso de asistencia
 */
Route::get('departamento/{departamento}/asistencia/{semestre}','Web\Departamento\AsistenciaController@show')->name('departamento.asistencia.show');
Route::get('departamento/{departamento}/asistencia/{semestre}/trabajador/{trabajador}','Web\Departamento\AsistenciaController@ver_detalle')->name('departamento.asistencia.detalle');

/**
 * Uso de sva
 */
Route::get('departamento/{departamento}/sva/{semestre_id}','Web\Departamento\SvaController@show')->name('departamento.sva.show');


Route::get('departamento/{departamento}/analisis_no_presencial', 'Web\Escuela\AdaptacionNoPresencialController@departamento')->name('departamento.analisis_no_presencial');
