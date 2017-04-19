<?php
/**
 * Created by PhpStorm.
 * User: Jaime Correa
 * Date: 25/11/2016
 * Time: 12:44
 */
Route::resource('lugar', 'Maestros\LugarController');
Route::resource('cursos', 'Api\Maestros\CursoController');
Route::resource('trabajador.horario', 'Api\Maestros\TrabajadorController');

Route::resource('modulo', 'Api\Maestros\ModuloController');