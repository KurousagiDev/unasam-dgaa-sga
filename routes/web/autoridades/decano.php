<?php
Route::group(['middleware' => ['web', 'auth:admin']], function () {

    /**
     * planes de estudio
     */
    Route::get('facultad/{facultad}/planes/', 'Web\Facultad\DecanoController@index')->name('app.facultad.plan.index');
    /**
     * Materias
     */
    Route::get('facultad/{facultad}/materias/{semestre}', 'Web\Facultad\MateriasController@requeridos')->name('app.facultad.materias.materias_escuela');
    Route::get('facultad/{facultad}/materias/{semestre}/aperturadas', 'Web\Facultad\MateriasController@aperturadas')->name('app.facultad.materias.materias_departamento');
    /**
     * Horarios
     */
    Route::get('facultad/{facultad}/distribucion/{semestre}', 'Web\Facultad\HorariosController@distribucion')->name('app.facultad.horarios.distribucion');
    Route::get('facultad/{facultad}/modificaciones/{semestre}', 'Web\Facultad\HorariosController@modificacion')->name('app.facultad.horarios.modificaciones');
    /**
     * Silabos escuela
     */
    Route::get('facultad/{facultad}/silabo/{semestre}/escuelac', 'Web\Facultad\SilabosController@silabosC')->name('app.facultad.silabos_escuela.competencias');
    Route::get('facultad/{facultad}/silabo/{semestre}/escuelao', 'Web\Facultad\SilabosController@silabosO')->name('app.facultad.silabos_escuela.objetivos');
    /**
     * Silabos departamento
     */
    Route::get('facultad/{facultad}/silabo/{semestre}/departamentoc', 'Web\Facultad\SilabosController@silabosDC')->name('app.facultad.silabos_departamento.competencias');
    Route::get('facultad/{facultad}/silabo/{semestre}/departamento', 'Web\Facultad\SilabosController@silabosDO')->name('app.facultad.silabos_departamento.objetivos');
    /**
     * Recursos
     */
    Route::get('facultad/{facultad}/formulas/{semestre}', 'Web\Facultad\RecursosController@formulas')->name('app.facultad.recursos.formulas');
    Route::get('facultad/{facultad}/notas/{semestre}', 'Web\Facultad\RecursosController@notas')->name('app.facultad.recursos.notas');
    Route::get('facultad/{facultad}/plan_accion/{semestre}', 'Web\Facultad\RecursosController@plan_semanal')->name('app.facultad.recursos.plan_semanal');
    /**
     * Matriculas
     */
    Route::get('facultad/{facultad}/matriculas/{semestre}', 'Web\Facultad\MatriculasController@index')->name('app.facultad.matriculas.index');


});

