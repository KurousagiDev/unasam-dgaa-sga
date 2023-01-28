<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $table = 'plan_curricular.vinculacion_proyectos';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'nombre'
    ];

    public function actividades_rsu()
    {
        return $this->hasMany(ActividadRSU::class);
    }

    public function actividades_investigacion()
    {
        return $this->hasMany(ActividadInvestigacion::class);
    }

    public function asignaturas_integradas()
    {
        return $this->hasMany(AsignaturaIntegrada::class);
    }
}
