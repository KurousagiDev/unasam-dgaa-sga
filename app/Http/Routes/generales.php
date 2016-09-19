<?php
/**
 * Created by PhpStorm.
 * User: Jorge
 * Date: 18/09/2016
 * Time: 17:49
 */

/**
 * Rutas generales sin autentificación.
 */

Route::auth();
Route::get('/', 'HomeController@index');
Route::get('/landing', function () {
    return view('auth.redirect');
});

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
    Route::resource('escuela.horario', 'HorarioController');
    Route::resource('escuela.plancurricular', 'PlanCurricularController');
});