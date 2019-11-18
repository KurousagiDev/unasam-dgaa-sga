<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class DiagnosticoCarrera extends Model
{
    protected $table = 'plan_curricular.diagnostico_carrera';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'titulo','fortalezas','debilidades','oportunidades','amenazas','tipo_foda','plan_estudios_id','info_complementaria'
    ];

    protected $casts = [
        'expandido' => 'boolean'
    ];
    protected $appends = [
        'expandido'
    ];

    public function getExpandidoAttribute()
    {
        return false;
    }
}
