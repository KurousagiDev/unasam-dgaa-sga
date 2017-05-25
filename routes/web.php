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
require 'web/generales.php';

/**
 * Alumnos
 */
require 'web/alumnos.php';

/**
 * Docentes
 */
require 'web/docentes.php';

/**
 * Administradores
 *
 */
require 'web/autoridades.php';

/**
 * Reportes
 */
require 'web/reportes.php';

/**
 * Certificados
 */

Route::group(['prefix' => 'certificados', 'middleware' => ['administrador']], function () {
    // Route::resource('solicitudes', 'Certificados\Admin\SolicitudController');
    Route::resource('alumno.solicitudes', 'Certificados\Alumno\SolicitudController');
});


/**
 * Autenticación
 */
Route::group(['middleware' => ['administrador']], function () {
    Route::resource('user.permiso', 'UserPermisoController');
    Route::resource('rol.permiso', 'RolPermisoController');
    Route::resource('rol', 'RoleController');
    Route::resource('permiso', 'PermisoController');
});

/**
 * Trabajadores.
 */

Route::group(['middleware' => ['web', 'auth:admin,docente']], function () {
    Route::resource('trabajador', 'TrabajadorController');
    Route::resource('carga', 'Web\Departamento\CargaController');
    Route::resource('riesgo_academico', 'Web\Escuela\RiesgoAcademicoController');

    // Route::resource('trabajador', 'Web\Trabajador\TrabajadorController');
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

    // Route::resource('posts', 'PostsController');
    Route::get('departamento', 'UbigeoController@departamento');
    Route::get('provincia/{departamento}', 'UbigeoController@provincia');
    Route::get('distrito/{provincia}', 'UbigeoController@distrito');
});

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('escuela/{escuela}/matricula/proyeccion', 'ResumenMatriculaController@proyeccion')->name('escuela.matricula.proyeccion');


});


/**
 * Maestros
 */
Route::group(['middleware' => ['web', 'auth:admin']], function () {

    //Solo Semestre->No mover ^
    //  Route::resource('semestre', 'SemestreController');

    Route::get('padron/general', 'PadronController@general');
    Route::get('padron/especifico', 'PadronController@especifico');
    Route::get('padron/guia', 'PadronController@alumnosCurso');
    Route::get('indicadores/silabos/por_semana/{semestre}', 'IndicadorController@silabosPorSemana');
});

Route::delete('semestres', 'Maestros\SemestreController@delete');
Route::resource('semestres', 'Maestros\SemestreController');

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('test', 'TestController@test');
    Route::get('api/test', 'TestController@api');
});

//Route::resource('lugar', 'Maestros\LugarController');
Route::get('reportes', 'ReporteController@index');
Route::get('desaprobados/general', 'ReporteController@desaprobadosGeneral');

Route::get('test2', 'TestController@test2');

