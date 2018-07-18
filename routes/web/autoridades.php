<?php
/**
 * Created by PhpStorm.
 * User: Jaime Correa
 * Date: 19/09/2016
 * Time: 9:42
 */

/**
 * Rutas accesibles exclusivamente para administradores
 *
 *
 * Bienestar Universitario
 */

Route::group(['middleware' => ['auth:admin,alumno']], function () {
    Route::resource('ficha', 'FichaSocioeconomicaController');
    Route::resource('alumno.ficha', 'FichaAlumnoController');
});


/**
 * Para directores de escuela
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
    Route::resource('escuela.requerimientos', 'Web\Escuela\PreMatriculaController');
    Route::resource('escuela.cambio_grupos', 'Web\Escuela\CambioGruposController');
    Route::resource('carta', 'CartaController');


    Route::resource('escuela.generador', 'Web\Escuela\GeneradorHorariosController');
    Route::resource('escuela.matricula', 'Web\Escuela\MatriculaController');
    //Route::resource('escuela.matriculados_general', 'Web\Escuela\MatriculadosGeneralController');

    Route::resource('user.escuela', 'Web\User\EscuelaController');

    Route::resource('solicitud','Web\Escuela\SolicitudController');
    Route::get('escuela/{escuela}/mismodocente', 'ReporteDirectorEscuelaController@alternativasMismoDocenteShow')->name('escuela.report.alternativas_mismodocente.show');
    Route::get('escuela/{escuela}/reporte/{semestre}/consolidado', 'ReporteEscuelaController@reporteConsolidado')->name('escuela.reporte.consolidado.index');

});


Route::group(['middleware' => ['web', 'director_escuela']], function () {
    Route::get('escuela/{escuela}/carga/imprimir', 'Web\Escuela\CargaController@create_print')->name('escuela.carga.imprimir');
    Route::resource('escuela.carga', 'Web\Escuela\CargaController');

});
/**
 * Supervisión
 */
Route::group(['prefix' => 'supervision', 'middleware' => ['web', 'director_escuela']], function () {
    Route::resource('s07', 'Web\Supervision\S07Controller');
    Route::resource('escuela.s04', 'Web\Supervision\S04Controller');
});

Route::group(['middleware' => ['web', 'auth:admin,alumno']], function () {
    Route::get('escuela/{escuela}/horario/todos', 'Web\Escuela\HorarioController@showAll');

    Route::resource('escuela.horario', 'Web\Escuela\HorarioController');
    Route::get('escuela/{escuela}/horario/{semestre}/generar', 'Web\Escuela\HorarioController@generarHorario');
    Route::post('escuela/{escuela}/horario/{semestre}/generar', 'Web\Escuela\HorarioController@guardarHorarioGenerado');
    Route::resource('escuela.validacion_horario', 'Web\Escuela\ValidacionHorarioController');
});


/**
 * Directores de Departamento
 */

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('departamento/{departamentoacademico}/formula', 'ReporteDirectorDepartamentoController@formula')->name('director_departamento.formula');
    Route::resource('revisionformula', 'RevisionFormulaController');
    Route::get('departamento/{departamentoacademico}/mismodocente/alternativas', 'ReporteDirectorDepartamentoController@alternativasMismoDocente')->name('departamento.report.alternativas_mismodocente');
    Route::get('departamento/{departamentoacademico}/mismodocente', 'ReporteDirectorDepartamentoController@alternativasMismoDocenteShow')->name('departamento.report.alternativas_mismodocente.show');

    Route::resource('departamento.ajuste', 'Programacion\Departamentos\AjusteCargaController');
    Route::resource('departamento.cumplimiento', 'Web\Departamento\Supervision\CumplimientoController');
    Route::resource('departamento.actas', 'Web\Departamento\Supervision\ActasController');
    Route::resource('departamento.encuesta_academica', 'Web\Departamento\EncuestaController');
    Route::resource('encuesta_academica', 'Web\Departamento\EncuestaController');
    Route::resource('departamento', 'Web\Departamento\DepartamentoController');
    Route::resource('departamento.horario', 'Web\Departamento\HorarioController');
    Route::get('departamento/{departamento}/carga/imprimir', 'Web\Departamento\CargaController@create_print')->name('departamento.carga.imprimir');
    Route::resource('departamento.carga', 'Web\Departamento\CargaController');
    Route::resource('escuela.dni', 'Web\Escuela\DniController');
//
});
Route::group(['middleware' => ['web', 'auth:admin'], 'prefix' => 'nivelacion'], function () {
    Route::resource('departamento.precarga', 'Programacion\Departamentos\CargaController');
    Route::resource('departamento.carga', 'Nivelacion\Departamentos\CargaController');
    Route::resource('boletas', 'Nivelacion\BoletaController');
});
Route::group(['prefix' => 'supervision', 'middleware' => ['web', 'auth:admin']], function () {
    Route::resource('s06', 'Web\Supervision\S06Controller');
});


/**
 * Secretarios de facultad
 */
Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::resource('resolucion', 'Web\Resolucion\ResolucionController');
});

/**
 * Personal de OGE
 */
Route::group(['middleware' => ['web', 'permisos']], function () {
    Route::get('docente/{departamentoAcademico}/export/{semestre}', 'DocenteController@export')->name('docente.export');
    Route::resource('docente', 'DocenteController');
    Route::get('download/silabo', 'SilaboController@export_index')->name('silabo.export.index');
    Route::post('download/silabo', 'SilaboController@export')->name('silabo.export');
    Route::get('download/{semestre}/foto', 'FotoController@download')->name('alumno.foto.export');


});
Route::get('actividad_semestral/{semestre}', 'ActividadSemestralController@showAll');

/**
 * Jefes de laboratorio
 */

require 'autoridades/jefes_laboratorio.php';
require 'autoridades/asesoria_juridica.php';

/**
 * TODO
 * Clasificar
 */
Route::group(['middleware' => ['web', 'auth:admin']], function () {

    Route::resource('cursos', 'Maestros\CursoController');
    Route::resource('ambiente.horario', 'Web\Ambiente\HorarioController');


    //Route::resource('modulo', 'Maestros\ModuloController');
});

Route::group(['middleware' => ['web', 'auth:admin,docente']], function () {
    Route::resource('actas', 'ActaController');
    Route::resource('variables', 'Actas\VariableController');
});
/*
Route::group(['prefix' => 'actas', 'middleware' => ['web','auth:admin']], function () {
    Route::get('cursos', 'Maestros\CursoController@index');
});
*/


