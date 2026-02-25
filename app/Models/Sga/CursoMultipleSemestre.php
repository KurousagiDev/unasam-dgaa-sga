<?php

namespace App\Models\Sga;

use App\Curso;
use App\Semestre;
use Illuminate\Database\Eloquent\Model;

class CursoMultipleSemestre extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'sga.cursos_multiples_semestre';

    protected $fillable = [
        'semestre_id',
        'curso_id',
    ];

    protected $casts = [
        'curso_id' => 'integer',
    ];

    /**
     * Semestre del curso múltiple.
     */
    public function semestre()
    {
        return $this->belongsTo(Semestre::class, 'semestre_id', 'Semestre');
    }

    /**
     * Curso asociado (si curso_id referencia la tabla Curso por id).
     */
    public function curso()
    {
        return $this->belongsTo(Curso::class, 'curso_id', 'id');
    }

    /**
     * Secciones del curso múltiple en el semestre (cada una con su docente y grupos).
     */
    public function secciones()
    {
        return $this->hasMany(CursoMultipleSemestreSeccion::class, 'cursos_multiples_semestre_id', 'id');
    }
}
