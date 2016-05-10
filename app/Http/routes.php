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

Route::group(['middleware' => ['web']], function () {
    Route::auth();
    Route::get('/', 'HomeController@index');
    Route::get('/test', 'MailtestController@send');
});


/**
 * Bienestar
 */
Route::group(['middleware' => ['web']], function () {
    Route::resource('ficha', 'FichaSocioeconomicaController');
    Route::resource('alumno.ficha', 'FichaAlumnoController');
});

/**
 * Silabos docentes
 */
Route::group(['middleware' => ['web']], function () {
    Route::resource('silabo', 'SilaboController');
    Route::resource('docente', 'DocenteController');
});

/**
 * Formulas y Notas
 */

Route::group(['middleware' => ['web']], function () {
    Route::resource('formula', 'FormulaController');
    Route::resource('nota', 'NotaController');
});

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::resource('semestre', 'SemestreController');
});

/**
 * APIs
 */

Route::group(['middleware' => ['web']], function () {

    Route::get('departamento', 'UbigeoController@departamento');
    Route::get('provincia/{departamento}', 'UbigeoController@provincia');
    Route::get('distrito/{provincia}', 'UbigeoController@distrito');
});

Route::get('test', function () {
    return view('report.test')->withDocente(\App\Docente::first());
});
