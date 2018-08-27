<?php

/**
 * Autenticación
 */
Route::group(['middleware' => ['administrador']], function () {
    Route::resource('user.permiso', 'UserPermisoController');
    Route::resource('rol.permiso', 'RolPermisoController');
    Route::resource('rol', 'RoleController');
    Route::resource('permiso', 'PermisoController');

    Route::get('/apertura/semestre', 'AperturaSemestreController@semestre');
    Route::resource('trabajador.horario_disponible','Web\Trabajador\HorariosDisponiblesController');

});

Route::group(['middleware' => ['administrador'], 'prefix' => 'indicadores'], function () {
    Route::resource('actas', 'Web\Indicadores\ActasController');
    Route::resource('cumplimiento_sga', 'Web\Indicadores\CumplimientoSGAController');
});


Route::group(['middleware' => ['administrador'], 'prefix' => 'minedu'], function () {
    Route::resource('matriculados', 'Web\Misc\MineduMatriculadosController@matriculados');
});




