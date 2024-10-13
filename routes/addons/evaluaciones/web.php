<?php

Route::group(['middleware' => ['auth:admin,docente,alumno']], function () {
    Route::resource('evaluacion', 'EvaluacionController');
    Route::resource('emprendedores', 'EmprendedorController');
    Route::resource('progreso', 'ProgresoController');

    Route::resource('tecnologias', 'TecnologiasDigitalesController');
    Route::resource('ficha_docente', 'FichaDocenteController');
    Route::resource('necesidades_capacitacion', 'NecesidadesCapacitacionController');
    Route::resource('actualizacion_datos', 'ActualizacionDatosController');
    Route::resource('entrega_datos_moviles', 'EntregaDatosMovilesController');
    Route::resource('renovacion_datos_moviles', 'RenovacionDatosMovilesController');
    Route::resource('autoevaluacion_campus', 'AutoevaluacionCampusController');

    Route::get('ubigeo/departamentos', 'UbigeosController@departamentos');
    Route::get('ubigeo/provincias/{departamento}', 'UbigeosController@provincias');
    Route::get('ubigeo/distritos/{provincia}', 'UbigeosController@distritos');
    Route::get('ubigeo/localidades/{distrito}', 'UbigeosController@localidades');

    
    Route::get('servicio_educativo/alumnos', 'ServicioEducativoController@alumnos')->name('evaluaciones.servicio_educativo.alumnos.create');
    Route::post('servicio_educativo/alumnos', 'ServicioEducativoController@alumnosStore')->name('evaluaciones.servicio_educativo.alumnos.store');

    Route::get('servicio_educativo/docentes', 'ServicioEducativoController@docentes')->name('evaluaciones.servicio_educativo.docentes.create');
    Route::post('servicio_educativo/docentes', 'ServicioEducativoController@docentesStore')->name('evaluaciones.servicio_educativo.docentes.store');

    
    Route::resource('fe_retorno_clases', 'FeRetornoClasesController');

    Route::get('seguimiento/estudiantes', 'SeguimientoEstudiantesController@alumnos')->name('evaluaciones.seguimiento_estudiantes.alumnos.create');
    Route::post('seguimiento/estudiantes', 'SeguimientoEstudiantesController@alumnosStore')->name('evaluaciones.seguimiento_estudiantes.alumnos.store');

    Route::get('seguimiento/ingresantes', 'SeguimientoIngresantesController@alumnos')->name('evaluaciones.seguimiento_ingresantes.alumnos.create');
    Route::post('seguimiento/ingresantes', 'SeguimientoIngresantesController@alumnosStore')->name('evaluaciones.seguimiento_ingresantes.alumnos.store');

    Route::get('actualizacion_perfil', 'ActualizacionPerfilController@create')->name('evaluaciones.actualizacion_perfil.create');
    Route::post('actualizacion_perfil', 'ActualizacionPerfilController@store')->name('evaluaciones.actualizacion_perfil.store');

    
    Route::get('opinionsga/alumnos', 'OpinionSatisfaccionSGAController@create')->name('evaluaciones.opinionsga.alumnos.create');
    Route::post('opinionsga/alumnos', 'OpinionSatisfaccionSGAController@store')->name('evaluaciones.opinionsga.alumnos.store');
    Route::get('opinionsga/docentes', 'OpinionSatisfaccionSGAController@docentesCreate')->name('evaluaciones.opinionsga.docentes.create');
    Route::post('opinionsga/docentes', 'OpinionSatisfaccionSGAController@docentesStore')->name('evaluaciones.opinionsga.docentes.store');
});