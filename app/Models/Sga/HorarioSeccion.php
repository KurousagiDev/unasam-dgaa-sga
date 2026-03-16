<?php

namespace App\Models\Sga;

use App\Models\Maestros\Ambiente;
use Illuminate\Database\Eloquent\Model;

class HorarioSeccion extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'sga.horario_seccion';

    public $timestamps = false;

    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'cursos_multiples_semestre_seccion_id',
        'numero_semana',
        'fecha_inicio',
        'fecha_fin',
        'ambiente_id',
        'tipo',
    ];

    protected $casts = [
        'cursos_multiples_semestre_seccion_id' => 'integer',
        'numero_semana' => 'integer',
    ];

    /**
     * Sección del curso múltiple a la que pertenece este horario.
     */
    public function seccion()
    {
        return $this->belongsTo(CursoMultipleSemestreSeccion::class, 'cursos_multiples_semestre_seccion_id', 'id');
    }

    /**
     * Ambiente asignado (opcional).
     */
    public function ambiente()
    {
        return $this->belongsTo(Ambiente::class, 'ambiente_id', 'Ambiente');
    }
}
