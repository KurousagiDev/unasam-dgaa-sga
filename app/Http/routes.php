<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| This route group applies the "web" middleware group to every route
| it contains. The "web" middleware group is defined in your HTTP
| kernel and includes session state, CSRF protection, and more.
|
*/
/**
 * Rutas generales
 */
require 'Routes/generales.php';

/**
 * Alumnos
 */
require 'Routes/alumnos.php';

/**
 * Docentes
 */
require 'Routes/docentes.php';

/**
 * Administradores
 *
 * Bienestar Universitario
 */

Route::group(['middleware' => ['auth:admin', 'permiso:ficha_bienestar_alumno']], function () {
    Route::resource('ficha', 'FichaSocioeconomicaController');
    Route::resource('alumno.ficha', 'FichaAlumnoController');
});

/**
 * Reportes
 */
Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('report/fotos', 'ReporteEscuelaController@fotos_general')->name('report.alumno.fotos');
    Route::resource('foto', 'FotoController');
    Route::get('desaprobados', 'ReporteEscuelaController@desaprobados')->name('report.terceravez');
    Route::get('escuela/{escuela}/silabo', 'ReporteEscuelaController@silabo')->name('report.silabo');
    Route::get('alumno/{alumno}/reporte/cuartamatricula', 'ReporteAlumnoController@cuartaMatricula')->name('report.cuartaMatricula');
});



/**
 * Trabajadores.
 */


Route::group(['middleware' => ['web', 'auth:admin,docente']], function () {
    Route::resource('trabajador', 'TrabajadorController');
});

/**
 * Usuarios
 */

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::resource('user', 'UserController');
});


/**
 * Manual
 */

Route::group(['middleware' => ['web', 'auth:admin,docente']], function () {
    Route::get('manual', function () {
        return redirect(asset('res/ManualDocenteSIGA.pdf'));
    })->name('manual.show');
});

/**
 * APIs
 */

Route::group(['middleware' => ['web']], function () {

    Route::resource('posts', 'PostsController');
    Route::get('departamento', 'UbigeoController@departamento');
    Route::get('provincia/{departamento}', 'UbigeoController@provincia');
    Route::get('distrito/{provincia}', 'UbigeoController@distrito');
});

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('download/foto', 'FotoController@download');
    Route::get('escuela/{escuela}/matricula/proyeccion', 'ResumenMatriculaController@proyeccion')->name('escuela.matricula.proyeccion');


});

/**
 * Para directores de escuela
 */
Route::group(['middleware' => ['web', 'director_escuela']], function () {
    Route::resource('escuela.malla', 'MallaController');
    Route::get('escuela/{escuela}/matricula/comparacion', 'ResumenMatriculaController@comparacion')->name('escuela.matricula.comparacion');
    //Route::get('escuela/{escuela}/matricula/proyeccion', 'ResumenMatriculaController@proyeccion')->name('escuela.matricula.proyeccion');
    //Route::post('escuela/{escuela}/matricula/proyeccion', 'ResumenMatriculaController@store')->name('escuela.matricula.proyeccion.store');
    Route::resource('resolucion', 'ResolucionController');
    Route::get('escuela/{escuela}/riesgoacademico', 'ReporteDirectorEscuelaController@riesgoAcademico')->name('escuela.report.riesgoacademico');
    Route::get('mismodocente', 'ReporteDirectorEscuelaController@mismoDocente')->name('report.terceravez_mismodocente');
    Route::get('escuela/{escuela}/mismodocente/alternativas', 'ReporteDirectorEscuelaController@alternativasMismoDocente')->name('escuela.report.alternativas_mismodocente');
    Route::get('escuela/{escuela}/mismodocente', 'ReporteDirectorEscuelaController@alternativasMismoDocenteShow')->name('escuela.report.alternativas_mismodocente.show');
});


/**
 * Directores de Departamento
 */

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('departamento/{departamentoacademico}/formula', 'ReporteDirectorDepartamentoController@formula')->name('director_departamento.formula');
    Route::resource('revisionformula', 'RevisionFormulaController');
    Route::get('departamento/{departamentoacademico}/mismodocente/alternativas', 'ReporteDirectorDepartamentoController@alternativasMismoDocente')->name('departamento.report.alternativas_mismodocente');
    Route::get('departamento/{departamentoacademico}/mismodocente', 'ReporteDirectorDepartamentoController@alternativasMismoDocenteShow')->name('departamento.report.alternativas_mismodocente.show');

});


/**
 * Personal de OGE
 */
Route::group(['middleware' => ['web', 'personal_oge']], function () {
    Route::resource('docente', 'DocenteController');
});


/**
 * Maestros
 */
Route::group(['middleware' => ['web', 'auth:admin']], function () {

    //Solo Semestre->No mover ^
    Route::resource('semestre', 'SemestreController');

});
