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

 
Route::group(['middleware' => ['auth:admin,docente']], function () {
    Route::get('trabajador/{trabajador}/confirmar-correo', 'TrabajadorController@confirmarCorreo')->name('trabajador.confirmar.correo');
    Route::patch('trabajador/{trabajador}/confirmar-correo', 'TrabajadorController@confirmarCorreoPost')->name('trabajador.confirmar.correo.post');
    Route::get('trabajador/{trabajador}/confirmar-correo/codigo', 'TrabajadorController@confirmarCorreoCodigo')->name('trabajador.confirmar.correo.codigo');
    Route::post('trabajador/{trabajador}/confirmar-correo/codigo', 'TrabajadorController@confirmarCorreoCodigoPost')->name('trabajador.confirmar.correo.codigo.post');

    Route::get('trabajador/{trabajador}/password-inseguro', 'TrabajadorController@passwordInseguro')->name('trabajador.password.inseguro');
});
/**
 * Legajos docentes
 */
Route::group(['middleware' => ['auth:admin,docente', 'password_cambiado', '2fa']], function () {
    Route::resource('trabajador.notificaciones', 'Trabajador\NotificacionesController');

    Route::get('trabajador/{trabajador}/docente/{docente}/copy', 'TrabajadorDocenteController@copy')->name('trabajador.docente.copy');
    Route::resource('trabajador.docente', 'TrabajadorDocenteController');
    Route::get('trabajador/{trabajador}/actividad_semestral/{actividad}/historial', 'ActividadSemestralController@historial');
    Route::get('trabajador/{trabajador}/actividad_semestral/{actividad}/revisar', 'ActividadSemestralController@revisar');
    Route::resource('trabajador.actividad_semestral', 'ActividadSemestralController');
    Route::get('trabajador/{trabajador}/cumplimiento', 'ReporteDocenteController@cumplimiento')->name('trabajador.cumplimiento');
    Route::get('trabajador/{trabajador}/reportes', 'ReporteDocenteController@reportes')->name('trabajador.reportes');
    Route::get('trabajador/{trabajador}/horario/{semestre}', 'ReporteDocenteController@horario')->name('trabajador.horario.show');
    Route::get('trabajador/{trabajador}/horario/{semestre}/{semestre_fin}', 'ReporteDocenteController@horarioRango')->name('trabajador.horarioRango.show');
    Route::get('trabajador/{trabajador}/carga/all', 'ReporteDocenteController@cargaAll')->name('trabajador.carga.show_all');
    Route::get('trabajador/{trabajador}/carga/{semestre}', 'ReporteDocenteController@carga')->name('trabajador.carga.show');
    Route::get('reporte-prueba/carga-horario-semanal/{semestre}', 'ReporteDocenteController@cargaHorarioSemanal')->name('reporte.prueba.carga.horario.semanal');
    Route::get('reporte-prueba/carga-horario-semanal-menacho/{semestre}', 'ReporteDocenteController@cargaHorarioSemanalMenacho')->name('reporte.prueba.carga.horario.semanal.menacho');
    Route::get('reporte-prueba/carga-horario-semanal-norabuena/{semestre}', 'ReporteDocenteController@cargaHorarioSemanalNorabuena')->name('reporte.prueba.carga.horario.semanal.norabuena');
    Route::get('reporte-prueba/carga-horario-semanal-bobadilla/{semestre}', 'ReporteDocenteController@cargaHorarioSemanalBobadilla')->name('reporte.prueba.carga.horario.semanal.bobadilla');
    Route::get('reporte-prueba/carga-horario-semanal-pajuelo/{semestre}', 'ReporteDocenteController@cargaHorarioSemanalPajuelo')->name('reporte.prueba.carga.horario.semanal.pajuelo');
    Route::get('reporte-prueba/carga-horario-semanal-delacruz/{semestre}', 'ReporteDocenteController@cargaHorarioSemanalDeLaCruz')->name('reporte.prueba.carga.horario.semanal.delacruz');
    Route::get('trabajador/{trabajador}/carpeta/{semestre}', 'TrabajadorController@carpeta')->name('trabajador.carpeta.show');

});

/**
 * Encuestas
 */
