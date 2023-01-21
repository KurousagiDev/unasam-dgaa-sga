<?php
/**
 * Created by PhpStorm.
 * User: Jorge
 * Date: 18/09/2016
 * Time: 17:51
 */

Route::resource('lectura', 'LecturaController');


/**
 * Rutas accesibles exclusivamente para alumnos y administradores, 'encuesta'
 */
Route::group(['middleware' => ['web', 'auth:admin,alumno','encuesta','alumno_datos_actualizados']], function () {
    /**
     * Perfil alumno
     */
    Route::resource('alumno', 'AlumnoController');
    Route::resource('alumno.dni', 'Web\Alumno\DniController');
    Route::resource('alumno.foto', 'Web\Alumno\FotoController');
    Route::resource('alumno.estado', 'Web\Alumno\EstadoController');

    /*
     * TODO
     *
     * Separar a su propio controlador
     */
    Route::get('alumno/{alumno}/photo', 'AlumnoController@uploadPhoto')->name('alumno.photo');
    Route::post('alumno/{alumno}/photo', 'AlumnoController@savePhoto')->name('alumno.photo.store');
    /**
     * Reportes académicos
     */
    Route::get('alumno/{alumno}/rci2', 'AlumnoController@rci')->name('alumno.rci2.show');
    Route::get('alumno/{alumno}/rci', 'AlumnoController@rci2')->name('alumno.rci.show');
    Route::get('alumno/{alumno}/cursos_faltantes', 'AlumnoController@cursosFaltantes')->name('alumno.cursos_faltantes.show');
    Route::get('alumno/{alumno}/veces_llevadas', 'AlumnoController@vecesLlevadas')->name('alumno.veces_llevadas.show');
    Route::get('alumno/{alumno}/boleta_notas/{semestre}', 'ReporteAlumnoController@boletaNotas')->name('alumno.boleta_notas.show');
    Route::get('alumno/{alumno}/consolidado_notas/{semestre}', 'ReporteAlumnoController@consolidado_notas')->name('alumno.consolidado_notas.show');
    Route::resource('alumno.asistencias', 'Web\Alumno\AsistenciasController');

    Route::resource('alumno.nota', 'AlumnoNotaController');
    Route::resource('alumno.cuadro_meritos', 'Web\Alumno\CuadroMeritosController');


    /**
     * Documentos
     */

    Route::resource('alumno.silabo', 'AlumnoSilaboController');
    Route::resource('alumno.silabo_competencias', 'Web\Alumno\SilaboCompetenciasController');
    Route::resource('alumno.horario', 'AlumnoController');
    Route::get('alumno/{alumno}/reportes', 'AlumnoController@reportesIndex')->name('alumno.reportes');

    /**
     * Procesos académicos
     */

    Route::resource('alumno.encuesta', 'EncuestaController');
    Route::resource('alumno.horario', 'Alumno\HorarioController');

    Route::resource('alumno.password', 'Web\Alumno\CambioPasswordController');
    Route::resource('alumno.compromiso', 'Web\Alumno\CompromisoController');

    Route::resource('alumno.recibos', 'Web\Alumno\RecibosController');

    Route::get('alumno/{alumno}/vouchers', 'Web\Alumno\VoucherController@index');
    Route::get('alumno/{alumno}/voucher/{semestre}', 'Web\Alumno\VoucherController@create')->name('alumno.voucher.create');
    Route::post('alumno/{alumno}/voucher/{semestre}', 'Web\Alumno\VoucherController@store');
    Route::delete('vouchers/{voucher}', 'Web\Alumno\VoucherController@destroy');
    Route::patch('vouchers/{voucher}', 'Web\Alumno\VoucherController@update');
    /**
     * Matrícula y Prematrícula
     */
    Route::resource('alumno.matricula', 'Web\Alumno\MatriculaController');
    Route::resource('alumno.prematricula', 'Web\Alumno\PreMatriculaController');


    //Route::resource('sondeo', 'Web\Misc\SondeoController');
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
    Route::post('alumno/{alumno}/actualizar_datos', 'AlumnoController@guardarDatosActualizados')->name('alumno.actualizar_datos.store');;

});

Route::group(['prefix' => 'nivelacion', 'middleware' => ['web', 'auth:admin,alumno']], function () {
    Route::resource('alumno.matricula', 'Nivelacion\Alumnos\MatriculaController');
    Route::resource('alumno.disponibilidad', 'Nivelacion\Escuela\DisponibilidadMatriculaController');
});


/**
 * Certificados
 */

Route::group(['prefix' => 'certificaciones', 'middleware' => ['administrador']], function () {
    // Route::resource('solicitudes', 'Certificados\Admin\SolicitudController'); Route::resource('alumno.solicitudes', 'Certificados\Alumno\SolicitudController');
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
 * Por Eliminar
 */

Route::get('alumno/{alumno}/notas/{semestre}', 'ReporteAlumnoController@notas')->name('alumno.notas');
Route::get('alumno/{alumno}/notas2/{semestre}', 'ReporteAlumnoController@notas2')->name('alumno.notas2');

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
    Route::resource('alumno.sondeo', 'Web\Alumno\SondeoController');
    Route::resource('alumno.verificacion', 'Web\Alumno\VerificacionController');
 */