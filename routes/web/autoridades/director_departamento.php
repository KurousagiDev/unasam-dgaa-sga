<?php

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('departamento/{departamentoacademico}/formula', 'ReporteDirectorDepartamentoController@formula')->name('director_departamento.formula');
    Route::resource('revisionformula', 'RevisionFormulaController');
    Route::get('departamento/{departamentoacademico}/mismodocente/alternativas', 'ReporteDirectorDepartamentoController@alternativasMismoDocente')->name('departamento.report.alternativas_mismodocente');
    Route::get('departamento/{departamentoacademico}/mismodocente', 'ReporteDirectorDepartamentoController@alternativasMismoDocenteShow')->name('departamento.report.alternativas_mismodocente.show');

    Route::resource('departamento.ajuste', 'Programacion\Departamentos\AjusteCargaController');
    Route::resource('departamento.actas', 'Web\Departamento\Supervision\ActasController');
    Route::resource('departamento.encuesta_academica', 'Web\Departamento\EncuestaController');
    Route::resource('encuesta_academica', 'Web\Departamento\EncuestaController');
    Route::resource('departamento', 'Web\Departamento\DepartamentoController');
    Route::resource('departamento.horario', 'Web\Departamento\HorarioController');
    Route::get('departamento/{departamento}/carga/imprimir', 'Web\Departamento\CargaController@create_print')->name('departamento.carga.imprimir');

    Route::resource('escuela.dni', 'Web\Escuela\DniController');

    /**
     * Distribución de carga académica
     */
    Route::get('departamento/{departamento}/procesos/carga_academica', 'Web\Departamento\ProcesosController@carga_academica')->name('departamento.procesos.carga_academica');
    Route::resource('departamento.requerimiento_materia', 'Web\Departamento\RequerimientoMateriaController');
    Route::resource('departamento.carga', 'Web\Departamento\CargaController');

    /**
     * Supervisión de cumplimiento de ingreso de recursos al SGA
     */
    Route::get('departamento/{departamento}/procesos/cumplimiento', 'Web\Departamento\ProcesosController@cumplimiento')->name('departamento.procesos.cumplimiento');
    Route::resource('departamento.cumplimiento', 'Web\Departamento\Supervision\CumplimientoController');

});


Route::group(['middleware' => ['web', 'auth:admin'], 'prefix' => 'nivelacion'], function () {
    Route::resource('departamento.precarga', 'Programacion\Departamentos\CargaController');
    Route::resource('departamento.carga', 'Nivelacion\Departamentos\CargaController');
    Route::resource('boletas', 'Nivelacion\BoletaController');
});
Route::group(['prefix' => 'supervision', 'middleware' => ['web', 'auth:admin']], function () {
    Route::resource('s06', 'Web\Supervision\S06Controller');
});
