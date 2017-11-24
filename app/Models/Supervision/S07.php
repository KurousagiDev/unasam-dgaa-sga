<?php

namespace App\Models\Supervision;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class S07 extends Model
{
    use SoftDeletes;
    protected $table = 'supervisiones.s07s';
    protected $connection = 'sqlsrv';

    protected $dates = [
        'fecha_inicio', 'fecha_fin'
    ];
    protected $fillable = [
        'numero', 'semana_lectiva', 'semana_supervision', 'fecha_inicio', 'fecha_fin', 'semestre',
        'asignaturas_supervisadas', 'asignaturas_programadas', 'integrados', 'dirigidos', 'user_id', 'user_type'
    ];


    public function respuestas()
    {
        return $this->morphMany(Respuesta::class, 'formato');
    }
}
