<?php

namespace App\Models\Supervision;

use Illuminate\Database\Eloquent\Model;

class S07 extends Model
{
    protected $table = 'supervisiones.s07s';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'numero', 'semana_lectiva', 'semana_supervision', 'fecha_inicio', 'fecha_fin', 'semestre',
        'asignaturas_supervisadas','asignaturas_programadas', 'integrados', 'dirigidos', 'user_id', 'user_type'
    ];

    public function respuestas()
    {
        return $this->hasMany(Respuesta::class);
    }
}
