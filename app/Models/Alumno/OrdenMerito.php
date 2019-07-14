<?php

namespace App\Models\Alumno;

use App\Alumno;
use App\Escuela;
use Illuminate\Database\Eloquent\Model;

class OrdenMerito extends Model
{
    protected $table = 'sga.orden_merito';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'escuela_id','Escuela','Alumno','ponderado','CreditosA','CreditosO','ciclo_anterior','ciclo_actual','total_ciclos','orden_merito','puesto','sede','descrip_escuela'
    ];

    public function AlumnoD()
    {
        return $this->belongsTo(Alumno::class, 'Alumno','Alumno');
    }


}
