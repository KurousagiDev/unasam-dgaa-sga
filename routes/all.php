<?php

Route::group(['prefix' => 'asistencia'], function () {
    Route::get('client', 'Web\Asistencia\AsistenciaController@client');
    Route::get('course', 'Web\Asistencia\AsistenciaController@course');
    Route::post('start_session', 'Web\Asistencia\AsistenciaController@start_session');
    Route::get('unasist', 'Web\Asistencia\AsistenciaController@unasist');
});
