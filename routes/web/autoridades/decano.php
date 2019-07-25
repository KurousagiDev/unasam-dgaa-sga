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
    /**
     * Materias aperturadas
     */
    Route::get('facultad/{facultad}/materias/{semestre}/aperturadas', 'Web\Facultad\DecanoController@aperturadas')->name('app.facultad.materias.materias_departamento');
    /**
     * Distribucion semanal de horas
     */
    Route::get('facultad/{facultad}/distribucion/{semestre}', 'Web\Facultad\DecanoController@distribucion')->name('app.facultad.horarios.distribucion');
    /**
     * Horarios
     */
    Route::get('facultad/horarios', 'Web\Facultad\DecanoController@horario')->name('app.facultad.horarios.index');
    /**
     * Modificaciones de horarios
     */
    Route::get('facultad/{facultad}/modificaciones/{semestre}', 'Web\Facultad\DecanoController@modificacion')->name('app.facultad.horarios.modificaciones');

});

