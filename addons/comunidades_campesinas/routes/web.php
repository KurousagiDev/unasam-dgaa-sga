<?php

/**
 * --------------------------------------------------------------------------
 * Comunidades Campesinas
 * --------------------------------------------------------------------------
 *
 * Rutas para el Sistema de Información para el Seguimiento de Estudiantes Ingresantes por Convenio de Comunidades Campesinas
 *
 */

use Illuminate\Support\Facades\Route;

// Ruta principal
Route::get('/', 'DashboardController@index')->name('dashboard');


// Grupo de rutas para el Módulo de Escuelas Profesionales
Route::group(['prefix' => 'escuelas', 'as' => 'escuelas.'], function () {
    Route::get('ingresantes', 'ReportesEscuelasController@ingresantes')->name('ingresantes');
    Route::get('distribucion-geografica', 'ReportesEscuelasController@distribucionGeografica')->name('distribucion-geografica');
    Route::get('rendimiento-academico', 'ReportesEscuelasController@rendimientoAcademico')->name('rendimiento-academico');
    //Route::get('continuidad-deserciones', 'ReportesEscuelasController@continuidadDeserciones')->name('continuidad-deserciones');
    //Route::get('apoyos-institucionales', 'ReportesEscuelasController@apoyosInstitucionales')->name('apoyos-institucionales');
    Route::get('alertas-academicas', 'ReportesEscuelasController@alertasAcademicas')->name('alertas-academicas');
    Route::get('duracion-promedio', 'ReportesEscuelasController@duracionPromedio')->name('duracion-promedio');
});

// Grupo de rutas para el Módulo de Seguimiento Individual
Route::group(['prefix' => 'alumnos', 'as' => 'alumnos.'], function () {
    Route::get('/', 'EstudiantesController@index')->name('index');
    Route::get('{id}', 'EstudiantesController@ficha')->name('ficha');
});

// Grupo de rutas para el Módulo de Alertas y Riesgos Académicos
Route::group(['prefix' => 'alertas', 'as' => 'alertas.'], function () {
    Route::get('ppa-critico', 'AlertasController@ppaCritico')->name('ppa-critico');
    Route::get('sin-matricula', 'AlertasController@sinMatricula')->name('sin-matricula');
    Route::get('bajo-avance', 'AlertasController@bajoAvance')->name('bajo-avance');
    Route::get('perdida-cursos', 'AlertasController@perdidaCursos')->name('perdida-cursos');
});


