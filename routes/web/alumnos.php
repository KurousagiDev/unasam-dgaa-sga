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
    Route::get('alumno/{alumno}/boleta_notas/{semestre}', 'Web\Alumno\ReportesController@boleta_notas')->name('alumno.boleta_notas.show');
    Route::get('alumno/{alumno}/consolidado_notas/{semestre}', 'Web\Alumno\ReportesController@consolidado_notas')->name('alumno.consolidado_notas.show');
    Route::get('alumno/{alumno}/analisis_academico/{semestre}', 'Web\Alumno\ReportesController@analisisAcademico')->name('alumno.analisis_academico.show');
    Route::get('alumno/{alumno}/plan_curricular', 'Web\Alumno\ReportesController@plan_curricular')->name('alumno.plan_curricular.index');
    Route::resource('alumno.silabo', 'Web\Alumno\SilabosController');
    Route::resource('alumno.horario', 'Alumno\HorarioController');

    /** Procesos */

    Route::post('alumno/{alumno}/password', 'AlumnoController@updatePassword')->name('alumno.password.store');

    Route::resource('alumno.recibos', 'Web\Alumno\RecibosController');
    Route::get('alumno/{alumno}/vouchers', 'Web\Alumno\VoucherController@index');
    Route::get('alumno/{alumno}/voucher/{semestre}', 'Web\Alumno\VoucherController@create')->name('alumno.voucher.create');
    Route::post('alumno/{alumno}/voucher/{semestre}', 'Web\Alumno\VoucherController@store');
    Route::delete('vouchers/{voucher}', 'Web\Alumno\VoucherController@destroy');
    Route::patch('vouchers/{voucher}', 'Web\Alumno\VoucherController@update');


    Route::resource('alumno.asistencias', 'Web\Alumno\AsistenciasController');

    Route::resource('alumno.cuadro_meritos', 'Web\Alumno\CuadroMeritosController');

    /**
     * Procesos académicos
     */

    /**  Matrícula y Prematrícula */
    Route::get('alumno/{alumno}/matricula/eliminadas', 'Web\Alumno\MatriculaController@verEliminadas')->name('alumno.matricula.eliminadas');
    Route::get('alumno/{alumno}/matricula/crear', 'Web\Alumno\MatriculaController@create2');
    Route::resource('alumno.matricula', 'Web\Alumno\MatriculaController');

    Route::get('alumno/{alumno}/prematricula/crear', 'Web\Alumno\PreMatriculaController@create2');
    Route::resource('alumno.prematricula', 'Web\Alumno\PreMatriculaController')/*->only(['create', 'store'])*/ ;
    Route::resource('alumno.compromiso', 'Web\Alumno\CompromisoController');





    Route::resource('pregunta', 'Web\Misc\PreguntaController');
    Route::resource('respuesta', 'Web\Alumno\RespuestaController');
    /**
     * TODO
     * Refactor
     */
    Route::get('notificacion/{noti}', 'AlumnoController@showNoti')->name('notificacion.show');


    /**
     * Encuestas Tesis Christian
     */

    Route::resource('alumno.mostrarencuesta', 'EncuestaObjeController');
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
 * Certificados
 */

Route::group(['prefix' => 'certificaciones', 'middleware' => ['administrador']], function () {
    // Route::resource('solicitudes', 'Certificados\Admin\SolicitudController');
    Route::resource('alumno.solicitudes', 'Certificados\Alumno\SolicitudController');
    Route::resource('solicitud.boletas', 'Certificados\Solicitud\BoletaController');
});


Route::group(['prefix' => 'certificaciones', 'middleware' => ['auth:admin']], function () {
    //s Route::resource('solicitudes', 'Certificados\Admin\SolicitudController'); Route::resource('alumno.solicitudes', 'Certificados\Alumno\SolicitudController');
    Route::get('alumnos', 'Web\Certificados\CertificadosController@index');
    Route::get('/', 'Web\Certificados\CertificadosController@getAll');

    Route::get('pregrado/anios', 'Web\Certificados\CertificadosController@getAnios');
    Route::get('pregrado/certificados', 'Web\Certificados\CertificadosController@getCertificados');

    Route::get('alumnos/{alumno}/certificado/imprimir', 'Web\Certificados\CertificadosController@imprimir');
    Route::get('alumnos/{alumno}/certificado', 'Web\Certificados\CertificadosController@show');
    Route::get('alumnos/{alumno}/posgrado/imprimir', 'Web\Certificados\PosgradoController@imprimir');
    Route::get('alumnos/{alumno}/posgrado', 'Web\Certificados\PosgradoController@show');

    Route::get('posgrado/buscar', 'Web\Certificados\PosgradoController@index');
    Route::get('posgrado', 'Web\Certificados\PosgradoController@getAll');
    Route::get('posgrado/anios', 'Web\Certificados\PosgradoController@getAnios');
    Route::get('posgrado/certificados', 'Web\Certificados\PosgradoController@getCertificados');

    Route::delete('/certificados/{certificado}', 'Web\Certificados\CertificadosController@destroy');
    Route::get('/certificados/{certificado}', 'Web\Certificados\CertificadosController@view');
    Route::get('/verificar/{uuid}', 'Web\Certificados\CertificadosController@verificar');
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

/**
 * 
 * 
    Route::resource('alumno.verificacion', 'Web\Alumno\VerificacionController');
 */
