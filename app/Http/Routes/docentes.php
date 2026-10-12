<?php

/**
 * Rutas accesibles para docentes y administradores solamente
 */

/**
 * Legajos docentes
 */
Route::group(['middleware' => ['auth:admin,docente']], function () {
    Route::resource('trabajador.docente', 'TrabajadorDocenteController');
    Route::resource('trabajador.actividad_semestral', 'ActividadSemestralController');
    Route::get('trabajador/{trabajador}/reportes', 'ReporteDocenteController@reportes')->name('trabajador.reportes');
    Route::get('trabajador/{trabajador}/horario/{semestre}', 'ReporteDocenteController@horario')->name('trabajador.horario.show');
    Route::get('trabajador/{trabajador}/carga/{semestre}', 'ReporteDocenteController@carga')->name('trabajador.carga.show');
});

/**
 * Encuestas
 */
Route::group(['middleware' => ['auth:admin,docente']], function () {
    Route::get('trabajador/{trabajador}/encuesta/{semestre}', 'ReporteDocenteController@encuestaIndex')->name('trabajador.encuesta.index');
    Route::get('trabajador/{trabajador}/encuesta/{semestre}/imprimir', 'ReporteDocenteController@encuestaPrint')->name('trabajador.encuesta.print');
    Route::post('trabajador/{trabajador}/encuesta', 'ReporteDocenteController@encuestaShow')->name('trabajador.encuesta.show');
});


/**
 * Silabos, fórmulas y Notas
 */
Route::group(['middleware' => ['auth:admin,docente', 'fichadocente']], function () {
    /**
     * Silabos
     */
    Route::resource('trabajador.silabo', 'TrabajadorSilaboController');
    Route::resource('silabo', 'SilaboController');

    /**
     * Fórmulas
     * /formula* = legacy (UI docente/admin migrada a trabajador.formula)
     */
    Route::post('formula/{formula}/criterio', 'FormulaController@guardarCriterio');
    Route::resource('formula', 'FormulaController');
    Route::post('trabajador/{trabajador}/formula/{curso}/criterio', 'TrabajadorFormulaController@guardarCriterio')
        ->name('trabajador.formula.criterio');
    Route::post('trabajador/{trabajador}/formula/{curso}/corregir', 'TrabajadorFormulaController@corregir')
        ->name('trabajador.formula.corregir');
    Route::resource('trabajador.formula', 'TrabajadorFormulaController');

    /**
     * Repara problemas
     */
    Route::get('nota/{curso}/repair', 'NotaController@repairSecciones');
    Route::get('nota/{curso}/repair/alumnos', 'NotaController@repairNumeroAlumnos');
    Route::patch('acta/{curso}/corregir', 'ActaController@corregir');

    /**
     * Notas
     * TODO
     * show2, normalizar
     */

    Route::get('nota/{curso}/show2', 'NotaController@show2');
    Route::get('sustitorio/{curso}/final', 'SustitutorioController@notaFinal');
    Route::resource('acta', 'ActaController');
    Route::resource('sustitorio', 'SustitutorioController');
    Route::resource('nota', 'NotaController');
    Route::resource('trabajador.nota', 'TrabajadorNotaController');


});

/**
 * PreCarga Academica
 */
Route::group(['middleware' => ['auth:admin,docente']], function () {
    Route::resource('trabajador.precarga','Nivelacion\Docentes\CargaController');
});

/**
 * Cronograma
 *
 */
