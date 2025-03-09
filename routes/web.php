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
require 'web/generales.php';

/**
 * Alumnos
 */
require 'web/alumnos.php';

/**
 * Docentes
 */
require 'web/docentes.php';

/**
 * Autoridades
 *
 */
require 'web/autoridades.php';

/**
 * Administradores
 *
 */
require 'web/administradores.php';

/**
 * Reportes
 */
require 'web/reportes.php';



/**
 * Trabajadores.
 */

Route::group(['middleware' => ['web', 'auth:admin,docente']], function () {
    Route::resource('trabajador', 'TrabajadorController');
    Route::resource('carga', 'Web\Departamento\CargaController');
});

/**
 * Usuarios
 */

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::resource('user', 'UserController');
    Route::resource('riesgo_academico', 'Web\Escuela\RiesgoAcademicoController');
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


Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('escuela/{escuela}/matricula/comparacion', 'ResumenMatriculaController@comparacion')->name('escuela.matricula.comparacion'); // De Routes ANtiguo

    Route::get('escuela/{escuela}/matricula/proyeccion', 'ResumenMatriculaController@proyeccion')->name('escuela.matricula.proyeccion');


});


/**
 * Maestros
 */
Route::group(['middleware' => ['web', 'auth:admin']], function () {

    //Solo Semestre->No mover ^
      Route::resource('semestre', 'SemestreController');

    Route::get('padron/general', 'PadronController@general');
    Route::get('padron/especifico', 'PadronController@especifico');
    Route::get('padron/guia', 'PadronController@alumnosCurso');
    
    Route::get('indicadores/silabos/por_semana/{semestre}', 'IndicadoresController@silabosPorSemana');
});

Route::delete('semestres', 'Maestros\SemestreController@delete');
Route::resource('semestres', 'Maestros\SemestreController');

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('test', 'TestController@test');
    Route::get('test2', 'TestController@test2');
    Route::get('api/test', 'TestController@api');
});

//Route::resource('lugar', 'Maestros\LugarController');
Route::get('reportes', 'ReporteController@index');
Route::get('normativa', 'ReporteController@normativa');
Route::get('manuales', 'ReporteController@manuales');
Route::get('privacidad', 'ReporteController@privacidad');
Route::get('miembros_de_mesa', 'ReporteController@miembrosDeMesa');
Route::get('sva', 'ReporteController@sva');
Route::post('sva/reset_password', 'ReporteController@svaResetPassword');
Route::get('indicadores', 'ReporteController@indicadores')->name('indicadores.index');
Route::get('desaprobados/general', 'ReporteController@desaprobadosGeneral');

Route::get('test2', 'TestController@test2');

Route::resource('facultad', 'FacultadController');
Route::resource('escuela', 'EscuelaController');
Route::get('egresados', 'ReporteController@egresados');

/**
 * Econometria 2 - Economia - Desde 2014.
 */

Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('chorario', 'CrearHorariosController@index');
    Route::post('chorario', 'CrearHorariosController@store');
});


/**
 * Tutoria
 */
Route::group(['prefix' => 'tutoria', 'middleware' => ['web', 'auth:admin,docente,alumno']], function () {
Route::get('', 'HomeController@tutoria');

    Route::get('departamento/{departamento}/migrar', 'Web\Tutoria\Departamento\TutoresController@migrar')->name('tutoria.departamento.tutores.migrar');
    Route::get('departamento/{departamento}/tutores/monitoreo', 'Web\Tutoria\Departamento\TutoresController@monitoreo')->name('tutoria.departamento.tutores.monitoreo');
    Route::get('departamento/{departamento}/tutores/monitoreo/{semestre}', 'Web\Tutoria\Departamento\TutoresController@monitoreoShow')->name('tutoria.departamento.tutores.monitoreo.show');
    Route::resource('departamento.tutores', 'Web\Tutoria\Departamento\TutoresController');
    Route::get('escuela/{escuela}/migrar', 'Web\Tutoria\Escuela\TutoradosController@migrar')->name('tutoria.escuela.tutorados.migrar');
    Route::resource('escuela.tutorados', 'Web\Tutoria\Escuela\TutoradosController');
    Route::resource('escuela.monitoreo', 'Web\Tutoria\Escuela\MonitoreoController');
    Route::resource('escuela.constancia', 'Web\Tutoria\Escuela\ConstanciaController');
    Route::resource('alumno.ficha', 'Web\Tutoria\Alumno\FichaController');
    Route::resource('tutorado.satisfaccion', 'Web\Tutoria\Tutorado\SatisfaccionController');
    Route::resource('trabajador.tutorados', 'Web\Tutoria\Trabajador\TutoradosController');
    Route::resource('tutorado.seguimientos', 'Web\Tutoria\Tutorado\SeguimientoController');
    Route::resource('tutorado.informes', 'Web\Tutoria\Tutorado\InformeController');
    Route::get('bienestar/derivaciones', 'Web\Tutoria\Bienestar\DerivacionesController@index')->name('tutoria.bienestar.derivaciones.index');

    /**
     * Dashboard
     */
    Route::get('/dashboard/administrador', 'Web\Tutoria\DashboardController@administrador')->name('tutoria.dashboard.administrador');
    Route::get('/dashboard/trabajador/{trabajador}', 'Web\Tutoria\DashboardController@docente')->name('tutoria.dashboard.administrador');
    /**
     * Reportes
     */
    Route::get('/escuela/reportes/consolidados', 'Web\Tutoria\Escuela\ReportesController@consolidados')->name('tutoria.escuela.reportes.consolidados');
    Route::get('/escuela/reportes/documentos', 'Web\Tutoria\Escuela\ReportesController@documentos')->name('tutoria.escuela.reportes.documentos');

});


