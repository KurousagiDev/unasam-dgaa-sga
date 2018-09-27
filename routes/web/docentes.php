<?php
/**
 * Created by PhpStorm.
 * User: Jorge
 * Date: 18/09/2016
 * Time: 17:51
 */
/**
 * Rutas accesibles para docentes y administradores solamente
 */

/**
 * Legajos docentes
 */
Route::group(['middleware' => ['auth:admin,docente']], function () {
    Route::get('trabajador/{trabajador}/docente/{docente}/copy', 'TrabajadorDocenteController@copy')->name('trabajador.docente.copy');
    Route::resource('trabajador.docente', 'TrabajadorDocenteController');
    Route::resource('trabajador.actividad_semestral', 'ActividadSemestralController');
    Route::get('trabajador/{trabajador}/reportes', 'ReporteDocenteController@reportes')->name('trabajador.reportes');
    Route::get('trabajador/{trabajador}/horario/{semestre}', 'ReporteDocenteController@horario')->name('trabajador.horario.show');
    Route::get('trabajador/{trabajador}/carga/{semestre}', 'ReporteDocenteController@carga')->name('trabajador.carga.show');
    Route::get('trabajador/{trabajador}/carga/all', 'ReporteDocenteController@cargaAll')->name('trabajador.carga.show_all');
});

/**
 * Encuestas
 */
Route::group(['middleware' => ['auth:admin,docente']], function () {
    Route::get('trabajador/{trabajador}/encuesta/{semestre}/imprimir', 'ReporteDocenteController@encuestaPrint')->name('trabajador.encuesta.print');
    Route::get('trabajador/{trabajador}/encuesta/{semestre}', 'ReporteDocenteController@encuestaIndex')->name('trabajador.encuesta.index');
    Route::post('trabajador/{trabajador}/encuesta', 'ReporteDocenteController@encuestaShow')->name('trabajador.encuesta.show');
});


/**
 * Silabos, fórmulas y Notas
 */
Route::group(['middleware' => ['auth:admin,docente', 'fichadocente', 'encuesta']], function () {
    /**
     * Silabos
     */
    Route::resource('trabajador.silabo', 'TrabajadorSilaboController');
    Route::resource('silabo', 'SilaboController');

    /**
     * Fórmulas
     */
    Route::post('formula/{formula}/criterio', 'FormulaController@guardarCriterio');
    Route::resource('formula', 'FormulaController');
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
    Route::resource('sustitorio', 'SustitutorioController');
    Route::resource('nota', 'NotaController');
    Route::resource('trabajador.nota', 'TrabajadorNotaController');


});

/**
 * PreCarga Academica
 */
Route::group(['middleware' => ['auth:admin,docente']], function () {
    Route::resource('trabajador.precarga', 'Nivelacion\Docentes\CargaController');
    Route::resource('trabajador.alumnos', 'Trabajador\AlumnosController');
});

/**
 * Asistencia
 */
Route::group(['prefix' => 'asistencia', 'middleware' => ['auth:admin,docente']], function () {
    Route::resource('trabajador.curso', 'Asistencia\CursoController');
    Route::resource('trabajador.clase', 'Asistencia\ClaseController');
    Route::resource('trabajador', 'Asistencia\TrabajadorController');


    Route::resource('trabajador.reporte', 'Asistencia\ReporteController');
    Route::resource('curso.reprogramacion', 'Asistencia\ReprogramacionController');
    Route::resource('curso.s01', 'Asistencia\S01Controller');
    Route::resource('curso.s02', 'Asistencia\S02Controller');
    Route::resource('curso.s03', 'Asistencia\S03Controller');

    Route::resource('consolidado', 'Asistencia\ConsolidadoController');
    Route::resource('asistencia', 'Asistencia\AsistenciaController');
});

