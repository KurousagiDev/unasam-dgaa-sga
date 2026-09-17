<?php

//Route::resource('lugar', 'Maestros\LugarController');

Route::group(['middleware' => ['auth:admin']], function () {

    Route::get('cursos/horas-reales', 'Api\Maestros\CursoHorasRealesController@index');
    Route::post('cursos/horas-reales/corregir-nulos', 'Api\Maestros\CursoHorasRealesController@corregirNulos');

    Route::resource('cursos', 'Api\Maestros\CursoController');
    Route::resource('cursoprogramado', 'Api\Maestros\CursoProgramadoController');
    Route::resource('departamento.cursos', 'Api\Maestros\DepartamentoCursoController');
    Route::resource('trabajador.horario', 'Api\Maestros\TrabajadorController');

    Route::resource('modulo', 'Api\Maestros\ModuloController');

    /* Departamentos **/
    Route::resource('departamento.cumplimiento', 'Api\Departamento\Supervision\CumplimientoController');
    Route::get('departamento/{departamento}/cumplimiento2', 'Api\Departamento\Supervision\CumplimientoController@index2')->name('api.departamento.cumplimiento.index2');
    Route::get('departamento/cumplimiento_notas', 'Api\Departamento\Supervision\CumplimientoController@indexNotasTodo')->name('api.departamento.cumplimiento.notas_todo');
    Route::get('departamento/{departamento}/cumplimiento_notas', 'Api\Departamento\Supervision\CumplimientoController@indexNotas')->name('api.departamento.cumplimiento.notas');
    Route::get('departamento/{departamento}/export', 'Api\Departamento\Supervision\CumplimientoController@indexExport')->name('api.departamento.cumplimiento.export');
    Route::resource('departamento.actas', 'Api\Departamento\Supervision\ActasController');
    Route::resource('departamento.requerimiento_materia', 'Api\Departamento\RequerimientoMateriaController');

    Route::get('departamentos/{departamento}/trabajador_semestre', 'Api\Departamento\TrabajadorSemestreController@index')->name('api.departamento.trabajador_semestre.index');
    Route::post('departamentos/{departamento}/trabajador_semestre', 'Api\Departamento\TrabajadorSemestreController@store')->name('api.departamento.trabajador_semestre.store');
    Route::delete('departamentos/{departamento}/trabajador_semestre/{id}', 'Api\Departamento\TrabajadorSemestreController@destroy')->name('api.departamento.trabajador_semestre.destroy');


    Route::get('departamento/cargas/integrar/{carga}', 'Api\CargaController@integrar'); 
    Route::post('departamento/cargas/integrar/{carga}', 'Api\CargaController@guardarIntegracion'); 
    Route::get('departamento/cargas/integrar/{carga}/escuelas', 'Api\CargaController@listarEscuelas'); 
    Route::delete('departamento/cargas/integrar/{integrado}', 'Api\CargaController@eliminarIntegracion'); 

    Route::get('departamento/cargas/{departamento}/crear', 'Api\CargaController@create'); 
    Route::post('departamento/cargas/{departamento}', 'Api\CargaController@store'); 
    Route::get('departamento/cargas/{carga}/editar', 'Api\CargaController@edit'); 
    Route::patch('departamento/cargas/{carga}', 'Api\CargaController@update'); 
    Route::delete('departamento/cargas/{carga}', 'Api\CargaController@destroy'); 

    Route::resource('departamento.carga', 'Api\Departamento\CargaController'); // TODO - Obsolencia del modulo
    Route::resource('departamento.integrados', 'Api\Departamento\Carga\IntegrarController');// TODO - Obsolencia del modulo

    Route::resource('departamento.integracion', 'Api\Departamento\IntegracionController');
    /** Fin departamentos */

    Route::resource('riesgo_academico', 'Api\Escuela\RiesgoAcademicoController');

    Route::resource('escuela.carga', 'Api\Escuela\CargaController');

    Route::resource('notificacion_incumplimiento', 'Api\NotificacionIncumplimientoController');


});

