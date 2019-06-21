<?php

namespace App\Models\Sga;

use App\Trabajador;
use Illuminate\Database\Eloquent\Model;

class PlanDocentes extends Model
{
    protected $table = 'plan_curricular.plan_docentes';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'Trabajador', 'plan_estudios_id','titulo','especialidad'
    ];
    public function trabajadores(){
        return $this->hasMany(Trabajador::class,'Trabajador');
    }
}
