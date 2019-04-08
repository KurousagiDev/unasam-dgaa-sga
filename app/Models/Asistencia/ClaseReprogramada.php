<?php

namespace App\Models\Asistencia;

use App\Escuela;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClaseReprogramada extends Model
{
    use SoftDeletes;
    protected $table = 'asistencia.clases_reprogramadas';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'clase_id','fecha_inicio_original', 'fecha_fin_original', 'reprogramador_id','aprobador_id','ambiente_original',
        'aprobador_type','estado','fecha_inicio','fecha_fin','reprogramador_type','ambiente','escuela_id'
    ];

    public function escuela(){
        return $this->belongsTo(Escuela::class);
    }

    public function clase(){
        return $this->belongsTo(Clases::class);
    }
}
