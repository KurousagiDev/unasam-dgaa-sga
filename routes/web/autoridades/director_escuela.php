<?php

/**
 * Created by PhpStorm.
 * User: Jorge
 * Date: 25/08/2018
 * Time: 21:22
 */

Route::group(['middleware' => ['web', 'director_escuela', 'encuesta']], function () {
    Route::resource('escuela.malla', 'MallaController');
    Route::get('escuela/{escuela}/matricula/comparacion', 'ResumenMatriculaController@comparacion')->name('escuela.matricula.comparacion');
    Route::get('escuela/{escuela}/matricula/proyeccion', 'ResumenMatriculaController@proyeccion')->name('escuela.matricula.proyeccion');
    //Route::post('escuela/{escuela}/matricula/proyeccion', 'ResumenMatriculaController@store')->name('escuela.matricula.proyeccion.store');
    Route::get('escuela/{escuela}/riesgoacademico', 'ReporteDirectorEscuelaController@riesgoAcademico')->name('escuela.report.riesgoacademico');
    Route::get('mismodocente', 'ReporteDirectorEscuelaController@mismoDocente')->name('report.terceravez_mismodocente');
    Route::get('escuela/{escuela}/mismodocente/alternativas', 'ReporteDirectorEscuelaController@alternativasMismoDocente')->name('escuela.report.alternativas_mismodocente');
    Route::get('escuela/{escuela}/mismodocente', 'ReporteDirectorEscuelaController@alternativasMismoDocenteShow')->name('escuela.report.alternativas_mismodocente.show');
    Route::resource('escuela.cruces', 'Escuela\CruceHorarioController');
    Route::resource('escuela.encuesta', 'Web\Escuela\EncuestaController');
    Route::resource('escuela.alumnos', 'Web\Escuela\AlumnosController');
    Route::resource('escuela.cuadro_meritos', 'Web\Escuela\CuadroMeritosController');
    Route::resource('escuela.preactas', 'Web\Escuela\ImprimirPreactasController');
    Route::resource('escuela.convalidacion_interna', 'Web\Escuela\ConvalidacionInternaController');
    Route::resource('escuela.equivalencias', 'Web\Escuela\EquivalenciasController');
    Route::resource('escuela.requerimientos', 'Web\Escuela\RequerimientoMateriaController');
    Route::resource('escuela.curso_semestre', 'Web\Escuela\CursoSemestreController');
    Route::resource('escuela.cambio_grupos', 'Web\Escuela\CambioGruposController');
    Route::resource('escuela.paralelos', 'Web\Escuela\ParalelosController');
    Route::resource('carta', 'CartaController');


    Route::get('escuela/{escuela}/generador/sql', 'Web\Escuela\GeneradorHorariosController@sql')
        ->name('escuela.generador.sql');
    Route::get('escuela/{escuela}/generador/sql/mock', 'Web\Escuela\GeneradorHorariosController@sqlMock')
        ->name('escuela.generador.sql.mock');
    Route::post('escuela/{escuela}/generador/sql/mock/warmup', 'Web\Escuela\GeneradorHorariosController@sqlMockWarmup')
        ->name('escuela.generador.sql.mock.warmup');
    Route::post('escuela/{escuela}/generador/sql/mock/programar', 'Web\Escuela\GeneradorHorariosController@sqlMockProgramar')
        ->name('escuela.generador.sql.mock.programar');
    Route::get('escuela/{escuela}/generador/ml', 'Web\Escuela\GeneradorHorariosController@ml')
        ->name('escuela.generador.ml');
    Route::post('escuela/{escuela}/generador/ml/warmup', 'Web\Escuela\GeneradorHorariosController@mlWarmup')
        ->name('escuela.generador.ml.warmup');
    Route::post('escuela/{escuela}/generador/ml/inferir', 'Web\Escuela\GeneradorHorariosController@mlInferir')
        ->name('escuela.generador.ml.inferir');
    Route::get('escuela/{escuela}/generador/plantilla', 'Web\Escuela\GeneradorHorariosController@plantilla')
        ->name('escuela.generador.plantilla');
    Route::post('escuela/{escuela}/generador/plantilla/warmup', 'Web\Escuela\GeneradorHorariosController@plantillaWarmup')
        ->name('escuela.generador.plantilla.warmup');
    Route::post('escuela/{escuela}/generador/plantilla/aplicar', 'Web\Escuela\GeneradorHorariosController@plantillaAplicar')
        ->name('escuela.generador.plantilla.aplicar');
    Route::get('escuela/{escuela}/generador/csp', 'Web\Escuela\GeneradorHorariosController@csp')
        ->name('escuela.generador.csp');
    Route::post('escuela/{escuela}/generador/csp/warmup', 'Web\Escuela\GeneradorHorariosController@cspWarmup')
        ->name('escuela.generador.csp.warmup');
    Route::post('escuela/{escuela}/generador/csp/resolver', 'Web\Escuela\GeneradorHorariosController@cspResolver')
        ->name('escuela.generador.csp.resolver');
    Route::resource('escuela.generador', 'Web\Escuela\GeneradorHorariosController');
    Route::resource('escuela.matricula', 'Web\Escuela\MatriculaController');
    // Route::resource('escuela.matriculados_general', 'Web\Escuela\MatriculadosGeneralController');
    Route::resource('escuela.reincorporacion', 'Web\Escuela\ReincorporacionController');

    Route::resource('user.escuela', 'Web\User\EscuelaController');

    Route::resource('solicitud', 'Web\Escuela\SolicitudController');
    Route::get('escuela/{escuela}/mismodocente', 'ReporteDirectorEscuelaController@alternativasMismoDocenteShow')->name('escuela.report.alternativas_mismodocente.show');
    Route::get('escuela/{escuela}/reporte/{semestre}/consolidado', 'ReporteEscuelaController@reporteConsolidado')->name('escuela.reporte.consolidado.index');


    Route::get('escuela/{escuela}/validacion_matricula', 'Web\Escuela\ValidacionMatriculaController@index')->name('escuela.validacion_matricula.index');
    Route::resource('escuela.validacion_silabo', 'Web\Escuela\ValidacionSilaboController');
    Route::resource('escuela.s03', 'Web\Escuela\ReporteS03Controller');
    Route::get('escuela.cursoprogramado', 'Web\Escuela\ValidacionSilaboController@ver_recomendacion')->name('escuela.ver_recomendacion');

    /**
     * Habilitar fórmulas vencidas (reapertura de ingreso de notas)
     */
    Route::get('escuela/{escuela}/habilitar_formulas', 'Web\Escuela\HabilitarFormulasController@index')
        ->name('escuela.habilitar_formulas.index');
    Route::post('escuela/{escuela}/habilitar_formulas/{cursoProgramado}', 'Web\Escuela\HabilitarFormulasController@store')
        ->name('escuela.habilitar_formulas.store');


    Route::resource('escuela.no_presenciales', 'Web\Escuela\NoPresencialesController');
    Route::resource('escuela.virtuales', 'Web\Escuela\CursosVirtualesController');
    Route::resource('escuela.alternativas_horarios', 'Web\Escuela\AlternativasHorariosDisponiblesController');
    Route::resource('escuela.adaptacion_no_presencial', 'Web\Escuela\AdaptacionNoPresencialController');
    Route::resource('escuela.analisis_no_presencial', 'Web\Escuela\AnalisisNoPresencialController');
    Route::get('escuela/{escuela}/constancia_no_presencial', 'Web\Escuela\AnalisisNoPresencialController@constancia');
    Route::post('escuela/{escuela}/constancia_no_presencial', 'Web\Escuela\AnalisisNoPresencialController@subirConstancia');

    Route::get('escuela/prediccion/prematricula', 'Web\Escuela\PrediccionPrematriculaController@index')->name('escuela.prediccion_prematricula.index');


    Route::get('escuelas/bi', 'EscuelaController@bi');

    /**
     * Evaluacion Recursos
     */
    Route::resource('escuela.evaluacion_recursos_digitales', 'Web\Escuela\EvaluacionRecursosDigitalesController');


    Route::get('/escuelas/{escuela}/criticos_virtuales', 'Web\Escuela\CriticosVirtualesController@index');
    Route::get('/api/escuelas/{escuela}/criticos_virtuales', 'Api\Escuela\CriticosVirtualesController@index');
    Route::patch('/api/escuelas/{escuela}/criticos_virtuales/{critico_id}', 'Api\Escuela\CriticosVirtualesController@update');
});


