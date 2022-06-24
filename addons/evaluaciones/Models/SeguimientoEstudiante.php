<?php

namespace Evaluacion\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SeguimientoEstudiante extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.seguimiento_estudiantes';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'encuestado_id', 'encuestado_type', 'descripcion_docentes', 'relacion_companieros',
        'futbol', 'voley', 'caminatas', 'deportes_extremos',
        'baile', 'gimnasio', 'ajedrez', 'actividad_recreativa',
        'horas_aprendizaje', 'carrera_ideal', 'financia_gastos', 'trabaja',
        'vive_solo', 'salud_emocional', 'dificultad_emocional', 'problemas_familiares', 'problemas_economicos', 'deficit_aprendizaje',
        'desempenio_docente', 'falta_vocacion',
        'tiene_estres'
    ];
    protected $casts = [];
}
