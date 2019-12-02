<?php

namespace App\Models\Sga;

use App\Curso;
use Illuminate\Database\Eloquent\Model;

class UnidadCompetencia extends Model
{
    protected $table = 'plan_curricular.unidades_competencias';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'descripcion', 'competencia_id','competencia_type','codigo','escuela_id'
    ];

    protected $appends = [
        'eliminar', 'nuevo'
    ];

    public function getEliminarAttribute()
    {
        return false;
    }
    public function getNuevoAttribute()
    {
        return false;
    }

    public function curso(){
        return $this->hasMany(Curso::class,'unidad_competencia_id','id');
    }

    public function competencia()
    {
        return $this->morphTo();
    }
}