Route::group(['middleware' => ['auth:admin,docente', 'password_cambiado', '2fa']], function () {
    Route::get('trabajador/{trabajador}/encuesta/{semestre}/imprimir', 'ReporteDocenteController@encuestaPrint')->name('trabajador.encuesta.print');
    Route::get('trabajador/{trabajador}/encuesta/{semestre}', 'ReporteDocenteController@encuestaIndex')->name('trabajador.encuesta.index');
    Route::post('trabajador/{trabajador}/encuesta', 'ReporteDocenteController@encuestaShow')->name('trabajador.encuesta.show');
});


/**
 * Silabos, fórmulas y Notas
 */
Route::group(['middleware' => ['auth:admin,docente', 'fichadocente', 'encuesta', 'password_cambiado', '2fa']], function () {
    /**
     * Silabos
     */
    // Route::resource('trabajador.silabo', 'TrabajadorSilaboController');
    Route::resource('trabajador.silabo', 'Web\Trabajador\SilaboController');
    Route::resource('silabo', 'SilaboController');
    /**
     * Silabos Competencias
     */
    Route::get('silabo_competencias/{cursoprogramado}/download', 'TrabajadorSilaboCompetenciasController@show2');
    Route::resource('trabajador.silabo_competencias', 'TrabajadorSilaboCompetenciasController');
    Route::get('trabajador/{trabajador}/silabo_competencias/{cursoprogramado}/mostrarSilabo', 'TrabajadorSilaboCompetenciasController@mostrarSilabo')->name('mostrarSilabo');
    Route::get('trabajador/{trabajador}/silabo_competencias/{cursoprogramado}/mandarSilabo', 'TrabajadorSilaboCompetenciasController@mandarSilabo')->name('mandarSilabo');
    Route::put('trabajador/{trabajador}/silabo_competencias/{cursoprogramado}/recomendacion', 'TrabajadorSilaboCompetenciasController@recomendacion')->name('recomendacion');
    /*Route::resource('silabo_competencias', 'SilaboCompetenciasController');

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
     * Repara problemas (legacy)
     */
    Route::get('nota/{curso}/repair', 'NotaController@repairSecciones');
    Route::get('nota/{curso}/repair/alumnos', 'NotaController@repairNumeroAlumnos');
    Route::patch('acta/{curso}/corregir', 'ActaController@corregir');

    /**
     * Notas
     * /nota* = legacy (UI docente/admin migrada a trabajador.nota)
     */
    Route::get('nota/{curso}/show2', 'NotaController@show2');
    Route::get('sustitorio/{curso}/final', 'SustitutorioController@notaFinal');
    Route::resource('sustitorio', 'SustitutorioController');
    Route::resource('nota', 'NotaController');
    Route::get('trabajador/{trabajador}/nota/{curso}/show2', 'TrabajadorNotaController@show2')
        ->name('trabajador.nota.show2');
    Route::get('trabajador/{trabajador}/nota/{curso}/diagnostico', 'TrabajadorNotaController@diagnostico')
        ->name('trabajador.nota.diagnostico');
    Route::post('trabajador/{trabajador}/nota/{curso}/diagnostico/corregir', 'TrabajadorNotaController@corregirModificable')
        ->name('trabajador.nota.diagnostico.corregir');
    Route::post('trabajador/{trabajador}/nota/{curso}/diagnostico/abrir', 'TrabajadorNotaController@abrirCeldasBloqueadas')
        ->name('trabajador.nota.diagnostico.abrir');
    Route::resource('trabajador.nota', 'TrabajadorNotaController');


});

/**
 * PreCarga Academica
 */
Route::group(['middleware' => ['auth:admin,docente', 'password_cambiado']], function () {
    Route::resource('trabajador.precarga', 'Nivelacion\Docentes\CargaController');
    Route::resource('trabajador.alumnos', 'Trabajador\AlumnosController');
});

/**
 * Inasistencia
 */
