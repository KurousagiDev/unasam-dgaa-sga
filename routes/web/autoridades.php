<?php
/**
 * Created by PhpStorm.
 * User: Jaime Correa
 * Date: 19/09/2016
 * Time: 9:42
 */

/**
 * Rutas accesibles exclusivamente para administradores
 *
 *
 * Bienestar Universitario
 */

Route::group(['middleware' => ['auth:admin,alumno']], function () {
    Route::resource('ficha', 'FichaSocioeconomicaController');
    Route::resource('alumno.ficha', 'FichaAlumnoController');
});


/**
 * Para directores de escuela
 */

require 'autoridades/director_escuela.php';

/**
 * Supervisión
 */
Route::group(['prefix' => 'supervision', 'middleware' => ['web', 'auth:admin']], function () {
    Route::resource('s07', 'Web\Supervision\S07Controller');
    Route::resource('departamento.s04', 'Web\Supervision\S04Controller');
    Route::resource('escuela.s05', 'Web\Supervision\S05Controller');
});




/**
 * Directores de Departamento
 */
require 'autoridades/director_departamento.php';

/**
 * Decanos
 */
require 'autoridades/decano.php';


/**
 * Secretarios de facultad
 */
Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::resource('resolucion', 'Web\Resolucion\ResolucionController');
});

/**
 * Personal de OGE
 */
Route::group(['middleware' => ['web', 'permisos']], function () {
    Route::get('docente/{departamentoAcademico}/export/{semestre}', 'DocenteController@export')->name('docente.export');
    Route::resource('docente', 'DocenteController');
    Route::get('download/silabo', 'SilaboController@export_index')->name('silabo.export.index');
    Route::post('download/silabo', 'SilaboController@export')->name('silabo.export');
    Route::get('download/{semestre}/foto', 'FotoController@download')->name('alumno.foto.export');

});
Route::get('actividad_semestral/departamento', 'ActividadSemestralController@indexDepartamento')->name('actividad_semestral.index');
Route::get('actividad_semestral/departamento/{departamento}', 'ActividadSemestralController@showDepartamento');
Route::get('actividad_semestral/{semestre}', 'ActividadSemestralController@showAll');
Route::get('download/dni', 'FotoController@downloadDni')->name('alumno.dni.export');


Route::resource('prorateo', 'ProrateoController');


/**
 * Jefes de laboratorio
 */

require 'autoridades/jefes_laboratorio.php';
require 'autoridades/asesoria_juridica.php';

/**
 * TODO
 * Clasificar
 */
Route::group(['middleware' => ['web', 'auth:admin']], function () {

    Route::resource('cursos', 'Maestros\CursoController');
    Route::get('procesos/general/cursos', 'Maestros\CursoController@gestionGeneral')->name('procesos.general.cursos');
    Route::get('procesos/general/cursos/horas-reales', 'Maestros\CursoController@horasReales')->name('procesos.general.cursos.horas_reales');
    Route::resource('ambiente.horario', 'Web\Ambiente\HorarioController');
    Route::get('ambiente/horario/{semestre}', 'Web\Ambiente\HorarioController@show2');
    Route::get('escuela/{escuela}/ambiente/{semestre}', 'Web\Ambiente\HorarioController@show3');

    Route::get('departamento/{departamento}/categoria_docente/{semestre}/edit', 'Web\Departamento\CategoriaDocenteController@edit');
    //Route::resource('modulo', 'Maestros\ModuloController');
});

Route::group(['middleware' => ['web', 'auth:admin,docente']], function () {
    Route::resource('actas', 'ActaController');
    Route::resource('variables', 'Actas\VariableController');
});
/*
Route::group(['prefix' => 'actas', 'middleware' => ['web','auth:admin']], function () {
    Route::get('cursos', 'Maestros\CursoController@index');
});
*/


