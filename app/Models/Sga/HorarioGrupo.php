<?php

namespace App\Models\Sga;

use App\Models\Maestros\Ambiente;
use Illuminate\Database\Eloquent\Model;

class HorarioGrupo extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'sga.horario_grupo';

    public $timestamps = false;

    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'cursos_multiples_semestre_grupo_id',
        'numero_semana',
        'fecha_inicio',
        'fecha_fin',
        'ambiente_id',
        'tipo',
    ];

    protected $casts = [
        'cursos_multiples_semestre_grupo_id' => 'integer',
        'numero_semana' => 'integer',
    ];

    /**
     * Grupo del curso múltiple al que pertenece este horario.
     */
    public function grupo()
    {
        return $this->belongsTo(CursoMultipleSemestreGrupo::class, 'cursos_multiples_semestre_grupo_id', 'id');
    }

    /**
     * Ambiente asignado (opcional).
     */
    public function ambiente()
    {
        return $this->belongsTo(Ambiente::class, 'ambiente_id', 'Ambiente');
    }
}
