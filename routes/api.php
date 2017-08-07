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
    Route::resource('departamento.carga', 'Api\Departamento\CargaController');
    Route::resource('riesgo_academico', 'Api\Escuela\RiesgoAcademicoController');

});

Route::group(['middleware' => ['auth:admin,docente,alumno']], function () {
    Route::resource('semestres', 'SemestreController');
    Route::resource('sondeo', 'Api\Alumno\SondeoController');
    Route::resource('respuesta', 'Api\Alumno\RespuestaController');
    Route::resource('pregunta', 'Api\Misc\PreguntaController');
});


