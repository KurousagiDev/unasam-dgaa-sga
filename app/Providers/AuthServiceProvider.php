<?php

namespace App\Providers;

use Illuminate\Contracts\Auth\Access\Gate as GateContract;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Model' => 'App\Policies\ModelPolicy',
        'App\Alumno' => 'App\Policies\AlumnoPolicy',
        'App\Curso' => 'App\Policies\CursoPolicy',
        'App\Escuela' => 'App\Policies\EscuelaPolicy',
        'App\DepartamentoAcademico' => 'App\Policies\DepartamentoAcademicoPolicy',
        'App\Silabo' => 'App\Policies\SilaboPolicy',
        'App\Docente' => 'App\Policies\DocentePolicy',
        'App\Models\Sga\FichaSalud' => 'App\Policies\FichaSaludPolicy',
        'App\Models\Sga\Voucher' => 'App\Policies\VoucherPolicy',
        'App\Rendimiento' => 'App\Policies\RendimientoPolicy',
        /* Plan estudios */
        'App\Models\Sga\PlanEstudio' => 'App\Policies\PlanEstudios\PlanPolicy',
        /* Indicadores calidad */
        'App\Models\Calidad\Proceso' => 'App\Policies\Calidad\ProcesoPolicy',
        'App\Models\Calidad\Indicador' => 'App\Policies\Calidad\IndicadorPolicy',
       // \App\Models\Sga\Voucher::class => \App\Policies\VoucherPolicy::class
    ];

    /**
     * Register any application authentication / authorization services.
     *
     * @param  \Illuminate\Contracts\Auth\Access\Gate $gate
     * @return void
     */
    public function boot(GateContract $gate)
    {
        $this->registerPolicies($gate);
    }
}