Route::group(['middleware' => ['auth:admin,docente,alumno']], function () {
    Route::resource('semestres', 'SemestreController');
    Route::resource('respuesta', 'Api\Alumno\RespuestaController');
  //  Route::resource('pregunta', 'Api\Misc\PreguntaController');
    Route::get('inscripcion', 'Api\InscripcionController@inscribirse');

});


/**
 * Directores de escuela
 */
Route::group(['middleware' => ['auth:admin']], function () {
    Route::resource('escuela', 'Api\Escuela\EscuelaController');
    Route::resource('escuela.encuesta', 'Api\Escuela\EncuestaController');
    Route::resource('escuela.alumnos', 'Api\Escuela\AlumnosController');
    Route::resource('escuela.cambio_grupos', 'Api\Escuela\CambioGruposController');
    Route::resource('escuela.ambientes', 'Api\Maestros\AmbienteController');

    Route::resource('escuela.requerimientos', 'Api\Escuela\RequerimientoMateriaController');
    Route::resource('escuela.curso_semestre', 'Api\Escuela\CursoSemestreController');
    Route::post('escuela/{escuela}/curso_semestre/validar', 'Api\Escuela\CursoSemestreController@validar');

    Route::post('escuela/{escuela}/horario/{semestre}/all', 'Api\Escuela\Horario2Controller@obtenerHorarios');
    Route::post('escuela/{escuela}/horario/{semestre}/obten_hora_programadas', 'Api\Escuela\Horario2Controller@obtenHorasProgramadas');
    Route::resource('escuela.horario', 'Api\Escuela\Horario2Controller');
    Route::resource('escuela.validacion_horario', 'Api\Escuela\ValidacionHorarioController');
    Route::post('escuelas/validacion_horario/{escuela}/validar', 'Api\Escuela\ValidacionHorarioEscuelasController@validar')
        ->name('api.escuelas.validacion_horario.validar');
    Route::delete('escuelas/validacion_horario/{escuela}/{horario}', 'Api\Escuela\ValidacionHorarioEscuelasController@destroy')
        ->name('api.escuelas.validacion_horario.destroy');
    Route::patch('escuelas/procesos/{escuela}/toggle', 'Api\Escuela\EscuelaProcesosController@toggle')
        ->name('api.escuelas.procesos.toggle');
    Route::patch('escuelas/procesos/toggle-bloque', 'Api\Escuela\EscuelaProcesosController@toggleBloque')
        ->name('api.escuelas.procesos.toggle_bloque');

    Route::get('ambientes/asignacion/por-ambiente', 'Api\Maestros\AmbienteAsignacionController@porAmbiente')
        ->name('api.ambientes.asignacion.por_ambiente');
    Route::get('ambientes/asignacion/por-escuela', 'Api\Maestros\AmbienteAsignacionController@porEscuela')
        ->name('api.ambientes.asignacion.por_escuela');
    Route::patch('ambientes/asignacion/toggle', 'Api\Maestros\AmbienteAsignacionController@toggle')
        ->name('api.ambientes.asignacion.toggle');
    Route::get('ambientes', 'Api\Maestros\AmbienteMaestroController@index');
    Route::post('ambientes', 'Api\Maestros\AmbienteMaestroController@store');
    Route::get('ambientes/{sede}/{ambiente}', 'Api\Maestros\AmbienteMaestroController@show');
    Route::patch('ambientes/{sede}/{ambiente}', 'Api\Maestros\AmbienteMaestroController@update');
    Route::delete('ambientes/{sede}/{ambiente}', 'Api\Maestros\AmbienteMaestroController@destroy');

    Route::resource('escuela.inconsistencias', 'Api\Escuela\InconsistenciasController');
    Route::resource('escuela.distribucion', 'Api\Escuela\DistribucionHorarioController');

    Route::get('horario/curso/{curso}', 'Api\Escuela\HorarioController@secciones');
    Route::resource('escuela.no_presenciales', 'Api\Escuela\NoPresencialesController');
    Route::resource('escuela.virtuales', 'Api\Escuela\CursosVirtualesController');
    Route::resource('escuela.alternativas_horarios', 'Api\Escuela\AlternativasHorariosDisponiblesController');
    Route::resource('escuela.adaptacion_no_presencial', 'Api\Escuela\AdaptacionNoPresencialController');
    Route::resource('escuela.analisis_no_presencial', 'Api\Escuela\AnalisisNoPresencialController');

    Route::get('escuela/{escuela}/validacion_matricula/{semestre}', 'Api\Escuela\ValidacionMatriculaController@index');
    Route::patch('/validacion_matricula/{alumno}/validar', 'Api\Escuela\ValidacionMatriculaController@validar');
    Route::patch('/validacion_matricula/{alumno}/eliminar', 'Api\Escuela\ValidacionMatriculaController@eliminar');

    
    /**
     * Supervisiones
     */

    Route::group(['prefix' => 'supervision', 'middleware' => ['auth:admin']], function () {
        Route::resource('departamento.s04', 'Api\Supervision\S04Controller');
    });
});


