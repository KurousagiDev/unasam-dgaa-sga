<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class AreaDesempenio extends Model
{
    protected $table = 'plan_curricular.area_desempenios';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at','updated_at'
    ];

    protected $fillable = [
        'descripcion','plan_estudios_id'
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

    public function competenciasespecificas(){
        return $this->hasMany(CompetenciaEspecifica::class,'area_desempenio_id','id');
    }
}
