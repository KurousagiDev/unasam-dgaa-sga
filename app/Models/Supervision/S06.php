<?php

namespace App\Models\Supervision;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class S06 extends Model
{
    use SoftDeletes;
    protected $table = 'supervisiones.s06s';
    protected $connection = 'sqlsrv';

    protected $dates = [
        'fecha_inicio', 'fecha_fin'
    ];
    protected $fillable = [
        'numero', 'semana_supervision', 'fecha_inicio', 'fecha_fin', 'semestre',
        'asignaturas_programadas', 'user_id', 'user_type', 'semana_lectiva'
    ];


    public function respuestas()
    {
        return $this->morphMany(Respuesta::class, 'formato');
    }
}
