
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

use Illuminate\Support\Facades\Route;

Route::get('/', 'ApiController@index')->name('index');
Route::get('/monitoreo', 'ApiController@monitoreo')->name('index');
Route::get('escuelas', 'ApiController@indexEscuelas')->name('index.escuela');
Route::get('departamentos', 'ApiController@indexDepartamento')->name('index.departamento');



Route::group(['prefix' => 'api', 'as' => 'api.', /*'middleware' => ['web', 'auth:admin']*/], function () {

   Route::get('egresados', 'ApiController@egresados')->name('egresados');
   Route::get('egresados2/{egresado}', 'ApiController@egresado')->name('egresado');
});

/**
 * Admisión.
 */

Route::group(['prefix' => 'admision', 'as' => 'admision.', 'middleware' => ['web', 'auth:admin']], function () {
   Route::get('/', 'AdmisionController@index')->name('index');
   Route::get('/monitoreo', 'AdmisionController@monitoreo')->name('monitoreo');
   Route::get('postulantes', 'AdmisionController@postulantes')->name('postulantes');
   Route::get('postulantes/{postulante}', 'AdmisionController@postulante')->name('postulante');
   Route::get('ingresantes', 'AdmisionController@ingresantes')->name('ingresantes');
   Route::get('ingresantes/{ingresante}', 'AdmisionController@ingresante')->name('ingresante');
   Route::get('vacantes', 'AdmisionController@vacantes')->name('vacantes');
   Route::get('orden_merito', 'AdmisionController@postulantes')->name('orden_merito');

   
   Route::get('escuelas', 'AdmisionController@indexEscuelas')->name('index.escuela');
   Route::get('escuelas/postulantes', 'AdmisionController@postulantesEscuela')->name('postulantes.escuela');
   Route::get('escuelas/no_ingresantes', 'AdmisionController@noIngresantesEscuela')->name('no_ingresantes.escuela');
   Route::get('escuelas/ingresantes', 'AdmisionController@ingresantesEscuela')->name('ingresantes.escuela');
});

/**
 * Egresados.
 */

Route::group(['prefix' => 'egresados', 'as' => 'egresados.', 'middleware' => ['web', 'auth:admin']], function () {
   Route::get('/', 'EgresadosController@index')->name('index');
   Route::get('/monitoreo', 'EgresadosController@monitoreo')->name('monitoreo');
   Route::get('bachilleres', 'EgresadosController@bachilleres')->name('bachilleres');
   Route::get('estudiantes', 'EgresadosController@estudiantes')->name('estudiantes');
   Route::get('estudiantes/{estudiante}', 'EgresadosController@estudiante')->name('estudiante');

   Route::get('escuelas', 'EgresadosController@indexEscuelas')->name('index.escuela');
   Route::get('escuelas/bachilleres', 'EgresadosController@bachilleresEscuela')->name('escuela.bachilleres');
   Route::get('escuelas/estudiantes', 'EgresadosController@estudiantesEscuela')->name('escuela.estudiantes');
});

/**
 * Comedor.
 */
Route::group(['prefix' => 'comedor', 'as' => 'comedor.', 'middleware' => ['web', 'auth:admin']], function () {
   Route::get('/', 'ComedorController@index')->name('index');
   Route::get('comensales', 'ComedorController@comensales')->name('comensales');
   Route::get('comensales/{comensal}', 'ComedorController@comensal')->name('comensal');

   Route::get('escuelas', 'ComedorController@indexEscuelas')->name('index.escuela');
   Route::get('escuelas/comensales', 'ComedorController@comensalesEscuela')->name('escuela.comensales');
});

/**
 * Comedor.
 */
Route::group(['prefix' => 'fichas', 'as' => 'fichas.', 'middleware' => ['web', 'auth:admin']], function () {
   Route::get('/', 'FichasController@index')->name('index');
   Route::get('estudiantes', 'FichasController@estudiantes')->name('estudiantes');
});

/**
 * Campus.
 */
Route::group(['prefix' => 'campus', 'as' => 'campus.', 'middleware' => ['web', 'auth:admin']], function () {
   Route::get('/', 'CampusController@index')->name('index');

   Route::get('escuelas', 'CampusController@indexEscuela')->name('escuela.index');
   Route::get('departamentos', 'CampusController@indexDepartamento')->name('departamento.index');
});

/**
 * Tesorería.
 */
Route::group(['prefix' => 'tesoreria', 'as' => 'tesoreria.', 'middleware' => ['web', 'auth:admin']], function () {
   Route::get('/', 'TesoreriaController@index')->name('index');
   Route::get('/monitoreo', 'TesoreriaController@monitoreo')->name('monitoreo');

   Route::get('escuelas', 'TesoreriaController@indexEscuela')->name('escuela.index');
});
