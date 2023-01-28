<?php

namespace App\Models\Alumno;

use App\Alumno;
use App\Escuela;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrdenMerito extends Model
{
    use SoftDeletes;
    protected $table = 'sga.orden_merito';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'escuela_id','escuela','alumno_id','ponderado','creditos_aprobados','creditos_obligatorios','ciclo_anterior','ciclo_actual','total_ciclos','orden_merito','puesto','sede','descrip_escuela','observacion','semestre'
    ];

    public function AlumnoD()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id','Alumno');
    }


}
