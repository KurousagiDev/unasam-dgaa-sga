<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class PersonalDirectivo extends Model
{
    protected $table = 'plan_curricular.personal_directivo';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'cargo','nombre_completo','ultimo_grado','condicion_cargo','fecha_inicio','fecha_termino', 'plan_estudios_id'
    ];
}