/**
 * Planes de estudio
 */
Route::group(['prefix' => 'plan_estudios', 'middleware' => ['web', 'auth:admin,docente,alumno']], function () {
    
    Route::get('plan/emergencia', 'Web\PlanEstudios\PlanesController@emergencia')->name('plan_estudios.plan.emergencia');
    
    Route::resource('plan', 'Web\PlanEstudios\PlanesController');
    Route::get('plan/{plan}/edit2', 'Web\PlanEstudios\PlanesController@edit2');
    Route::get('plan/{plan}/test', 'Web\PlanEstudios\PlanesController@show_test');
    Route::get('plan/{plan}/reunion', 'Web\PlanEstudios\PlanesController@reunion')->name('plan_estudios.plan.reunion');
    Route::get('plan/{plan}/observaciones', 'Web\PlanEstudios\PlanesController@observaciones')->name('plan_estudios.plan.observaciones');
    /**Finales**/
    Route::get('plan/{plan}/datos_generales', 'Web\PlanEstudios\PlanesController@datosGenerales')->name('plan_estudios.plan.datos_generales');
    Route::get('plan/{plan}/descripcion_carrera', 'Web\PlanEstudios\PlanesController@descripcionCarrera')->name('plan_estudios.plan.descripcion_carrera');
    Route::get('plan/{plan}/estudio_demanda', 'Web\PlanEstudios\PlanesController@estudioDemanda')->name('plan_estudios.plan.estudio_demanda');
    Route::get('plan/{plan}/modelo_educativo', 'Web\PlanEstudios\PlanesController@modeloEducativo')->name('plan_estudios.plan.modelo_educativo');
    Route::get('plan/{plan}/perfil_egreso', 'Web\PlanEstudios\PlanesController@perfilEgreso')->name('plan_estudios.plan.perfil_egreso');
    Route::get('plan/{plan}/cursos', 'Web\PlanEstudios\PlanesController@cursos')->name('plan_estudios.plan.cursos');
    Route::get('plan/{plan}/equivalencias', 'Web\PlanEstudios\PlanesController@equivalencias')->name('plan_estudios.plan.equivalencias');
    Route::get('plan/{plan}/area_general', 'Web\PlanEstudios\PlanesController@areaGeneral')->name('plan_estudios.plan.area_general');
    Route::get('plan/{plan}/plan_estudios', 'Web\PlanEstudios\PlanesController@planEstudios')->name('plan_estudios.plan.plan_estudios');
    Route::get('plan/{plan}/perfil_docente', 'Web\PlanEstudios\PlanesController@perfilDocente')->name('plan_estudios.plan.perfil_docente');
    Route::get('plan/{plan}/implementacion_curriculo', 'Web\PlanEstudios\PlanesController@implementacionCurriculo')->name('plan_estudios.plan.implementacion_curriculo');
    Route::get('plan/{plan}/graduacion', 'Web\PlanEstudios\PlanesController@graduacion')->name('plan_estudios.plan.graduacion');
    Route::get('plan/{plan}/recursos', 'Web\PlanEstudios\PlanesController@recursos')->name('plan_estudios.plan.recursos');
    Route::get('plan/{plan}/coherencia', 'Web\PlanEstudios\PlanesController@coherencia')->name('plan_estudios.plan.coherencia');
    Route::get('plan/{plan}/valoracion', 'Web\PlanEstudios\PlanesController@valoracion')->name('plan_estudios.plan.valoracion');
    /** Departamentos */
    
    Route::resource('departamento.cursos', 'Web\PlanEstudios\Departamento\CursosController');
    Route::post('cursos/{curso}/observaciones_sumilla', 'Web\PlanEstudios\Departamento\CursosController@guardarObservaciones')->name('plan_estudios.cursos.observaciones_sumilla');
    Route::delete('observaciones_sumilla/{observacion}', 'Web\PlanEstudios\Departamento\CursosController@eliminarObservacion')->name('plan_estudios.observaciones_sumilla.delete');
    
    /**Temporales**/
    Route::get('plan/{plan}/diagnostico', 'Web\PlanEstudios\PlanesController@diagnostico')->name('plan_estudios.plan.diagnostico');
    Route::get('plan/{plan}/areas_formacion', 'Web\PlanEstudios\PlanesController@areasFormacion')->name('plan_estudios.plan.areas_formacion');
    Route::get('plan/{plan}/organizacion', 'Web\PlanEstudios\PlanesController@organizacion')->name('plan_estudios.plan.organizacion');
    Route::get('plan/{plan}/sumillas', 'Web\PlanEstudios\PlanesController@sumillas')->name('plan_estudios.plan.sumillas');
    Route::get('plan/{plan}/perfil_docente', 'Web\PlanEstudios\PlanesController@perfilDocente')->name('plan_estudios.plan.perfil_docente');
    //Route::get('plan/{plan}/graduacion', 'Web\PlanEstudios\PlanesController@graduacion')->name('plan_estudios.plan.graduacion');
    //Route::get('plan/{plan}/recursos', 'Web\PlanEstudios\PlanesController@recursos')->name('plan_estudios.plan.recursos');
    
    
    
});
Route::group(['prefix' => 'pronabec', 'middleware' => ['web', 'auth:admin']], function () {
    Route::get('cursos_dictados', 'Web\Pronabec\CursosDictadosController@index')->name('pronabec.cursos_dictados.index');
    Route::get('cursos_dictados/reporte', 'Web\Pronabec\CursosDictadosController@show')->name('pronabec.cursos_dictados.show');
});

