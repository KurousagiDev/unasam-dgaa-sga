<?php

namespace App\Models\Sga;

use App\Curso;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CursoSemestre extends Model
{
    use SoftDeletes;

    protected $table = 'sga.curso_semestre';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'curso_id', 'semestre_id', 'solicitante_type', 'solicitante_id', 'critico', 'programable', 'deleted_by', 'requerido'
    ];

    protected $casts = [
        'critico' => 'boolean',
        'programable' => 'boolean',
        'requerido' => 'boolean'
    ];

    /**
     * Retorna el curso del requerimiento
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function curso()
    {
        return $this->belongsTo(Curso::class, 'curso_id', 'id');
    }
}
