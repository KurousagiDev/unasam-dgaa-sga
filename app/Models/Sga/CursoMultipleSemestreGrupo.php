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
        'docente_id',
    ];

    protected $casts = [
        'cursos_multiples_semestre_seccion_id' => 'integer',
        'codigo' => 'integer',
        'docente_id' => 'integer',
    ];

    /**
     * Sección a la que pertenece el grupo.
     */
    public function seccion()
    {
        return $this->belongsTo(CursoMultipleSemestreSeccion::class, 'cursos_multiples_semestre_seccion_id', 'id');
    }

    /**
     * Docente asignado al grupo (Trabajador.Trabajador si la BD usa ese identificador).
     */
    public function docente()
    {
        return $this->belongsTo(Trabajador::class, 'docente_id', 'Trabajador');
    }
}
