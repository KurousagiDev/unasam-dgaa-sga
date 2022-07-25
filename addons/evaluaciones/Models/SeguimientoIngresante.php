<?php

namespace Evaluacion\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SeguimientoIngresante extends Model
{
    use SoftDeletes;
    protected $table = 'evaluaciones.seguimiento_ingresantes';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'encuestado_id', 'encuestado_type', 
        'trabaja', 'recibe_pago', 'empleo_formal', 'horas_trabajo_semana', 'tiene_personas_cargo', 'hijos', 'padres', 'abuelos', 'hermanos',
        'otros', 'carrera_ideal', 'motivos_carrera', 'motivos_universidad', 'aspectos_apoyo', 'responsable', 'emprendedor',
        'lider', 'analitico', 'cooperante', 'original', 'adaptativo', 'organizado', 'metodos_adecuados_estudio', 'expresion_oral',
        'expresion_escrita', 'resolver_problemas', 'facilidad_razonamiento', 'manejo_emociones', 'actitudes', 'horas_trabajo_global',
        'lectura', 'culturales', 'deportivas', 'medio_ambiente', 'artisticas', 'actividades_ocio', 'actividve_futuroades_ocio', 'tiene_internet',
        'word', 'excel', 'power_point', 'edicion_audio', 'edicion_video', 'dispositivo_electronico', 'moodle_sva', 'microsoft_teams', 'financia_gastos',
        'salud_emocional', 'dificultad_emocional', 'motivos_abandono',
    ];
    protected $casts = [];
}
