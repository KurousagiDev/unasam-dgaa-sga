<?php



/**
 * Indicadores de calidad
 */
Route::get('modulos/{modulo}', 'ModulosController@resolve');
Route::get('modulos/{modulo}/{detalle}', 'ModulosController@resolveDetail');
Route::get('modulos/{modulo}/detalle/{detalle}', 'ModulosController@resolveChild');
Route::resource('resultados','ResultadosController');
Route::resource('escalas','EscalasController');
Route::resource('criterios','CriteriosController');

Route::resource('preguntas','PreguntasController');

Route::get('capstone','CapstoneController@index');
Route::get('capstone/escuelas','CapstoneController@escuelas');
Route::get('capstone/{escuela}','CapstoneController@show');
Route::patch('capstone/{curso}','CapstoneController@update');


Route::get('evaluacion','EvaluacionController@index');
Route::get('evaluacion/verificacion','EvaluacionController@verificacion');
Route::get('evaluacion/resumen','EvaluacionController@resumen');