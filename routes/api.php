<?php
/**
 * Created by PhpStorm.
 * User: Jaime Correa
 * Date: 25/11/2016
 * Time: 12:44
 */
//Route::resource('lugar', 'Maestros\LugarController');
Route::resource('cursos', 'Api\Maestros\CursoController');
Route::resource('cursoprogramado', 'Api\Maestros\CursoProgramadoController');
Route::resource('departamento.cursos', 'Api\Maestros\DepartamentoCursoController');
Route::resource('trabajador.horario', 'Api\Maestros\TrabajadorController');
Route::resource('escuela.ambientes', 'Api\Maestros\AmbienteController');

Route::resource('modulo', 'Api\Maestros\ModuloController');


Route::group([], function () {
    Route::resource('departamento.cumplimiento', 'Api\Departamento\Supervision\CumplimientoController');
    Route::resource('carga', 'Api\Departamento\CargaController');
    Route::resource('riesgo_academico', 'Api\Escuela\RiesgoAcademicoController');
});