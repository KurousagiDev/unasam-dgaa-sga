<?php
/**
 * --------------------------------------------------------------------------
 * Plan de Estudios
 * --------------------------------------------------------------------------
 *
 * Rutas para el Sistema de Plan de Estudios de la Universidad Nacional Santiago Antunez de Mayolo
 *
 */
use Illuminate\Support\Facades\Route;

/**
 * Planes de estudio
 */
Route::group(['middleware' => ['web', 'auth:admin']], function () {
    
   Route::get('plan/emergencia', 'PlanesController@emergencia')->name('plan.emergencia');
   
   Route::get('plan', 'PlanesController@index')->name('plan.index');
   Route::get('plan/create', 'PlanesController@create')->name('plan.create');
   Route::post('plan', 'PlanesController@store')->name('plan.store');
   Route::get('plan/{plan}', 'PlanesController@show')->name('plan.show');
   Route::get('plan/{plan}/edit', 'PlanesController@edit')->name('plan.edit');
   Route::put('plan/{plan}', 'PlanesController@update')->name('plan.update');
   Route::delete('plan/{plan}', 'PlanesController@destroy')->name('plan.destroy');
   
   Route::get('plan/{plan}/edit2', 'PlanesController@edit2');
   Route::get('plan/{plan}/test', 'PlanesController@show_test');
   Route::get('plan/{plan}/reunion', 'PlanesController@reunion')->name('plan.reunion');
   Route::get('plan/{plan}/observaciones', 'PlanesController@observaciones')->name('plan.observaciones');
   /**Finales**/
   Route::get('plan/{plan}/datos_generales', 'PlanesController@datosGenerales')->name('plan.datos_generales');
   Route::get('plan/{plan}/descripcion_carrera', 'PlanesController@descripcionCarrera')->name('plan.descripcion_carrera');
   Route::get('plan/{plan}/estudio_demanda', 'PlanesController@estudioDemanda')->name('plan.estudio_demanda');
   Route::get('plan/{plan}/modelo_educativo', 'PlanesController@modeloEducativo')->name('plan.modelo_educativo');
   Route::get('plan/{plan}/perfil_egreso', 'PlanesController@perfilEgreso')->name('plan.perfil_egreso');
   Route::get('plan/{plan}/cursos', 'PlanesController@cursos')->name('plan.cursos');
   Route::get('plan/{plan}/equivalencias', 'PlanesController@equivalencias')->name('plan.equivalencias');
   Route::get('plan/{plan}/equivalencias-dobles', 'PlanesController@equivalenciasDobles')->name('plan.equivalencias_dobles');
   Route::get('plan/{plan}/area_general', 'PlanesController@areaGeneral')->name('plan.area_general');
   Route::get('plan/{plan}/plan_estudios', 'PlanesController@planEstudios')->name('plan.plan_estudios');
   Route::get('plan/{plan}/perfil_docente', 'PlanesController@perfilDocente')->name('plan.perfil_docente');
   Route::get('plan/{plan}/implementacion_curriculo', 'PlanesController@implementacionCurriculo')->name('plan.implementacion_curriculo');
   Route::get('plan/{plan}/graduacion', 'PlanesController@graduacion')->name('plan.graduacion');
   Route::get('plan/{plan}/recursos', 'PlanesController@recursos')->name('plan.recursos');
   Route::get('plan/{plan}/coherencia', 'PlanesController@coherencia')->name('plan.coherencia');
   Route::get('plan/{plan}/valoracion', 'PlanesController@valoracion')->name('plan.valoracion');
   /** Departamentos 
   
   Route::get('departamento/{departamento}/cursos', 'Departamento\CursosController@index')->name('departamento.cursos.index');
   Route::get('departamento/{departamento}/cursos/create', 'Departamento\CursosController@create')->name('departamento.cursos.create');
   Route::post('departamento/{departamento}/cursos', 'Departamento\CursosController@store')->name('departamento.cursos.store');
   Route::get('departamento/{departamento}/cursos/{curso}', 'Departamento\CursosController@show')->name('departamento.cursos.show');
   Route::get('departamento/{departamento}/cursos/{curso}/edit', 'Departamento\CursosController@edit')->name('departamento.cursos.edit');
   Route::put('departamento/{departamento}/cursos/{curso}', 'Departamento\CursosController@update')->name('departamento.cursos.update');
   Route::delete('departamento/{departamento}/cursos/{curso}', 'Departamento\CursosController@destroy')->name('departamento.cursos.destroy');
 
   Route::post('cursos/{curso}/observaciones_sumilla', 'Departamento\CursosController@guardarObservaciones')->name('cursos.observaciones_sumilla');
   Route::delete('observaciones_sumilla/{observacion}', 'Departamento\CursosController@eliminarObservacion')->name('observaciones_sumilla.delete');
     */
   /**Temporales**/
   Route::get('plan/{plan}/diagnostico', 'PlanesController@diagnostico')->name('plan.diagnostico');
   Route::get('plan/{plan}/areas_formacion', 'PlanesController@areasFormacion')->name('plan.areas_formacion');
   Route::get('plan/{plan}/organizacion', 'PlanesController@organizacion')->name('plan.organizacion');
   Route::get('plan/{plan}/sumillas', 'PlanesController@sumillas')->name('plan.sumillas');
   Route::get('plan/{plan}/perfil_docente', 'PlanesController@perfilDocente')->name('plan.perfil_docente');
   //Route::get('plan/{plan}/graduacion', 'PlanesController@graduacion')->name('plan.graduacion');
   //Route::get('plan/{plan}/recursos', 'PlanesController@recursos')->name('plan.recursos');
});
