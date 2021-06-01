<?php
/**
 * Created by PhpStorm.
 * User: Jorge
 * Date: 18/09/2016
 * Time: 17:49
 */


/**
 * Autentificación
 */

Route::get('login', ['as' => 'auth.login', 'uses' => 'Auth\AuthController@showLoginForm']);
Route::post('login', ['as' => 'auth.login', 'uses' => 'Auth\AuthController@login']);
Route::get('logout', ['as' => 'auth.logout', 'uses' => 'Auth\AuthController@logout']);

/*
Route::get('register', ['as' => 'auth.register', 'uses' => 'Auth\AuthController@showRegistrationForm']);
Route::post('register', ['as' => 'auth.register', 'uses' => 'Auth\AuthController@register']);

// Password Reset Routes...
Route::get('password/reset/{token?}', ['as' => 'auth.password.reset', 'uses' => 'Auth\PasswordController@showResetForm']);
Route::post('password/email', ['as' => 'auth.password.email', 'uses' => 'Auth\PasswordController@sendResetLinkEmail']);
*/
Route::get('password/reset', ['as' => 'auth.password.reset', 'uses' => 'Auth\PasswordController@firstChange']);
Route::post('password/reset', ['as' => 'auth.password.reset', 'uses' => 'Auth\PasswordController@saveFirstChange']);

/**
 * Rutas generales sin autentificación.
 */

Route::get('/', 'HomeController@index');
Route::get('/landing', function () {
    return view('auth.redirect');
});

Route::get('dashboard/admin','Web\DashboardController@admin')->name('dashboard.admin');
Route::get('dashboard/jefatura','Web\DashboardController@jefatura')->name('dashboard.jefatura');
Route::get('dashboard/coordinador','Web\DashboardController@coordinador')->name('dashboard.coordinador');

/* Route::get('/gracias', function () {
     return view('pages.gracias');
 });

 Route::get('/test', 'TestController@test');
 Route::resource('inscripcion', 'InscripcionController');
*/

/**
 * Temporales
 */
Route::group(['middleware' => ['auth:admin,docente,alumno']], function () {
    Route::resource('encuesta', 'EncuestaDocenteController');
    Route::resource('reforzamiento.horario', 'Web\Reforzamiento\HorarioController');
});

Route::resource('escuela.plancurricular', 'PlanCurricularController');



Route::group(['middleware' => ['web']], function () {

    // Route::resource('posts', 'PostsController');
    Route::get('departamento', 'UbigeoController@departamento');
    Route::get('provincia/{departamento}', 'UbigeoController@provincia');
    Route::get('distrito/{provincia}', 'UbigeoController@distrito');
});

Route::group(['prefix' => 'evaluaciones','middleware' => ['auth:admin,docente,alumno']], function () {
    Route::resource('evaluacion', 'Web\Evaluacion\EvaluacionController');
    Route::resource('emprendedores', 'Web\Evaluacion\EmprendedorController');
    Route::resource('progreso', 'Web\Evaluacion\ProgresoController');

    Route::resource('tecnologias', 'Web\Evaluacion\TecnologiasDigitalesController');
    Route::resource('ficha_docente', 'Web\Evaluacion\FichaDocenteController');
    Route::resource('necesidades_capacitacion', 'Web\Evaluacion\NecesidadesCapacitacionController');
    Route::resource('actualizacion_datos', 'Web\Evaluacion\ActualizacionDatosController');
    Route::resource('entrega_datos_moviles', 'Web\Evaluacion\EntregaDatosMovilesController');
    Route::resource('renovacion_datos_moviles', 'Web\Evaluacion\RenovacionDatosMovilesController');
    Route::resource('autoevaluacion_campus', 'Web\Evaluacion\AutoevaluacionCampusController');
});