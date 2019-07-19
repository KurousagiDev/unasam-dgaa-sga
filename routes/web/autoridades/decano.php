<?php
Route::group(['middleware' => ['web', 'auth:admin']], function () {

    /**
     * planes de estudio
     */
    Route::get('facultad/{facultad}/planes/', 'Web\Facultad\DecanoController@index')->name('app.facultad.plan.index');
    /**
     * Materias solicitadas
     */
    Route::get('facultad/{facultad}/materias/{semestre}', 'Web\Facultad\DecanoController@requeridos')->name('app.facultad.materias.materias_escuela');

});

