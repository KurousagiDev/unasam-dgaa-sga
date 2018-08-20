<?php

//Route::resource('lugar', 'Maestros\LugarController');

Route::group(['middleware' => ['auth:admin']], function () {

    Route::resource('cursos', 'Api\Maestros\CursoController');
    Route::resource('cursoprogramado', 'Api\Maestros\CursoProgramadoController');
    Route::resource('departamento.cursos', 'Api\Maestros\DepartamentoCursoController');
    Route::resource('trabajador.horario', 'Api\Maestros\TrabajadorController');
    Route::resource('escuela.ambientes', 'Api\Maestros\AmbienteController');

    Route::resource('modulo', 'Api\Maestros\ModuloController');

    Route::resource('departamento.cumplimiento', 'Api\Departamento\Supervision\CumplimientoController');
    Route::resource('departamento.actas', 'Api\Departamento\Supervision\ActasController');
    Route::resource('departamento.requerimiento_materia', 'Api\Departamento\RequerimientoMateriaController');
    Route::resource('departamento.carga', 'Api\Departamento\CargaController');
    Route::resource('departamento.integrados', 'Api\Departamento\Carga\IntegrarController');
    Route::resource('riesgo_academico', 'Api\Escuela\RiesgoAcademicoController');

    Route::resource('escuela.carga', 'Api\Escuela\CargaController');


});

Route::group(['middleware' => ['auth:admin,docente,alumno']], function () {
    Route::resource('semestres', 'SemestreController');
    Route::resource('sondeo', 'Api\Alumno\SondeoController');
    Route::resource('respuesta', 'Api\Alumno\RespuestaController');
    Route::resource('pregunta', 'Api\Misc\PreguntaController');
});


/**
 * Directores de escuela
 */
Route::group(['middleware' => ['auth:admin']], function () {
    Route::resource('escuela', 'Api\Escuela\EscuelaController');
    Route::resource('escuela.encuesta', 'Api\Escuela\EncuestaController');
    Route::resource('escuela.alumnos', 'Api\Escuela\AlumnosController');
    Route::resource('escuela.cambio_grupos', 'Api\Escuela\CambioGruposController');

    Route::resource('escuela.requerimientos', 'Api\Escuela\RequerimientoMateriaController');

    Route::resource('escuela.horario', 'Api\Escuela\HorarioController');
    Route::resource('escuela.validacion_horario', 'Api\Escuela\ValidacionHorarioController');
    Route::resource('escuela.inconsistencias', 'Api\Escuela\InconsistenciasController');
    Route::resource('escuela.distribucion', 'Api\Escuela\DistribucionHorarioController');

    Route::get('horario/curso/{curso}', 'Api\Escuela\HorarioController@secciones');

    /**
     * Supervisiones
     */

    Route::group(['prefix' => 'supervision', 'middleware' => ['director_escuela']], function () {
        Route::resource('escuela.s04', 'Api\Supervision\S04Controller');
    });
});


/**
 * Alumnos
 */

Route::group(['middleware' => ['auth:admin']], function () {
    Route::resource('alumnos', 'Api\Alumno\AlumnosController');
});
Route::group(['middleware' => ['auth:admin,alumno']], function () {
    Route::resource('alumno.cuadro_meritos', 'Api\Alumno\CuadroMeritosController');
    Route::resource('alumno.verificacion', 'Api\Alumno\VerificacionController');
    Route::resource('alumno.matricula', 'Api\Alumno\MatriculaController');


});


/**
 * Secretarios de facultad
 */
Route::group(['middleware' => ['auth:admin']], function () {
    Route::resource('resolucion', 'Api\Resolucion\ResolucionController');
});


Route::group(['middleware' => ['administrador']], function () {

});

Route::get('indicadores/{semestre}', 'ReporteController@indicadores_api')->name('api.indicadores.index');