/**
 * Alumnos
 */

Route::group(['middleware' => ['auth:admin']], function () {
    Route::resource('alumnos', 'Api\Alumno\AlumnosController');
});
Route::group(['middleware' => ['auth:admin,alumno']], function () {
    Route::post('alumno/{alumno}/actualizar_curricula', 'Api\Alumno\CurriculaController@actualizarCurricula')->name('api.alumno.actualizar_curricula');
    Route::post('alumno/{alumno}/forzar_regular', 'Api\Alumno\CurriculaController@forzarRegular')->name('api.alumno.forzar_regular');
    Route::post('alumno/{alumno}/no_forzar_regular', 'Api\Alumno\CurriculaController@noForzarRegular')->name('api.alumno.no_forzar_regular');
    Route::resource('alumno.cuadro_meritos', 'Api\Alumno\CuadroMeritosController');
    Route::resource('alumno.verificacion', 'Api\Alumno\VerificacionController');
    Route::resource('alumno.matricula', 'Api\Alumno\MatriculaController');
    // TEMPORAL_MATRICULA_ESPECIAL
    Route::get('alumno/{alumno}/matricula_especial/create', 'Api\Alumno\MatriculaEspecialController@create')
        ->name('api.alumno.matricula_especial.create');
    Route::post('alumno/{alumno}/matricula_especial', 'Api\Alumno\MatriculaEspecialController@store')
        ->name('api.alumno.matricula_especial.store');
    Route::resource('alumno.prematricula', 'Api\Alumno\PreMatriculaController');
    Route::post('alumno/{alumno}/justificacion_especial', 'Api\Alumno\MatriculaController@guardarJustificacionEspecial');
});

/**
 * Docentes
 */

Route::group(['middleware' => ['auth:admin,docente']], function () {
    Route::get('trabajador/{trabajador}/silabo/{alternativa}/copiar', 'Api\Trabajador\SilaboController@copiar');
    Route::resource('trabajador.silabo', 'Api\Trabajador\SilaboController');
});


/**
 * Secretarios de facultad
 */
Route::group(['middleware' => ['auth:admin']], function () {
    Route::resource('resolucion', 'Api\Resolucion\ResolucionController');
});


Route::group(['middleware' => ['administrador']], function () {

    Route::get('alumno-convalidaciones/curriculas', 'Api\AlumnoConvalidacionesController@curriculas')
        ->name('api.alumno_convalidaciones.curriculas');
    Route::get('alumno-convalidaciones/cursos', 'Api\AlumnoConvalidacionesController@cursos')
        ->name('api.alumno_convalidaciones.cursos');
    Route::get('alumno-convalidaciones/historial', 'Api\AlumnoConvalidacionesController@historial')
        ->name('api.alumno_convalidaciones.historial');
    Route::post('alumno-convalidaciones', 'Api\AlumnoConvalidacionesController@store')
        ->name('api.alumno_convalidaciones.store');
    Route::patch('alumno-convalidaciones/{id}/promedio', 'Api\AlumnoConvalidacionesController@updatePromedio')
        ->name('api.alumno_convalidaciones.update_promedio');
    Route::delete('alumno-convalidaciones/{id}', 'Api\AlumnoConvalidacionesController@destroy')
        ->name('api.alumno_convalidaciones.destroy');
});

