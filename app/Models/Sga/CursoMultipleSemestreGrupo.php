<?php

namespace App\Models\Sga;

use App\Trabajador;
use Illuminate\Database\Eloquent\Model;

class CursoMultipleSemestreGrupo extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'sga.cursos_multiples_semestre_grupos';

    protected $fillable = [
        'cursos_multiples_semestre_seccion_id',
        'codigo',
    ];

    protected $casts = [
        'cursos_multiples_semestre_seccion_id' => 'integer',
        'codigo' => 'integer',
    ];

    /**
     * Sección a la que pertenece el grupo.
     */
    public function seccion()
    {
        return $this->belongsTo(CursoMultipleSemestreSeccion::class, 'cursos_multiples_semestre_seccion_id', 'id');
    }

    /**
     * Asignaciones docente-grupo (varios docentes por grupo, sin principal).
     */
    public function grupoDocentes()
    {
        return $this->hasMany(CursoMultipleSemestreGrupoDocente::class, 'cursos_multiples_semestre_grupo_id', 'id');
    }

    /**
     * Slots de horario (práctica/lab) de este grupo.
     */
    public function horariosGrupo()
    {
        return $this->hasMany(HorarioGrupo::class, 'cursos_multiples_semestre_grupo_id', 'id');
    }
}
