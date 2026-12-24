<?php

/**
 * Created by PhpStorm.
 * User: Jorge
 * Date: 18/09/2016
 * Time: 17:51
 */

use Illuminate\Support\Facades\Route;

Route::resource('lectura', 'LecturaController');


/**
 * Rutas accesibles exclusivamente para alumnos y administradores, 'encuesta'
 */
Route::group(['middleware' => ['web', 'auth:admin,alumno']], function () {
    Route::resource('alumno.encuesta', 'EncuestaController');
});
Route::group(['middleware' => ['web', 'auth:admin,alumno', 'encuesta', 'alumno_datos_actualizados']], function () {
    /**
     * Perfil alumno
     */
    Route::resource('alumno', 'AlumnoController');
    Route::patch('alumno/{alumno}/activar', 'AlumnoController@activar');
    Route::get('alumno/{alumno}/resumen_academico', 'AlumnoController@resumenAcademico')->name('alumno.resumen_academico');
    Route::get('alumno/{alumno}/recomendacion_cursos', 'AlumnoController@recomendacionCursos')->name('alumno.recomendacion_cursos');
    Route::get('alumno/{alumno}/ficha/crear', 'FichaAlumnoController@create2')->name('alumno.ficha_socioeconomica.create');
    Route::resource('alumno.dni', 'Web\Alumno\DniController');
    Route::resource('alumno.foto', 'Web\Alumno\FotoController');
    Route::resource('alumno.estado', 'Web\Alumno\EstadoController');

    /**
     * Reportes académicos
     */
    Route::get('alumno/{alumno}/reportes', 'Web\Alumno\ReportesController@index')->name('alumno.reportes');

    Route::get('alumno/{alumno}/rci2', 'Web\Alumno\ReportesController@rci_antiguo')->name('alumno.rci2.show');
    Route::get('alumno/{alumno}/rci', 'Web\Alumno\ReportesController@rci')->name('alumno.rci.show');
    Route::get('alumno/{alumno}/cursos_faltantes', 'Web\Alumno\ReportesController@cursosFaltantes')->name('alumno.cursos_faltantes.show');
    Route::get('alumno/{alumno}/veces_llevadas', 'Web\Alumno\ReportesController@vecesLlevadas')->name('alumno.veces_llevadas.show');
    Route::get('alumno/{alumno}/resumen_pronabec', 'Web\Alumno\ReportesController@resumenPronabec')->name('alumno.resumen_pronabec.show');
    Route::get('alumno/{alumno}/avance_notas/{semestre}', 'Web\Alumno\ReportesController@avance_notas')->name('alumno.avance_notas.show');
    Route::get('alumno/{alumno}/avance_notas/{semestre}/pdf', 'Web\Alumno\ReportesController@avance_notas_pdf')->name('alumno.avance_notas.pdf');
    Route::get('alumno/{alumno}/boleta_notas/{semestre}', 'Web\Alumno\ReportesController@boleta_notas')->name('alumno.boleta_notas.show');
    Route::get('alumno/{alumno}/consolidado_notas/{semestre}', 'Web\Alumno\ReportesController@consolidado_notas')->name('alumno.consolidado_notas.show');
    Route::get('alumno/{alumno}/analisis_academico/{semestre}', 'Web\Alumno\ReportesController@analisisAcademico')->name('alumno.analisis_academico.show');
    Route::get('alumno/{alumno}/catedra_compartida', 'Web\Alumno\ReportesController@catedraCompartida')->name('alumno.catedra_compartida.show');
    Route::get('alumno/{alumno}/catedra_compartida/pdf', 'Web\Alumno\ReportesController@catedraCompartidaPdf')->name('alumno.catedra_compartida.pdf');
    Route::get('alumno/{alumno}/plan_curricular', 'Web\Alumno\ReportesController@plan_curricular')->name('alumno.plan_curricular.index');
    Route::resource('alumno.silabo', 'Web\Alumno\SilabosController');
    Route::resource('alumno.horario', 'Alumno\HorarioController');

    /** Procesos */

    Route::post('alumno/{alumno}/password', 'AlumnoController@updatePassword')->name('alumno.password.store');

    Route::get('alumno/{alumno}/recibos/pagalo/{pagalo}/mock', 'Web\Alumno\RecibosController@pagaloMock')->name('alumno.recibos.pagalo.mock');
    Route::get('alumno/{alumno}/recibos/pagalo/mock/{codigo}', 'Web\Alumno\RecibosController@pagaloMockByCodigo')->name('alumno.recibos.pagalo.mock.codigo');
    Route::resource('alumno.recibos', 'Web\Alumno\RecibosController');
    Route::get('alumno/{alumno}/vouchers', 'Web\Alumno\VoucherController@index');
    Route::get('alumno/{alumno}/voucher/{semestre}', 'Web\Alumno\VoucherController@create')->name('alumno.voucher.create');
    Route::post('alumno/{alumno}/voucher/{semestre}', 'Web\Alumno\VoucherController@store');
    Route::delete('vouchers/{voucher}', 'Web\Alumno\VoucherController@destroy');
    Route::patch('vouchers/{voucher}', 'Web\Alumno\VoucherController@update');


    /** Convalidación */
    Route::get('alumno/{alumno}/convalidar', 'Web\Alumno\ConvalidacionController@create')->name('alumno.convalidar.create');   
    Route::get('alumno/{alumno}/convalidar/prevision', 'Web\Alumno\ConvalidacionController@prevision')->name('alumno.convalidar.prevision');
    Route::post('alumno/{alumno}/convalidar/cambiar-curricula', 'Web\Alumno\ConvalidacionController@cambiarCurricula')->name('alumno.convalidar.cambiar_curricula');
    Route::post('alumno/{alumno}/convalidar/ejecutar', 'Web\Alumno\ConvalidacionController@ejecutar')->name('alumno.convalidar.ejecutar');

    /** Transferencia Barranca */
    Route::get('alumno/transferencia-barranca/buscar', 'Web\Alumno\TransferenciaBarrancaController@buscar')->name('alumno.transferencia_barranca.buscar');
    Route::get('alumno/transferencia-barranca/buscar/prevision', 'Web\Alumno\TransferenciaBarrancaController@previsionBusqueda')->name('alumno.transferencia_barranca.buscar.prevision');
    Route::post('alumno/transferencia-barranca/buscar/ejecutar', 'Web\Alumno\TransferenciaBarrancaController@ejecutarBusqueda')->name('alumno.transferencia_barranca.buscar.ejecutar');
    Route::get('alumno/{alumno}/transferencia-barranca', 'Web\Alumno\TransferenciaBarrancaController@create')->name('alumno.transferencia_barranca.create');
    Route::get('alumno/{alumno}/transferencia-barranca/prevision', 'Web\Alumno\TransferenciaBarrancaController@prevision')->name('alumno.transferencia_barranca.prevision');
    Route::post('alumno/{alumno}/transferencia-barranca/ejecutar', 'Web\Alumno\TransferenciaBarrancaController@ejecutar')->name('alumno.transferencia_barranca.ejecutar');
  

    Route::resource('alumno.asistencias', 'Web\Alumno\AsistenciasController');

    Route::resource('alumno.cuadro_meritos', 'Web\Alumno\CuadroMeritosController');


    Route::resource('alumno.compromiso', 'Web\Alumno\CompromisoController');





   // Route::resource('pregunta', 'Web\Misc\PreguntaController');
    //Route::resource('respuesta', 'Web\Alumno\RespuestaController');
    /**
     * TODO
     * Refactor
     */
    Route::get('notificacion/{noti}', 'AlumnoController@showNoti')->name('notificacion.show');


    /**
     * Encuestas Tesis Christian
     */

    Route::resource('alumno.mostrarencuesta', 'EncuestaObjeController');

    Route::get('alumnos/{alumno}/convalidacion/obligatoria', 'Web\Alumno\CambioCurriculaController@convalidacionObligatoria')->name('alumno.convalidacion.obligatoria');
    Route::post('alumnos/{alumno}/convalidacion/obligatoria', 'Web\Alumno\CambioCurriculaController@convalidacionObligatoriaStore')->name('alumno.convalidacion.obligatoria.store');
});
/**
 * Procesos académicos
 */