Route::get('indicadores/{semestre}', 'ReporteController@indicadores_api')->name('api.indicadores.index');

/**
 * Administradores
 */

Route::group(['middleware' => ['administrador']], function () {

    Route::resource('trabajador.horario_disponible', 'Api\Trabajador\HorariosDisponiblesController');

});


/**
 * Tutoria
 */
Route::group(['prefix' => 'tutoria', 'middleware' => ['web', 'auth:admin,docente,alumno']], function () {
    Route::get('departamento/{departamento}/tutores/monitoreo', 'Api\Tutoria\Departamento\TutoresController@monitoreo')->name('api.tutoria.departamento.tutores.monitoreo');
    Route::resource('departamento.tutores', 'Api\Tutoria\Departamento\TutoresController');

    Route::resource('escuela.tutorados', 'Api\Tutoria\Escuela\TutoradosController');
    Route::resource('escuela.monitoreo', 'Api\Tutoria\Escuela\MonitoreoController');
    Route::get('escuela/{escuela}/reportes/consolidado_alumno_curso', 'Api\Tutoria\Escuela\ReportesController@consolidadoAlumnoCurso')->name('api.tutoria.escuela.reportes.consolidado_alumno_curso');


    Route::resource('alumno.ficha', 'Api\Tutoria\Alumno\FichaController');
    Route::resource('tutorado.satisfaccion', 'Api\Tutoria\Tutorado\SatisfaccionController');

    Route::resource('trabajador.tutorados', 'Api\Tutoria\Trabajador\TutoradosController');
    Route::resource('trabajador.seguimientos', 'Api\Tutoria\Trabajador\SeguimientoController');


    Route::get('bienestar/derivaciones', 'Api\Tutoria\Bienestar\DerivacionesController@index')->name('api.tutoria.bienestar.derivaciones.index');
    Route::patch('bienestar/derivaciones/{seguimiento}', 'Api\Tutoria\Bienestar\DerivacionesController@update')->name('api.tutoria.bienestar.derivaciones.update');


    /**
     * Reportes
     */
    Route::get('escuela/{escuela}/reportes/consolidados', 'Api\Tutoria\Escuela\ReportesController@consolidados')->name('api.tutoria.escuela.reportes.consolidados');
    Route::get('escuela/{escuela}/reportes/alumnos', 'Api\Tutoria\Escuela\ReportesController@alumnos')->name('api.tutoria.escuela.reportes.alumnos');
    Route::get('escuela/{escuela}/reportes/documentos', 'Api\Tutoria\Escuela\ReportesController@documentos')->name('api.tutoria.escuela.reportes.documentos');
    Route::get('escuela/selectores', 'Api\Tutoria\Escuela\SelectoresController@selectores')->name('api.tutoria.escuela.selectores');
});


Route::group(['prefix' => 'evaluacion_competencias', 'middleware' => ['web', 'auth:admin,docente,alumno']], function () {
    Route::resource('trabajador.curso', 'Api\EvaluacionCompetencias\CursosController');
    Route::resource('carga.indicadores', 'Api\EvaluacionCompetencias\Carga\IndicadoresController');
    Route::resource('indicadores', 'Api\EvaluacionCompetencias\IndicadoresController');
    Route::resource('niveles', 'Api\EvaluacionCompetencias\NivelesController');
});

/**
 * Indicadores de calidad
 */
Route::group(['prefix' => 'calidad', 'middleware' => ['web', 'auth:admin,docente,alumno']], function () {
    Route::resource('proceso', 'Api\Calidad\ProcesosController');
    Route::resource('proceso.indicador', 'Api\Calidad\Procesos\IndicadoresController');
    Route::post('proceso/{proceso}/indicador/{indicador}/valores', 'Api\Calidad\Procesos\IndicadoresController@valores');
    Route::get('proceso/{proceso}/indicador/{indicador}/admision/ingresantes', 'Api\Calidad\Procesos\Indicadores\AdmisionController@ingresantes');
});