Route::group(['middleware' => ['web', 'director_escuela']], function () {
    Route::get('escuela/{escuela}/carga/imprimir', 'Web\Escuela\CargaController@create_print')->name('escuela.carga.imprimir');
    Route::resource('escuela.carga', 'Web\Escuela\CargaController');
});

/**
 * Horarios
 */
Route::group(['middleware' => ['web', 'auth:admin,alumno']], function () {
    Route::get('escuela/{escuela}/horario/todos', 'Web\Escuela\HorarioController@showAll');
    Route::resource('escuela.egresados', 'Web\Escuela\EgresadosController');

    Route::get('escuela/{escuela}/horario/inconsistencias', 'Web\Escuela\Horario\InconsistenciasController@index')->name('escuela.horario.inconsistencias');
    Route::get('escuela/{escuela}/horario/inconsistencias/consistencia_horas', 'Web\Escuela\Horario\InconsistenciasController@consistenciaHoras')->name('escuela.horario.inconsistencias.consistencia_horas');

    Route::resource('escuela.horario', 'Web\Escuela\Horario2Controller');

    Route::get('escuela/{escuela}/horario/{semestre}/generar', 'Web\Escuela\HorarioController@generarHorario');
    Route::post('escuela/{escuela}/horario/{semestre}/generar', 'Web\Escuela\HorarioController@guardarHorarioGenerado');
    Route::resource('escuela.validacion_horario', 'Web\Escuela\ValidacionHorarioController');

    /**
     * Inasistencias
     */

    Route::get('escuela/{escuela}/asistencia', 'Web\Escuela\AsistenciaController@index')->name('escuela.asistencia.index');
    Route::get('escuela/{escuela}/asistencia/{semestre}', 'Web\Escuela\AsistenciaController@show')->name('escuela.asistencia.show');
    /**
     * Suspensión de clases
     */
    Route::get('suspension/{escuela}', 'Escuela\SuspensionController@show')->name('suspension.show');
    Route::patch('suspension/{escuela}', 'Escuela\SuspensionController@update')->name('suspension.update');

    /**
     *Reprogramación de clases
     */
    Route::get('reprogramacion/{escuela}', 'Inasistencia\ReprogramacionController@verReprogramacion')->name('reprogramacion.verReprogramacion');
    Route::patch('reprogramacion/{clase}', 'Inasistencia\ReprogramacionController@update')->name('reprogramacion.update');


    /**
     * Uso de sva por curso
     */
    Route::get('escuela/{escuela}/sva/{semestre}', 'Web\Escuela\SvaController@show')->name('escuela.sva.show');

    /**
     * Número de horas con cruces de horario por estudiante
     */
    Route::get('estudiante/{escuela}/cruces/{semestre}', 'Web\Escuela\CrucesHorarioController@show')->name('app.escuela.horario.cruces.show');

    /**
     * Indicadores
     */
    Route::get('escuela/{escuela}/indicadores', 'Web\Escuela\IndicadoresController@show')->name('app.escuela.indicadores.gestion_horarios.show');
    Route::get('escuela/{escuela}/indicadores/{semestre}', 'Web\Escuela\IndicadoresController@index')->name('app.escuela.indicadores.gestion_horarios.index');

    /**
     * plan de estudios
     */
    Route::resource('escuela.plan_estudios', 'Web\Escuela\PlanEstudiosController');
    Route::get('escuela/{escuela}/cargarplan', 'Web\Escuela\PlanEstudiosController@cargarplan')->name('cargarplan');
    Route::get('plan/{plan_id}/cargarunidades', 'Web\Escuela\PlanEstudiosController@cargarunidades')->name('cargarunidades');
    Route::get('escuela/{escuela}/verplan', 'Web\Escuela\PlanEstudiosController@verplan')->name('verplan');
    Route::get('escuela/{escuela}/verplan_usako', 'Web\Escuela\PlanEstudiosController@verplan_usako')->name('verplan_usako');
    Route::get('escuela/{escuela}/verobservaciones', 'Web\Escuela\PlanEstudiosController@ver_Observaciones')->name('verobservaciones');
    Route::get('escuela/verescuelas', 'Web\Escuela\PlanEstudiosController@ver_escuelas')->name('verescuelas');
    Route::get('escuela/verespecialidad', 'Web\Escuela\PlanEstudiosController@escuelas')->name('verespecialidad');
    Route::get('escuela/verplanes', 'Web\Escuela\PlanEstudiosController@verplanes')->name('verplanes');

    /**
     * plan de estudios-Oficina de calidad
     */
    Route::get('plan_actualizado', 'Web\Escuela\PlanEstudiosController@ver_plan_calidad')->name('plan_calidad');
    Route::post('plan_actualizado', 'Web\Escuela\PlanEstudiosController@guardar_observacion_pdf')->name('guardar_observaciones_pdf');
    Route::get('ver_escuelas', 'Web\Escuela\PlanEstudiosController@mostrar_escuelas')->name('mostrar_escuelas');
    Route::patch('guardar_observacion/{plan_id}', 'Web\Escuela\PlanEstudiosController@guardar_observacion')->name('guardar_observacion');
    Route::patch('validar_plan/{plan_id}/{validacion}', 'Web\Escuela\PlanEstudiosController@validar_plan')->name('validar_plan');
    Route::get('cargar_observaciones/{plan_id}', 'Web\Escuela\PlanEstudiosController@cargar_observaciones')->name('cargar_observaciones');

    /**
     * Orden Merito
     */
    Route::get('escuela/{escuela}/merito', 'Web\Escuela\OrdenMeritoController@index')->name('app.escuela.reportes.orden_merito');

    /**
     * Archivos
     */
    Route::get('mejora_competencias', 'HomeController@mejora_competencias');
});
