<?php

Route::group(['prefix' => 'asistencia'], function () {
    Route::get('client', 'Web\Asistencia\AsistenciaController@client');
    Route::get('course', 'Web\Asistencia\AsistenciaController@course');
    Route::post('start_session', 'Web\Asistencia\AsistenciaController@start_session');
    Route::post('unasist', 'Web\Asistencia\AsistenciaController@unasist');
});


  /** INDICADORES API */

  Route::get('indicadores/api', 'IndicadoresController@api');

  Route::get('/api/indicadores/proceso_docente/01', 'Web\Indicadores\Calidad\ProcesoDocenteController@docente');
  Route::get('/api/indicadores/proceso_docente/departamento/{numero}', 'Web\Indicadores\Calidad\ProcesoDocenteController@departamento');
  Route::get('/api/indicadores/proceso_docente/facultad/{numero}', 'Web\Indicadores\Calidad\ProcesoDocenteController@facultad');

  
  Route::get('/api/indicadores/ensenianza_aprendizaje/01', 'Web\Indicadores\Calidad\EnsenianzaAprendizajeController@estudiante');
  Route::get('/api/indicadores/ensenianza_aprendizaje/{tipo}/02', 'Web\Indicadores\Calidad\EnsenianzaAprendizajeController@cursos');
  Route::get('/api/indicadores/ensenianza_aprendizaje/{tipo}/11', 'Web\Indicadores\Calidad\EnsenianzaAprendizajeController@indicador_11');
  Route::get('/api/indicadores/ensenianza_aprendizaje/{tipo}/12', 'Web\Indicadores\Calidad\EnsenianzaAprendizajeController@indicador_12');
  Route::get('/api/indicadores/ensenianza_aprendizaje/escuela/{numero}', 'Web\Indicadores\Calidad\EnsenianzaAprendizajeController@escuela');
  Route::get('/api/indicadores/ensenianza_aprendizaje/facultad/{numero}', 'Web\Indicadores\Calidad\EnsenianzaAprendizajeController@facultad');

  
  Route::get('/api/indicadores/proceso_matricula/escuela/{numero}', 'Web\Indicadores\Calidad\ProcesoMatriculaController@escuela');
  Route::get('/api/indicadores/proceso_matricula/facultad/{numero}', 'Web\Indicadores\Calidad\ProcesoMatriculaController@facultad');

  Route::get('/api/indicadores/tutoria_consejeria/departamento/{numero}', 'Web\Indicadores\Calidad\TutoriaConsejeriaController@departamento');
  Route::get('/api/indicadores/tutoria_consejeria/escuela/{numero}', 'Web\Indicadores\Calidad\TutoriaConsejeriaController@escuela');
  Route::get('/api/indicadores/tutoria_consejeria/facultad/{numero}', 'Web\Indicadores\Calidad\TutoriaConsejeriaController@facultad');

  Route::get('/api/indicadores/extra/indicadores/06/36', 'Web\Indicadores\Calidad\ExtraController@indicador36');
  Route::get('/api/indicadores/extra/indicadores/06/37', 'Web\Indicadores\Calidad\ExtraController@indicador37');
  Route::get('/api/indicadores/extra/indicadores/06/{numero}', 'Web\Indicadores\Calidad\ExtraController@indicador');


  Route::get('/api/estp/alumnos/{semestre}', 'Web\Indicadores\Calidad\ExtraController@estpAlumnos');
  Route::get('/api/estp/docentes/{semestre}', 'Web\Indicadores\Calidad\ExtraController@estpDocentes');
  Route::get('/api/estp/egresados/{semestre}', 'Web\Indicadores\Calidad\ExtraController@estpEgresados');


  Route::get('/api/alumnos/{dni}/matricula/monto', 'Web\Alumno\MatriculaController@apiMontoMatricula');
  Route::get('/api/alumnos/{dni}/datos', 'Web\Alumno\MatriculaController@apiDatosAlumno');
  Route::get('/api/facultad/docentes/{semestre}', 'Web\Alumno\MatriculaController@apiDocentes');
  Route::get('/api/facultad/docentes/detalle/{semestre}', 'Web\Alumno\MatriculaController@apiDocentesDetalle');

  /** User API Routes */
  Route::get('/api/usuarios/alumnos', 'Api\UserController@alumnos');
  Route::get('/api/usuarios/docentes', 'Api\UserController@docentes');
  Route::get('/api/usuarios/administrativos', 'Api\UserController@administrativos');

  
  /** Procesos automaticos */
  Route::get('/api/procesos/sincronizar_egresados', 'Api\ProcesosAutomaticosController@sincronizarEgresados');
  Route::get('/api/procesos/sincronizar_curriculas', 'Api\ProcesosAutomaticosController@sincronizarCurriculas');
  Route::get('/api/procesos/sincronizar_facultades', 'Api\ProcesosAutomaticosController@sincronizarFacultades');
  Route::get('/api/procesos/sincronizar_semestres', 'Api\ProcesosAutomaticosController@sincronizarSemestres');

  /** Horario Docente API Routes */
  Route::get('/api/horario/docente/{dni}/{semestre}', 'Api\HorarioDocenteController@horario');