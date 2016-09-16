<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| This route group applies the "web" middleware group to every route
| it contains. The "web" middleware group is defined in your HTTP
| kernel and includes session state, CSRF protection, and more.
|
*/
/**
 * Rutas generales
 */
Route::group(['middleware' => ['web']], function () {
    Route::auth();
    Route::get('/', 'HomeController@index');
    Route::get('/landing', function () {
        return view('auth.redirect');
    });

    /* Route::get('/gracias', function () {
         return view('pages.gracias');
     });

     Route::get('/test', 'TestController@test');
     Route::resource('inscripcion', 'InscripcionController');
    */
});

Route::group(['middleware' => ['web', 'auth:admin,docente,alumno']], function () {
    Route::resource('encuesta', 'EncuestaDocenteController');
    Route::resource('escuela.horario', 'HorarioController');
    Route::resource('escuela.plancurricular', 'PlanCurricularController');
});

/**
 * Alumnos
 */

Route::group(['middleware' => 'web'], function () {

    Route::resource('alumno', 'AlumnoController');
});

Route::group(['middleware' => ['web', 'auth:admin,alumno', 'encuesta']], function () {
    Route::get('notificacion/{noti}', 'AlumnoController@showNoti')->name('notificacion.show');
    Route::get('alumno/{alumno}/rci', 'AlumnoController@rci')->name('alumno.rci.show');
    Route::get('alumno/{alumno}/photo', 'AlumnoController@uploadPhoto')->name('alumno.photo');
    Route::post('alumno/{alumno}/photo', 'AlumnoController@savePhoto')->name('alumno.photo.store');
    Route::get('alumno/{alumno}/notas/{semestre}', 'ReporteAlumnoController@notas')->name('alumno.notas');
    Route::get('alumno/{alumno}/notas2/{semestre}', 'ReporteAlumnoController@notas2')->name('alumno.notas2');

    Route::resource('alumno.horario', 'AlumnoController');
    Route::resource('alumno.encuesta', 'EncuestaController');
    Route::resource('alumno.matricula', 'MatriculaController');
    //Route::resource('alumno.prematricula', 'PreMatriculaController');
});

/**
 * Reportes
 */
Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('report/fotos', 'ReporteEscuelaController@fotos_general')->name('report.alumno.fotos');
    Route::resource('foto', 'FotoController');
    Route::get('desaprobados', 'ReporteEscuelaController@desaprobados')->name('report.terceravez');
    Route::get('escuela/{escuela}/silabo', 'ReporteEscuelaController@silabo')->name('report.silabo');
    Route::get('alumno/{alumno}/reporte/cuartamatricula', 'ReporteAlumnoController@cuartaMatricula')->name('report.cuartaMatricula');
});

/**
 *
 */

/**
 * Bienestar
 */
Route::group(['middleware' => ['web']], function () {
    Route::resource('ficha', 'FichaSocioeconomicaController');
    Route::resource('alumno.ficha', 'FichaAlumnoController');
});

/**
 * Legajos docentes
 */
Route::group(['middleware' => ['web', 'auth:admin,docente']], function () {
    Route::resource('trabajador.docente', 'TrabajadorDocenteController');
});

/**
 * Formulas y Notas
 */

Route::group(['middleware' => ['web', 'auth:admin,docente', 'fichadocente']], function () {
    Route::resource('silabo', 'SilaboController');
    Route::resource('trabajador.silabo', 'TrabajadorSilaboController');
    Route::post('formula/{formula}/criterio', 'FormulaController@guardarCriterio');
    Route::resource('formula', 'FormulaController');
    Route::resource('trabajador.formula', 'TrabajadorFormulaController');
    Route::get('nota/{curso}/repair', 'NotaController@repairSecciones');
    Route::get('nota/{curso}/repair/alumnos', 'NotaController@repairNumeroAlumnos');
    Route::get('nota/{curso}/show2', 'NotaController@show2');
    Route::resource('nota', 'NotaController');
    Route::get('sustitorio/{curso}/final', 'SustitutorioController@notaFinal');
    Route::patch('acta/{curso}/corregir', 'ActaController@corregir');

    Route::resource('acta', 'ActaController');
    Route::resource('sustitorio', 'SustitutorioController');

});

/**
 * Maestros
 */
Route::group(['middleware' => ['web', 'auth:admin']], function () {

    //Solo Semestre->No mover ^
    Route::resource('semestre', 'SemestreController');

});

/**
 * Trabajadores
 */

Route::group(['middleware' => ['web', 'auth:admin,docente']], function () {
    Route::resource('trabajador', 'TrabajadorController');
});

/**
 * Usuarios
 */

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::resource('user', 'UserController');
});


/**
 * Manual
 */

Route::group(['middleware' => ['web', 'auth:admin,docente']], function () {
    Route::get('manual', function () {
        return redirect(asset('res/ManualDocenteSIGA.pdf'));
    })->name('manual.show');
});

/**
 * APIs
 */

Route::group(['middleware' => ['web']], function () {

    Route::resource('posts', 'PostsController');
    Route::get('departamento', 'UbigeoController@departamento');
    Route::get('provincia/{departamento}', 'UbigeoController@provincia');
    Route::get('distrito/{provincia}', 'UbigeoController@distrito');
});

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('download/foto', 'FotoController@download');
    Route::get('escuela/{escuela}/matricula/proyeccion', 'ResumenMatriculaController@proyeccion')->name('escuela.matricula.proyeccion');


});

/**
 * Para directores de escuela
 */
Route::group(['middleware' => ['web', 'director_escuela']], function () {
    Route::resource('escuela.malla', 'MallaController');
    Route::get('escuela/{escuela}/matricula/comparacion', 'ResumenMatriculaController@comparacion')->name('escuela.matricula.comparacion');
    //Route::get('escuela/{escuela}/matricula/proyeccion', 'ResumenMatriculaController@proyeccion')->name('escuela.matricula.proyeccion');
    //Route::post('escuela/{escuela}/matricula/proyeccion', 'ResumenMatriculaController@store')->name('escuela.matricula.proyeccion.store');
    Route::resource('resolucion', 'ResolucionController');
    Route::get('escuela/{escuela}/riesgoacademico', 'ReporteDirectorEscuelaController@riesgoAcademico')->name('escuela.report.riesgoacademico');
    Route::get('mismodocente', 'ReporteDirectorEscuelaController@mismoDocente')->name('report.terceravez_mismodocente');
    Route::get('escuela/{escuela}/mismodocente/alternativas', 'ReporteDirectorEscuelaController@alternativasMismoDocente')->name('escuela.report.alternativas_mismodocente');
    Route::get('escuela/{escuela}/mismodocente', 'ReporteDirectorEscuelaController@alternativasMismoDocenteShow')->name('escuela.report.alternativas_mismodocente.show');
});


/**
 * Directores de Departamento
 */

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('departamento/{departamentoacademico}/formula', 'ReporteDirectorDepartamentoController@formula')->name('director_departamento.formula');
    Route::resource('revisionformula', 'RevisionFormulaController');
    Route::get('departamento/{departamentoacademico}/mismodocente/alternativas', 'ReporteDirectorDepartamentoController@alternativasMismoDocente')->name('departamento.report.alternativas_mismodocente');
    Route::get('departamento/{departamentoacademico}/mismodocente', 'ReporteDirectorDepartamentoController@alternativasMismoDocenteShow')->name('departamento.report.alternativas_mismodocente.show');

});


/**
 * Personal de OGE
 */
Route::group(['middleware' => ['web', 'personal_oge']], function () {
    Route::resource('docente', 'DocenteController');
});


