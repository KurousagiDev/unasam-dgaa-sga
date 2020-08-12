<?php

namespace App\Models\Evaluacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FichaDocente extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.fichas_docentes';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'departamento','provincia','distrito','nombre_familiar','titulo','telefono_familiar','estado_civil',
        'tiempo_servicio','sistema_previsional','clasificacion_socioeconomica','aspecto_salud','discapacidad','conadis',
        'pc', 'laptop', 'smartphone', 'internet',
        'usuario_id', 'usuario_type'
    ];

    protected $casts = [
        'pc' => 'boolean',
        'laptop' => 'boolean',
        'smartphone' => 'boolean',
        'internet' => 'boolean',
        'discapacidad' => 'boolean',
        'conadis' => 'boolean',
        'tiempo_servicio' => 'integer'
    ];
}
