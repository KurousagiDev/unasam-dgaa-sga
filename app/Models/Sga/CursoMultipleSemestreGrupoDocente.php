<?php

namespace App\Models\Sga;

use App\Trabajador;
use Illuminate\Database\Eloquent\Model;

class CursoMultipleSemestreGrupoDocente extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'sga.cursos_multiples_semestre_grupo_docentes';

    protected $fillable = [
        'cursos_multiples_semestre_grupo_id',
        'docente_id',
    ];

    protected $casts = [
        'cursos_multiples_semestre_grupo_id' => 'integer',
        'docente_id' => 'integer',
    ];

    /**
     * Grupo al que pertenece la asignación.
     */
    public function grupo()
    {
        return $this->belongsTo(CursoMultipleSemestreGrupo::class, 'cursos_multiples_semestre_grupo_id', 'id');
    }

    /**
     * Docente asignado (Trabajador).
     */
    public function docente()
    {
        return $this->belongsTo(Trabajador::class, 'docente_id', 'id');
    }
}