Route::group(['prefix' => 'asistencia', 'middleware' => ['auth:admin,docente', 'password_cambiado']], function () {
    /** Diagnóstico de errores*/
    Route::get('trabajador/{trabajador}/status', 'Inasistencia\StatusController@index')->name('asistencia.trabajador.status.index');
    Route::get('trabajador/status/{carga}', 'Inasistencia\StatusController@show')->name('asistencia.trabajador.status.show');
    Route::delete('trabajador/status/{sesion}', 'Inasistencia\StatusController@destroy')->name('asistencia.trabajador.status.destroy');
    Route::get('trabajador/{trabajador}/reparar', 'Inasistencia\TrabajadorController@reparar')->name('asistencia.trabajador.reparar');
    Route::get('trabajador/{trabajador}/reiniciar', 'Inasistencia\TrabajadorController@reiniciar')->name('asistencia.trabajador.reiniciar');
    Route::post('curso/{curso_programado}/programar-sesiones', 'Inasistencia\TrabajadorController@programarSesiones')->name('asistencia.curso.programar-sesiones');
    Route::post('curso/{curso_programado}/consolidar-duplicados', 'Inasistencia\TrabajadorController@consolidarDuplicados')->name('asistencia.curso.consolidar-duplicados');

   // Route::resource('trabajador.curso', 'Inasistencia\CursoController');

    Route::get('trabajador/{trabajador}/clase/{curso}/reprogramar', 'Inasistencia\ClaseController@regularizar')->name('asistencia.trabajador.clase.regularizar');
    Route::get('trabajador/{trabajador}/clase/{clase}/validaciones', 'Inasistencia\ClaseController@validaciones')->name('asistencia.trabajador.clase.validaciones');
    Route::resource('trabajador.clase', 'Inasistencia\ClaseController');

    Route::get('trabajador/{trabajador}/asistenciaDocente', 'Inasistencia\ReporteController@asistencia_docente')->name('asistencia.trabajador.reporte.asistenciadocente');
    Route::get('curso/{curso}/reporte/asistenciadocente', 'Inasistencia\ReporteController@mostrar_asistencia_docente')->name('asistencia.trabajador.reporte.mostrarasistenciadocente');
    Route::resource('trabajador.reporte', 'Inasistencia\ReporteController');

    Route::get('trabajador/{trabajador}/regularizar', 'Inasistencia\ReporteController@regularizar')->name('asistencia.trabajador.reporte.regularizar');

    Route::get('reprogramacion/{curso_programado}/{clase}', 'Inasistencia\ReprogramacionController@mostrarReprogramacion')->name('asistencia.curso.reprogramacion.mostrarReprogramacion');

    Route::resource('curso.reprogramacion', 'Inasistencia\ReprogramacionController');
    Route::resource('curso.s01', 'Inasistencia\S01Controller');
    Route::get('curso/{curso}/s02/reprogramar', 'Inasistencia\S02Controller@regularizar')->name('asistencia.curso.s02.regularizar');
    Route::get('curso/{curso}/s02/diagnostico', 'Inasistencia\DiagnosticoClaseController@index')->name('asistencia.curso.s02.diagnostico');
    Route::get('curso/{curso}/clase/{clase}/editar', 'Inasistencia\DiagnosticoClaseController@edit')->name('asistencia.curso.clase.edit');
    Route::put('curso/{curso}/clase/{clase}', 'Inasistencia\DiagnosticoClaseController@update')->name('asistencia.curso.clase.update');
    Route::delete('curso/{curso}/clase/{clase}', 'Inasistencia\DiagnosticoClaseController@destroy')->name('asistencia.curso.clase.destroy');
    Route::get('trabajador/{trabajador}/clase/{curso}/reporte', 'Inasistencia\S02Controller@s02_padre')->name('asistencia.curso.s02_padre');
    Route::get('curso/{curso}', 'Inasistencia\S02Controller@s02_all')->name('asistencia.curso.s02_all');

    Route::resource('curso.s02', 'Inasistencia\S02Controller');
    Route::resource('curso.s03', 'Inasistencia\S03Controller');
    Route::resource('curso.historial_asistencia', 'Inasistencia\HistorialAsistenciaController');
    Route::resource('trabajador', 'Inasistencia\TrabajadorController');

    Route::get('s03/{curso}/ReporteS03', 'Inasistencia\S03Controller@mostrar')->name('asistencia.curso.s03.mostrar');
    Route::get('s03/{curso}', 'Inasistencia\S03Controller@ant_s03')->name('asistencia.curso.s03.ant_s03');

   // Route::resource('consolidado', 'Inasistencia\ConsolidadoController');
    Route::resource('asistencia', 'Inasistencia\AsistenciaController');

});
/**
 * Rúbrica
 */
Route::group(['middleware' => ['auth:admin,docente', 'password_cambiado']], function () {
 //   Route::resource('trabajador.rubrica', 'RubricaController');
});


/**
 * OTROS
 * TODO
 * Incluir en otras rutas?
 */
Route::group(['middleware' => ['auth:admin,docente', 'password_cambiado']], function () {
    Route::resource('trabajador.ficha_salud', 'Web\Trabajador\FichaSaludController');
});

