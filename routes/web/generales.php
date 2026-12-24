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


Route::group(['middleware' => ['web']], function () {
    Route::get('login2', ['as' => 'auth.login', 'uses' => 'Auth\AuthController@showLoginForm2']);
    Route::get('login', ['as' => 'auth.login2', 'uses' => 'Auth\AuthController@showLoginForm']);
    Route::post('login', ['as' => 'auth.login', 'uses' => 'Auth\AuthController@login']);
    Route::get('logout', ['as' => 'auth.logout', 'uses' => 'Auth\AuthController@logout']);

    // Nuevas rutas 2fa
    Route::group(['middleware' => ['web', 'auth:admin,docente']], function () {
        Route::get('/2fa/registrar', 'TwoFactorController@registerDevice')->name('2fa.register-device');
        Route::post('/2fa/registrar/dispositivo', 'TwoFactorController@storeTrustedDevice')->name('2fa.register-device.store');
        Route::post('/2fa/registrar/activar', 'TwoFactorSetupController@enable')->name('2fa.register-device.enable');
        Route::post('/2fa/registrar/desactivar', 'TwoFactorSetupController@disable')->name('2fa.register-device.disable');
        Route::delete('/2fa/dispositivos/{id}', 'TwoFactorController@revokeDevice')->name('2fa.devices.revoke');
        Route::delete('/2fa/dispositivos', 'TwoFactorController@revokeAllDevices')->name('2fa.devices.revoke-all');
    });

    // Challenge (después de login)
    Route::group(['middleware' => ['web', 'auth:admin,docente']], function () {
        Route::get('/2fa/challenge', 'TwoFactorController@showChallenge');
        Route::post('/2fa/challenge', 'TwoFactorController@verifyChallenge');
    });

    // Setup (pantalla para activar 2FA)
    Route::group(['middleware' => ['web', 'auth:admin']], function () {
        Route::get('/2fa/security', 'TwoFactorSetupController@showSetup');
        Route::post('/2fa/security/enable', 'TwoFactorSetupController@enable');
        Route::post('/2fa/security/disable', 'TwoFactorSetupController@disable');
    });

});



/*
Route::get('register', ['as' => 'auth.register', 'uses' => 'Auth\AuthController@showRegistrationForm']);
Route::post('register', ['as' => 'auth.register', 'uses' => 'Auth\AuthController@register']);

// Password Reset Routes...
Route::get('password/reset/{token?}', ['as' => 'auth.password.reset', 'uses' => 'Auth\PasswordController@showResetForm']);
Route::post('password/email', ['as' => 'auth.password.email', 'uses' => 'Auth\PasswordController@sendResetLinkEmail']);
*/
Route::get('password/reset', ['as' => 'auth.password.reset', 'uses' => 'Auth\PasswordController@firstChange']);
Route::post('password/reset', ['as' => 'auth.password.reset', 'uses' => 'Auth\PasswordController@saveFirstChange']);

Route::get('password/{user}/reset', ['as' => 'auth.password.reset_user', 'uses' => 'Auth\PasswordController@firstChangeUser']);
Route::get('password/{user}/reset/new', ['as' => 'auth.password.reset_user_new', 'uses' => 'Auth\PasswordController@firstChangeNewUser']);
Route::post('password/{user}/reset', ['as' => 'auth.password.reset_user', 'uses' => 'Auth\PasswordController@saveFirstChangeUser']);
Route::post('password/{user}/reset/new', ['as' => 'auth.password.reset_user_new', 'uses' => 'Auth\PasswordController@saveFirstChangeNewUser']);

/**
 * Rutas generales sin autentificación.
 */

Route::get('/', 'HomeController@index');
Route::get('/home', function () {
    return view('landing.home');
});
Route::get('/sobre-nosotros', function () {
    return view('landing.about');
});

Route::get('/comunicado', ['as' => 'comunicado', 'uses' => 'PagesController@comunicado']);

Route::get('/licenciamiento-reportes', 'PagesController@reportes');

 Route::get('/gracias', function () {
     return view('pages.gracias');
 });

/*
 Route::get('/test', 'TestController@test');
 Route::resource('inscripcion', 'InscripcionController');
*/

/**
 * Temporales
 */
Route::group(['middleware' => ['auth:admin,docente,alumno']], function () {
    Route::get('preferencias', 'Web\ConfiguracionController@preferencias');
    Route::patch('preferencias', 'Web\ConfiguracionController@updatePreferencias');
    Route::patch('preferencias/tema', 'Web\ConfiguracionController@updatePreferenciasTema');

    Route::get('ejemplos/chartjs', function () {
        return view('pages.ejemplos.chartjs');
    })->name('ejemplos.chartjs');

    Route::get('ejemplos/chartjs-2', function () {
        return view('pages.ejemplos.chartjs_2');
    })->name('ejemplos.chartjs2');

    Route::get('dashboard/admin', 'Web\DashboardController@admin')->name('dashboard.admin');
    Route::get('dashboard/jefe_oci', 'Web\DashboardController@jefe_oci')->name('dashboard.jefe_oci');
    Route::get('dashboard/jefatura', 'Web\DashboardController@jefatura')->name('dashboard.jefatura');
    Route::get('dashboard/coordinador', 'Web\DashboardController@coordinador')->name('dashboard.coordinador');

    Route::resource('encuesta', 'EncuestaDocenteController');
    Route::get('encuesta2', 'EncuestaDocenteController@index2')->name('encuesta2.index');

    /*
    Route::resource('reforzamiento.horario', 'Web\Reforzamiento\HorarioController');*/
    //
});
Route::get('plancurricular/all', 'PlanCurricularController@all');

Route::resource('escuela.plancurricular', 'PlanCurricularController');



Route::group(['middleware' => ['web']], function () {

    // Route::resource('posts', 'PostsController');
    Route::get('departamento', 'UbigeoController@departamento');
    Route::get('provincia/{departamento}', 'UbigeoController@provincia');
    Route::get('distrito/{provincia}', 'UbigeoController@distrito');
});
