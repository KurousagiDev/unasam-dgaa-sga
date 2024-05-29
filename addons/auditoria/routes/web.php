<?php


Route::get('preactas', 'PreactasController@index');
Route::get('preactas/{curso_programado}', 'PreactasController@show');
Route::get('preactas/{curso_programado}/data', 'PreactasController@data')->name('preactas.data');
