<?php

namespace App\Models\Sga;

use App\Trabajador;
use Illuminate\Database\Eloquent\Model;

class CursoMultipleSemestreSeccionDocente extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'sga.cursos_multiples_semestre_seccion_docentes';

    protected $fillable = [
        'cursos_multiples_semestre_seccion_id',
        'docente_id',
        'es_principal',
    ];

    protected $casts = [
        'cursos_multiples_semestre_seccion_id' => 'integer',
        'docente_id' => 'integer',
        'es_principal' => 'boolean',
    ];

    /**
     * Sección a la que pertenece la asignación.
     */
    public function seccion()
    {
        return $this->belongsTo(CursoMultipleSemestreSeccion::class, 'cursos_multiples_semestre_seccion_id', 'id');
    }

    /**
     * Docente asignado (Trabajador).
     */
    public function docente()
    {
        return $this->belongsTo(Trabajador::class, 'docente_id', 'id');
    }
}
