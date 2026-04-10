<?php

/**
 * --------------------------------------------------------------------------
 * Plan de Estudios
 * --------------------------------------------------------------------------
 *
 * Rutas para el API del Sistema de Plan de Estudios de la Universidad Nacional Santiago Antunez de Mayolo
 *
 */

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['web', 'auth:admin']], function () {

   Route::get('plan/emergencia', 'PlanesController@emergencia')->name('plan.emergencia');
   Route::post('plan/emergencia', 'PlanesController@guardarEmergencia')->name('plan.emergencia.store');

   /**Finales*/
   Route::get('plan/{plan}/datos_generales', 'PlanesController@obtenerDatosGenerales')->name('plan.datos_generales');
   Route::post('plan/{plan}/datos_generales', 'PlanesController@guardarDatosGenerales')->name('plan.datos_generales.store');

   Route::get('plan/{plan}/descripcion_carrera', 'PlanesController@obtenerDescripcionCarrera')->name('plan.descripcion_carrera');
   Route::post('plan/{plan}/descripcion_carrera', 'PlanesController@guardarDescripcionCarrera')->name('plan.descripcion_carrera.store');

   Route::get('plan/{plan}/estudio_demanda', 'PlanesController@obtenerEstudioDemanda')->name('plan.estudio_demanda');
   Route::post('plan/{plan}/estudio_demanda', 'PlanesController@guardarEstudioDemanda')->name('plan.estudio_demanda.store');

   Route::get('plan/{plan}/modelo_educativo', 'PlanesController@obtenerModeloEducativo')->name('plan.modelo_educativo');
   Route::post('plan/{plan}/modelo_educativo', 'PlanesController@guardarModeloEducativo')->name('plan.modelo_educativo.store');

   Route::get('plan/{plan}/perfil_egreso', 'PlanesController@obtenerPerfilEgreso')->name('plan.perfil_egreso');
   Route::post('plan/{plan}/perfil_egreso', 'PlanesController@guardarPerfilEgreso')->name('plan.perfil_egreso.store');

   Route::get('plan/{plan}/cursos', 'PlanesController@obtenerCursos')->name('plan.cursos');
   Route::post('plan/{plan}/cursos', 'PlanesController@guardarCurso')->name('plan.cursos.store');
   Route::delete('plan/{plan}/cursos/{curso}', 'PlanesController@eliminarCurso')->name('plan.cursos.destroy');
   Route::patch('plan/{plan}/cursos/{curso}', 'PlanesController@editarCurso')->name('plan.cursos.update');

   Route::get('plan/{plan}/equivalencias', 'PlanesController@obtenerEquivalencias')->name('plan.equivalencias');
   Route::post('plan/{plan}/equivalencias', 'PlanesController@guardarEquivalencia')->name('plan.equivalencias.store');
   Route::delete('plan/{plan}/equivalencias', 'PlanesController@eliminarEquivalencia')->name('plan.equivalencias.destroy');

   Route::get('plan/{plan}/equivalencias-dobles', 'PlanesController@obtenerEquivalenciasDobles')->name('plan.equivalencias_dobles');
   Route::post('plan/{plan}/equivalencias-dobles', 'PlanesController@guardarEquivalenciaDoble')->name('plan.equivalencias_dobles.store');
   Route::delete('plan/{plan}/equivalencias-dobles', 'PlanesController@eliminarEquivalenciaDoble')->name('plan.equivalencias_dobles.destroy');

   Route::get('plan/{plan}/area_general', 'PlanesController@obtenerAreaGeneral')->name('plan.area_general');
   Route::post('plan/{plan}/area_general', 'PlanesController@guardarAreaGeneral')->name('plan.area_general.store');

   Route::get('plan/{plan}/plan_estudios', 'PlanesController@obtenerPlanEstudios')->name('plan.plan_estudios');
   Route::post('plan/{plan}/plan_estudios', 'PlanesController@guardarPlanEstudios')->name('plan.plan_estudios.store');

   Route::get('plan/{plan}/perfil_docente', 'PlanesController@obtenerPerfilDocente')->name('plan.perfil_docente');
   Route::post('plan/{plan}/perfil_docente', 'PlanesController@guardarPerfilDocente')->name('plan.perfil_docente.store');

   Route::get('plan/{plan}/implementacion_curriculo', 'PlanesController@obtenerImplementacionCurriculo')->name('plan.implementacion_curriculo');
   Route::post('plan/{plan}/implementacion_curriculo', 'PlanesController@guardarImplementacionCurriculo')->name('plan.implementacion_curriculo.store');

   Route::get('plan/{plan}/graduacion', 'PlanesController@obtenerGraduacion')->name('plan.graduacion');
   Route::post('plan/{plan}/graduacion', 'PlanesController@guardarGraduacion')->name('plan.graduacion.store');

   Route::get('plan/{plan}/recursos', 'PlanesController@obtenerRecursos')->name('plan.recursos');
   Route::post('plan/{plan}/recursos', 'PlanesController@guardarRecursos')->name('plan.recursos.store');

   Route::get('plan/{plan}/coherencia', 'PlanesController@obtenerCoherencia')->name('plan.coherencia');
   Route::post('plan/{plan}/coherencia', 'PlanesController@guardarCoherencia')->name('plan.coherencia.store');

   Route::get('plan/{plan}/valoracion', 'PlanesController@obtenerValoracion')->name('plan.valoracion');
   Route::post('plan/{plan}/valoracion', 'PlanesController@guardarValoracion')->name('plan.valoracion.store');


   /**Temporales*/
   Route::get('plan/{plan}/diagnostico', 'PlanesController@obtenerDiagnostico')->name('plan.diagnostico');
   Route::post('plan/{plan}/diagnostico', 'PlanesController@guardarDiagnostico')->name('plan.diagnostico.store');

   Route::get('plan/{plan}/areas_formacion', 'PlanesController@obtenerAreasFormacion')->name('plan.areas_formacion');
   Route::post('plan/{plan}/areas_formacion', 'PlanesController@guardarAreasFormacion')->name('plan.areas_formacion.store');

   Route::get('plan/{plan}/organizacion', 'PlanesController@obtenerOrganizacion')->name('plan.organizacion');
   Route::post('plan/{plan}/organizacion', 'PlanesController@guardarOrganizacion')->name('plan.organizacion.store');

   Route::get('plan/{plan}/sumillas', 'PlanesController@obtenerSumillas')->name('plan.sumillas');
   Route::post('plan/{plan}/sumillas', 'PlanesController@guardarSumillas')->name('plan.sumillas.store');

   // Route::get('plan/{plan}/perfil_docente', 'PlanesController@obtenerPerfilDocente')->name('plan.perfil_docente');
   //Route::post('plan/{plan}/perfil_docente', 'PlanesController@guardarSumillas')->name('plan.perfil_docente.store');

   Route::get('plan/{plan}/graduacion', 'PlanesController@obtenerGraduacion')->name('plan.graduacion');
   Route::post('plan/{plan}/graduacion', 'PlanesController@guardarGraduacion')->name('plan.graduacion.store');
});
