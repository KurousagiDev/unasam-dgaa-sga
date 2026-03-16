<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class CursoMultipleSemestreSeccion extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'sga.cursos_multiples_semestre_secciones';

    protected $fillable = [
        'cursos_multiples_semestre_id',
        'codigo',
    ];

    protected $casts = [
        'cursos_multiples_semestre_id' => 'integer',
        'codigo' => 'integer',
    ];

    /**
     * Curso múltiple semestre al que pertenece la sección.
     */
    public function cursoMultipleSemestre()
    {
        return $this->belongsTo(CursoMultipleSemestre::class, 'cursos_multiples_semestre_id', 'id');
    }

    /**
     * Asignaciones docente-sección (varios docentes por sección, uno puede ser principal).
     */
    public function seccionDocentes()
    {
        return $this->hasMany(CursoMultipleSemestreSeccionDocente::class, 'cursos_multiples_semestre_seccion_id', 'id');
    }

    /**
     * Grupos de esta sección.
     */
    public function grupos()
    {
        return $this->hasMany(CursoMultipleSemestreGrupo::class, 'cursos_multiples_semestre_seccion_id', 'id');
    }

    /**
     * Slots de horario (teoría) de esta sección.
     */
    public function horariosSeccion()
    {
        return $this->hasMany(HorarioSeccion::class, 'cursos_multiples_semestre_seccion_id', 'id');
    }
}