Route::group(['middleware' => ['web', 'auth:admin,alumno', 'encuesta', 'alumno_datos_actualizados', 'cambio_curricula']], function () {

  /**  Matrícula y Prematrícula */
    Route::get('alumno/{alumno}/matricula/eliminadas', 'Web\Alumno\MatriculaController@verEliminadas')->name('alumno.matricula.eliminadas');
    Route::post('alumno/{alumno}/matricula/{semestre}/revalidar', 'Web\Alumno\MatriculaController@revalidar')->name('alumno.matricula.revalidar');
    Route::get('alumno/{alumno}/matricula/crear', 'Web\Alumno\MatriculaController@create2');
    // TEMPORAL_MATRICULA_ESPECIAL
    Route::get('alumno/{alumno}/matricula_especial', 'Web\Alumno\MatriculaController@createEspecial')->name('alumno.matricula_especial.create');
    Route::resource('alumno.matricula', 'Web\Alumno\MatriculaController');

    Route::get('alumno/{alumno}/prematricula/crear', 'Web\Alumno\PreMatriculaController@create2');
    Route::resource('alumno.prematricula', 'Web\Alumno\PreMatriculaController')/*->only(['create', 'store'])*/;
});

/**
 * Nivelación , 'prefix' => '   nivelacion'
 */

Route::group(['middleware' => ['web', 'auth:admin,alumno']], function () {
    Route::get('alumno/{alumno}/actualizar_datos', 'AlumnoController@actualizarDatos')->name('alumno.actualizar_datos.create');
    Route::post('alumno/{alumno}/actualizar_datos', 'AlumnoController@guardarDatosActualizados')->name('alumno.actualizar_datos.store');


    Route::get('alumno/{alumno}/actualizar_datos', 'AlumnoController@actualizarDatos')->name('alumno.actualizar_datos.create');
});

Route::group(['prefix' => 'nivelacion', 'middleware' => ['web', 'auth:admin,alumno']], function () {
    Route::resource('alumno.matricula', 'Nivelacion\Alumnos\MatriculaController');
    Route::resource('alumno.disponibilidad', 'Nivelacion\Escuela\DisponibilidadMatriculaController');
});


/**
 * Tutoria
 */

/**
 * Reporte Inasistencias
 */
Route::get('alumno/{alumno}/inasistencias', 'AlumnoController@reporteInasistencias')->name('alumno.reporteInasistencias');


/**
 * Constancia Pronabec
 *
 */
Route::get('alumno/{alumno}/constancia', 'AlumnoController@constancia')->name('pages.alumno.constancia');
Route::get('alumno/{alumno}/constancia_especial', 'AlumnoController@constanciaEspecial')->name('pages.alumno.constancia_especial');
Route::get('alumno/{alumno}/constancia_pronabec_20252', 'Web\Pronabec\ConstanciaController@constanciaPronabec20252')->name('pages.alumno.constancia_pronabec_20252');

/**
 * 
 * 
    Route::resource('alumno.verificacion', 'Web\Alumno\VerificacionController');
 */
