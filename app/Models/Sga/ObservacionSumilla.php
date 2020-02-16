<?php

namespace App\Models\Sga;

use App\Curso;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ObservacionSumilla extends Model
{
    use SoftDeletes;
    protected $table = 'plan_curricular.observaciones_sumillas';
    protected $connection = 'sqlsrv';

    protected $hidden=[
        'created_at','updated_at'
    ];

    protected $fillable = [
        'observacion','observador_id','observador_type'
    ];

    protected $casts = [
        'observacion' => 'text'
    ];

    public function curso(){
        return $this->hasMany(Curso::class,'unidad_competencia_id','id');
    }

    public function observador()
    {
        return $this->morphTo();
    }
}
