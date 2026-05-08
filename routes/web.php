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

use App\Trabajador;
use App\CursoProgramado;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;



/** PENDIENTES DE CLASIFICACION */
Route::group(['middleware' => ['web', 'administrador']], function () {
    Route::get('/trabajador/actualizacion-datos-laborales', 'Web\Trabajador\ActualizacionDatosLaboralesController@index')
        ->name('trabajador.actualizacion-datos-laborales.index');
    Route::patch('/trabajador/actualizacion-datos-laborales/{trabajador}', 'Web\Trabajador\ActualizacionDatosLaboralesController@update')
        ->name('trabajador.actualizacion-datos-laborales.update');
    Route::get('/alumno/convalidaciones', 'Web\AlumnoConvalidacionesController@index')
        ->name('alumno.convalidaciones.index');
});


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

Route::group(['middleware' => ['web', 'auth:admin,docente', 'password_cambiado', '2fa']], function () {
    Route::resource('trabajador', 'TrabajadorController');
});
Route::group(['middleware' => ['web', 'auth:admin,docente']], function () {
 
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
    Route::get('test403', function () {
        abort(401, 'Se están realizando tareas de mantenimiento. Por favor, intente nuevamente en unos minutos.');
    });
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
Route::get('constancias/verificar/{constancia}', 'Web\Pronabec\ConstanciaController@verificar')->name('app.constancia.show');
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
    Route::get('/info', 'HomeController@phpInfo');

    Route::get('/test/procesaCSV', 'HomeController@procesaCSV')->name('test.procesaCSV');
    Route::post('/test/procesaCSV', 'HomeController@procesaCSV');


    Route::get('/alumnos/encrypt', 'HomeController@alumnosCrypt');
    Route::get('/docentes/encrypt', 'HomeController@docentesCrypt');
    Route::get('/users/encrypt', 'HomeController@usuariosCrypt');
    Route::get('/cursos/update', 'HomeController@usuariosCrypt');
    
    // Rutas para gestión de créditos por escuela-ciclo
    Route::get('escuela-ciclo-creditos/curriculas', 'EscuelaCicloCreditoController@getCurriculas');
    Route::get('escuela-ciclo-creditos/data', 'EscuelaCicloCreditoController@getCreditos');
    Route::post('escuela-ciclo-creditos/save', 'EscuelaCicloCreditoController@saveCredito');
    Route::delete('escuela-ciclo-creditos/delete', 'EscuelaCicloCreditoController@deleteCredito');
    Route::resource('escuela-ciclo-creditos', 'EscuelaCicloCreditoController');
    
    // Rutas para gestión de Semestre 2025-2
    Route::get('pronabec/semestre20252/data', 'Pronabec\Semestre20252Controller@getData');
    Route::post('pronabec/semestre20252/save', 'Pronabec\Semestre20252Controller@saveRegistro');
    Route::post('pronabec/semestre20252/actualizar-pronabec-masivo', 'Pronabec\Semestre20252Controller@actualizarPronabecMasivo')->name('pronabec.semestre20252.actualizar-pronabec-masivo');
    Route::resource('pronabec/semestre20252', 'Pronabec\Semestre20252Controller');
   });

/*
Route::get('test/ips', function () {
    dd(request()->ip());
    dd(json_encode(request()->headers->all()));
});
Route::get('test/passwords', function () {
    $trabajadores_con_carga = CursoProgramado::where('Semestre', '2025-2')->distinct()->pluck('TrabajadorTeoria')->toArray();
    $usuarios = Trabajador::whereIn('Trabajador', $trabajadores_con_carga)->get();

    if (request()->get('primeros')) {
        $usuarios = $usuarios->slice(0, count($usuarios) / 2);
    } else {
        $usuarios = $usuarios->slice(count($usuarios) / 2);
    }
    $resultados = [];
    foreach ($usuarios as $usuario) {
        $password_es_dni = Hash::check($usuario->Dni, $usuario->password);
        $resultados[] = [
            'Trabajador' => $usuario->Trabajador,
            'NombreCompleto' => $usuario->NombreCompleto,
            'Dni' => $usuario->Dni,
            'password_es_dni' => $password_es_dni
        ];
    }
    return collect($resultados)->where('password_es_dni', true)->pluck('Trabajador')->implode("','");
});*/


