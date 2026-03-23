<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        \Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode::class,
        \App\Http\Middleware\TrustProxies::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,

       // \App\Http\Middleware\AddAuditCookie::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \App\Http\Middleware\AttachAuthToSession::class,
        ],
        'fichadocente' => [
            \App\Http\Middleware\CheckIfFichaDocenteExists::class
        ],
        'encuesta' => [
            \App\Http\Middleware\CheckIfEncuestaLlena::class
        ],
        'cambio_curricula' => [
            \App\Http\Middleware\RevisaSiDebeCambiarDeCurricula::class
        ],
        /*
                'api' => [
                    'throttle:60,1',
                ],
        */
        'api' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
          //  \App\Http\Middleware\VerifyCsrfToken::class,
        ],
        'api_all' => [
            \App\Http\Middleware\Cors::class,
          //  \App\Http\Middleware\VerifyCsrfToken::class,
        ],

    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'bienestar' => \App\Http\Middleware\EsPersonalBienestar::class,
        'administrador' => \App\Http\Middleware\EsAdministradorSistema::class,
        'director_escuela' => \App\Http\Middleware\CheckIfDirectorEscuela::class,
        'jefe_laboratorio' => \App\Http\Middleware\RevisaSiUsuarioJefeLaboratorio::class,
        'personal_oge' => Middleware\CheckIfPersonalOge::class,
        'permisos' => Middleware\CheckPermissions::class,
        'subir_dni' => Middleware\CheckIfDniSubido::class,
        'prematricula' => Middleware\RevisaPreMatriculaHabilitada::class,
        'carga_habilitada' => Middleware\Departamento\RevisaCargaHabilitada::class,
        'horario_habilitado' => Middleware\Escuela\RevisaHorarioHabilitado::class,
        'matricula_habilitada' => Middleware\Escuela\RevisaMatriculaHabilitada::class,
        'password_cambiado' => Middleware\RevisaPasswordCambiado::class,
        '2fa' => Middleware\RequiresTwoFactor::class,
        /** Controles generales */
        'alumno_datos_actualizados' => Middleware\PideActualizarDatosAlumno::class,
        /*
         * Sistema de procesos de calidad. FCM
         */
        'calidad' => Middleware\Calidad\EsSistemaCalidad::class
    ];
}
