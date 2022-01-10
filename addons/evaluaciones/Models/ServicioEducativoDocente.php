<?php

namespace Evaluacion\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServicioEducativoDocente extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.apreciacion_servicio_educativo_docentes';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'trabajador_id', 'tiene_enfermedad', 'evaluacion_respuesta_estudiantes','acceso_internet','conectividad','retroalimentacion',
        'relaciones_interpersonales','ansiedad_otros','computadora_otros','comunicacion','concentracion','logro_capacidades',
        'proceso_evaluacion','satisfaccion_modalidad_no_presencial','mejor_momento_retomar_clases','principales_preocupaciones',
        'medidas_retorno','nivel_cumplimiento_protocolos','comentarios'
    ];

    protected $casts = [
    ];
}