Route::group(['middleware' => ['web', 'auth:admin']], function () {
    Route::get('medicina/marcar-cursos', 'Web\Medicina\MarcarCursosController@index');
    Route::post('medicina/marcar-cursos/toggle', 'Web\Medicina\MarcarCursosController@toggle')->name('medicina.cursos.toggle');

    Route::get('medicina/carga', 'Web\Medicina\CargaController@index')->name('medicina.carga.index');
    Route::get('medicina/carga/resumen-pdf', 'Web\Medicina\CargaController@resumenPdf')->name('medicina.carga.resumen.pdf');
    Route::post('medicina/carga/secciones', 'Web\Medicina\CargaController@storeSeccion')->name('medicina.carga.secciones.store');
    Route::post('medicina/carga/secciones/docentes', 'Web\Medicina\CargaController@storeSeccionDocente')->name('medicina.carga.secciones.docentes.store');
    Route::patch('medicina/carga/secciones/docentes/{id}/principal', 'Web\Medicina\CargaController@updateSeccionDocentePrincipal')->name('medicina.carga.secciones.docentes.principal');
    Route::patch('medicina/carga/secciones/docentes/{id}', 'Web\Medicina\CargaController@updateSeccionDocente')->name('medicina.carga.secciones.docentes.update');
    Route::delete('medicina/carga/secciones/docentes/{id}', 'Web\Medicina\CargaController@destroySeccionDocente')->name('medicina.carga.secciones.docentes.destroy');

    Route::post('medicina/carga/grupos', 'Web\Medicina\CargaController@storeGrupo')->name('medicina.carga.grupos.store');
    Route::post('medicina/carga/grupos/docentes', 'Web\Medicina\CargaController@storeGrupoDocente')->name('medicina.carga.grupos.docentes.store');
    Route::patch('medicina/carga/grupos/docentes/{id}', 'Web\Medicina\CargaController@updateGrupoDocente')->name('medicina.carga.grupos.docentes.update');
    Route::delete('medicina/carga/grupos/docentes/{id}', 'Web\Medicina\CargaController@destroyGrupoDocente')->name('medicina.carga.grupos.docentes.destroy');
    Route::delete('medicina/carga/grupos/{id}', 'Web\Medicina\CargaController@destroyGrupo')->name('medicina.carga.grupos.destroy');


    Route::get('medicina/horario', 'Web\Medicina\HorarioController@index')->name('medicina.horario.index');
    Route::post('medicina/horario/store', 'Web\Medicina\HorarioController@store')->name('medicina.horario.store');
    Route::delete('medicina/horario/destroy', 'Web\Medicina\HorarioController@destroy')->name('medicina.horario.destroy');

    Route::get('medicina/horario-calendario', 'Web\Medicina\HorarioCalendarioController@index')->name('medicina.horario.calendario.index');
    Route::post('medicina/horario-calendario/store', 'Web\Medicina\HorarioCalendarioController@store')->name('medicina.horario.calendario.store');
    Route::post('medicina/horario-calendario/copy-week', 'Web\Medicina\HorarioCalendarioController@copyWeek')->name('medicina.horario.calendario.copy-week');
    Route::delete('medicina/horario-calendario/destroy', 'Web\Medicina\HorarioCalendarioController@destroy')->name('medicina.horario.calendario.destroy');

    Route::get('medicina/formulas', 'Web\Medicina\FormulasController@index')->name('medicina.formulas.index');
    Route::get('medicina/resumen', 'Web\Medicina\ResumenController@index')->name('medicina.resumen.index');
    Route::get('medicina/resumen-escuela', 'Web\Medicina\ResumenController@indexEscuela')->name('medicina.resumen.escuela.index');
    Route::get('medicina/resumen/docente/{trabajador}', 'Web\Medicina\ResumenController@reporte')->name('medicina.resumen.reporte');
    Route::get('medicina/resumen/docente/{trabajador}/pdf', 'Web\Medicina\ResumenController@reportePdf')->name('medicina.resumen.reporte.pdf');
});