/**
 * Evaluacion del logro de competencias
 */
Route::group(['prefix' => 'evaluacion_competencias', 'middleware' => ['web', 'administrador']], function () {
    Route::get('/', 'Web\EvaluacionCompetencias\HomeController@home');
    Route::resource('trabajador.curso', 'Web\EvaluacionCompetencias\CursosController');
    Route::resource('trabajador.notas', 'Web\EvaluacionCompetencias\Cursos\NotasController');
    Route::resource('carga.indicadores', 'Web\EvaluacionCompetencias\IndicadoresController');
    Route::resource('carga.pesos', 'Web\EvaluacionCompetencias\PesosController');
    Route::resource('carga.notas', 'Web\EvaluacionCompetencias\NotasController');
    Route::resource('alumno.notas', 'Web\EvaluacionCompetencias\Alumno\NotasController');

    Route::get('trabajador/{trabajador}/reportes/notas', 'Web\EvaluacionCompetencias\Trabajador\ReportesController@notas')->name('evaluacion_competencias.reportes.notas.general');
    Route::get('trabajador/{trabajador}/reportes/notas/{carga}', 'Web\EvaluacionCompetencias\Trabajador\ReportesController@carga')->name('evaluacion_competencias.reportes.notas.detalle');
 });


/**
 * Biblioteca
 */
Route::group(['prefix' => 'biblioteca', 'middleware' => ['web', 'director_escuela']], function () {
    Route::get('departamento', 'Web\Biblioteca\DocentesController@escuela')->name('biblioteca.departamento');
    Route::get('departamento/todas', 'Web\Biblioteca\DocentesController@escuelaAll')->name('biblioteca.departamento.todos');
    Route::get('escuela', 'Web\Biblioteca\AlumnosController@escuela')->name('biblioteca.escuela');
    Route::get('escuela/todas', 'Web\Biblioteca\AlumnosController@escuelaAll')->name('biblioteca.escuela.todos');
    Route::get('libros', 'Web\Biblioteca\AlumnosController@libros')->name('biblioteca.libros');
    Route::get('libros/todos', 'Web\Biblioteca\AlumnosController@librosAll')->name('biblioteca.libros.todos');
});

Route::group(['prefix' => 'campus', 'middleware' => ['web']], function () {
    Route::get('escuela/{escuela}/seleccion', 'Web\Escuela\SvaController@seleccion')->name('escuela.sva.seleccion');
    Route::get('escuela/{escuela}/alumnos/{semestre}', 'Web\Escuela\SvaController@alumnos')->name('escuela.sva.alumnos');
    Route::get('escuela/{escuela}/docentes/{semestre}', 'Web\Escuela\SvaController@docentes')->name('escuela.sva.docentes');
});


/** TODO
 *
 * Modificar esto para que no esté en alumno
 *
 */
Route::get('constancias/verificar/{constancia}', 'AlumnoController@constanciaVerifica')->name('app.constancia.show');
Route::get('contancia_meritos/{orden}', 'AlumnoController@constanciaVerificaPronabecAntiguo');


/** OAuth */


Route::get('auth/login', 'Auth\AuthController@authLogin');
Route::get('auth/callback', 'Auth\AuthController@authCallback');


Route::get('auth/palestra/login', 'Auth\PalestraController@login');
//Route::post('auth/palestra/login', 'Auth\PalestraController@login');

/** END OAuth */
 /**
  * Route::group(['prefix' => 'calidad', 'middleware' => ['web', 'calidad']], function () {
  *  Route::resource('proceso', 'Web\Calidad\ProcesosController');
  *  Route::resource('proceso.indicador', 'Web\Calidad\Procesos\IndicadoresController');
  *  });
  */

  /**
 * Administradores
 */
Route::group(['middleware' => ['web', 'administrador']], function () {
    Route::get('/alumnos/encrypt', 'HomeController@alumnosCrypt');
    Route::get('/docentes/encrypt', 'HomeController@docentesCrypt');
    Route::get('/users/encrypt', 'HomeController@usuariosCrypt');
    Route::get('/cursos/update', 'HomeController@usuariosCrypt');
   });

