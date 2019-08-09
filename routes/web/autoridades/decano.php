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
     * Modificaciones de horarios
     */
    Route::get('facultad/{facultad}/modificaciones/{semestre}', 'Web\Facultad\DecanoController@modificacion')->name('app.facultad.horarios.modificaciones');
    /**
     * Silabos escuela
     */
    Route::get('facultad/{facultad}/silabo/{semestre}/escuelac', 'Web\Facultad\DecanoController@silabosC')->name('app.facultad.silabos_escuela.competencias');
    Route::get('facultad/{facultad}/silabo/{semestre}/escuelao', 'Web\Facultad\DecanoController@silabosO')->name('app.facultad.silabos_escuela.objetivos');
    /**
     * Silabos departamento
     */
    Route::get('facultad/{facultad}/silabo/{semestre}/departamentoc', 'Web\Facultad\DecanoController@silabosDC')->name('app.facultad.silabos_departamento.competencias');
    Route::get('facultad/{facultad}/silabo/{semestre}/departamento', 'Web\Facultad\DecanoController@silabosDO')->name('app.facultad.silabos_departamento.objetivos');
    /**
     * Formulas
     */
    Route::get('facultad/{facultad}/formulas/{semestre}', 'Web\Facultad\DecanoController@formulas')->name('app.facultad.recursos.formulas');
    /**
     * notas
     */
    Route::get('facultad/{facultad}/notas/{semestre}', 'Web\Facultad\DecanoController@notas')->name('app.facultad.recursos.notas');

    /**
     * plan_semanal
     */
    Route::get('facultad/{facultad}/plan_accion/{semestre}', 'Web\Facultad\DecanoController@plan_semanal')->name('app.facultad.recursos.plan_semanal');
});

