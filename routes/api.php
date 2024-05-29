<?php

//Route::resource('lugar', 'Maestros\LugarController');

Route::group(['middleware' => ['auth:admin']], function () {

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
    Route::resource('pregunta', 'Api\Misc\PreguntaController');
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
    Route::resource('escuela.inconsistencias', 'Api\Escuela\InconsistenciasController');
    Route::resource('escuela.distribucion', 'Api\Escuela\DistribucionHorarioController');

    Route::get('horario/curso/{curso}', 'Api\Escuela\HorarioController@secciones');
    Route::resource('escuela.no_presenciales', 'Api\Escuela\NoPresencialesController');
    Route::resource('escuela.virtuales', 'Api\Escuela\CursosVirtualesController');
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

Route::group(['prefix' => 'plan_estudios', 'middleware' => ['web', 'auth:admin,docente,alumno']], function () {
    
    Route::get('plan/emergencia', 'Api\PlanEstudios\PlanesController@emergencia')->name('plan_estudios.plan.emergencia');
    Route::post('plan/emergencia', 'Api\PlanEstudios\PlanesController@guardarEmergencia')->name('plan_estudios.plan.emergencia.store');

    /**Finales*/
    Route::get('plan/{plan}/datos_generales', 'Api\PlanEstudios\PlanesController@obtenerDatosGenerales')->name('plan_estudios.plan.datos_generales');
    Route::post('plan/{plan}/datos_generales', 'Api\PlanEstudios\PlanesController@guardarDatosGenerales')->name('plan_estudios.plan.datos_generales.store');

    Route::get('plan/{plan}/descripcion_carrera', 'Api\PlanEstudios\PlanesController@obtenerDescripcionCarrera')->name('plan_estudios.plan.descripcion_carrera');
    Route::post('plan/{plan}/descripcion_carrera', 'Api\PlanEstudios\PlanesController@guardarDescripcionCarrera')->name('plan_estudios.plan.descripcion_carrera.store');

    Route::get('plan/{plan}/estudio_demanda', 'Api\PlanEstudios\PlanesController@obtenerEstudioDemanda')->name('plan_estudios.plan.estudio_demanda');
    Route::post('plan/{plan}/estudio_demanda', 'Api\PlanEstudios\PlanesController@guardarEstudioDemanda')->name('plan_estudios.plan.estudio_demanda.store');

    Route::get('plan/{plan}/modelo_educativo', 'Api\PlanEstudios\PlanesController@obtenerModeloEducativo')->name('plan_estudios.plan.modelo_educativo');
    Route::post('plan/{plan}/modelo_educativo', 'Api\PlanEstudios\PlanesController@guardarModeloEducativo')->name('plan_estudios.plan.modelo_educativo.store');

    Route::get('plan/{plan}/perfil_egreso', 'Api\PlanEstudios\PlanesController@obtenerPerfilEgreso')->name('plan_estudios.plan.perfil_egreso');
    Route::post('plan/{plan}/perfil_egreso', 'Api\PlanEstudios\PlanesController@guardarPerfilEgreso')->name('plan_estudios.plan.perfil_egreso.store');

    Route::get('plan/{plan}/cursos', 'Api\PlanEstudios\PlanesController@obtenerCursos')->name('plan_estudios.plan.cursos');
    Route::post('plan/{plan}/cursos', 'Api\PlanEstudios\PlanesController@guardarCurso')->name('plan_estudios.plan.cursos.store');
    Route::delete('plan/{plan}/cursos/{curso}', 'Api\PlanEstudios\PlanesController@eliminarCurso')->name('plan_estudios.plan.cursos.destroy');
    Route::patch('plan/{plan}/cursos/{curso}', 'Api\PlanEstudios\PlanesController@editarCurso')->name('plan_estudios.plan.cursos.update');

    Route::get('plan/{plan}/equivalencias', 'Api\PlanEstudios\PlanesController@obtenerEquivalencias')->name('plan_estudios.plan.equivalencias');
    Route::post('plan/{plan}/equivalencias', 'Api\PlanEstudios\PlanesController@guardarEquivalencia')->name('plan_estudios.plan.equivalencias.store');
    Route::delete('plan/{plan}/equivalencias', 'Api\PlanEstudios\PlanesController@eliminarEquivalencia')->name('plan_estudios.plan.equivalencias.destroy');

    Route::get('plan/{plan}/area_general', 'Api\PlanEstudios\PlanesController@obtenerAreaGeneral')->name('plan_estudios.plan.area_general');
    Route::post('plan/{plan}/area_general', 'Api\PlanEstudios\PlanesController@guardarAreaGeneral')->name('plan_estudios.plan.area_general.store');

    Route::get('plan/{plan}/plan_estudios', 'Api\PlanEstudios\PlanesController@obtenerPlanEstudios')->name('plan_estudios.plan.plan_estudios');
    Route::post('plan/{plan}/plan_estudios', 'Api\PlanEstudios\PlanesController@guardarPlanEstudios')->name('plan_estudios.plan.plan_estudios.store');

    Route::get('plan/{plan}/perfil_docente', 'Api\PlanEstudios\PlanesController@obtenerPerfilDocente')->name('plan_estudios.plan.perfil_docente');
    Route::post('plan/{plan}/perfil_docente', 'Api\PlanEstudios\PlanesController@guardarPerfilDocente')->name('plan_estudios.plan.perfil_docente.store');

    Route::get('plan/{plan}/implementacion_curriculo', 'Api\PlanEstudios\PlanesController@obtenerImplementacionCurriculo')->name('plan_estudios.plan.implementacion_curriculo');
    Route::post('plan/{plan}/implementacion_curriculo', 'Api\PlanEstudios\PlanesController@guardarImplementacionCurriculo')->name('plan_estudios.plan.implementacion_curriculo.store');

    Route::get('plan/{plan}/graduacion', 'Api\PlanEstudios\PlanesController@obtenerGraduacion')->name('plan_estudios.plan.graduacion');
    Route::post('plan/{plan}/graduacion', 'Api\PlanEstudios\PlanesController@guardarGraduacion')->name('plan_estudios.plan.graduacion.store');

    Route::get('plan/{plan}/recursos', 'Api\PlanEstudios\PlanesController@obtenerRecursos')->name('plan_estudios.plan.recursos');
    Route::post('plan/{plan}/recursos', 'Api\PlanEstudios\PlanesController@guardarRecursos')->name('plan_estudios.plan.recursos.store');

    Route::get('plan/{plan}/coherencia', 'Api\PlanEstudios\PlanesController@obtenerCoherencia')->name('plan_estudios.plan.coherencia');
    Route::post('plan/{plan}/coherencia', 'Api\PlanEstudios\PlanesController@guardarCoherencia')->name('plan_estudios.plan.coherencia.store');

    Route::get('plan/{plan}/valoracion', 'Api\PlanEstudios\PlanesController@obtenerValoracion')->name('plan_estudios.plan.valoracion');
    Route::post('plan/{plan}/valoracion', 'Api\PlanEstudios\PlanesController@guardarValoracion')->name('plan_estudios.plan.valoracion.store');


    /**Temporales*/
    Route::get('plan/{plan}/diagnostico', 'Api\PlanEstudios\PlanesController@obtenerDiagnostico')->name('plan_estudios.plan.diagnostico');
    Route::post('plan/{plan}/diagnostico', 'Api\PlanEstudios\PlanesController@guardarDiagnostico')->name('plan_estudios.plan.diagnostico.store');

    Route::get('plan/{plan}/areas_formacion', 'Api\PlanEstudios\PlanesController@obtenerAreasFormacion')->name('plan_estudios.plan.areas_formacion');
    Route::post('plan/{plan}/areas_formacion', 'Api\PlanEstudios\PlanesController@guardarAreasFormacion')->name('plan_estudios.plan.areas_formacion.store');

    Route::get('plan/{plan}/organizacion', 'Api\PlanEstudios\PlanesController@obtenerOrganizacion')->name('plan_estudios.plan.organizacion');
    Route::post('plan/{plan}/organizacion', 'Api\PlanEstudios\PlanesController@guardarOrganizacion')->name('plan_estudios.plan.organizacion.store');

    Route::get('plan/{plan}/sumillas', 'Api\PlanEstudios\PlanesController@obtenerSumillas')->name('plan_estudios.plan.sumillas');
    Route::post('plan/{plan}/sumillas', 'Api\PlanEstudios\PlanesController@guardarSumillas')->name('plan_estudios.plan.sumillas.store');

    // Route::get('plan/{plan}/perfil_docente', 'Api\PlanEstudios\PlanesController@obtenerPerfilDocente')->name('plan_estudios.plan.perfil_docente');
    //Route::post('plan/{plan}/perfil_docente', 'Api\PlanEstudios\PlanesController@guardarSumillas')->name('plan_estudios.plan.perfil_docente.store');

    Route::get('plan/{plan}/graduacion', 'Api\PlanEstudios\PlanesController@obtenerGraduacion')->name('plan_estudios.plan.graduacion');
    Route::post('plan/{plan}/graduacion', 'Api\PlanEstudios\PlanesController@guardarGraduacion')->name('plan_estudios.plan.graduacion.store');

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