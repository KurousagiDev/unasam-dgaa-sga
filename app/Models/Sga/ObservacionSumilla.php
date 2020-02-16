<?php

namespace App\Models\Sga;

use App\Curso;
use Illuminate\Database\Eloquent\Model;

class ObservacionSumilla extends Model
{
    protected $table = 'plan_curricular.observaciones_sumillas';
    protected $connection = 'sqlsrv';

    protected $hidden=[
        'created_at','updated_at'
    ];

    protected $fillable = [
        'observacion','observador_id','observador_type'
    ];

    public function curso(){
        return $this->hasMany(Curso::class,'unidad_competencia_id','id');
    }

    public function observador()
    {
        return $this->morphTo();
    }
}
