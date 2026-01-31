<?php

namespace Certificados\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo para la tabla certificados.curso_tramite
 * Tabla pivote entre trámites y cursos (many-to-many)
 */
class CursoTramite extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'certificados.curso_tramite';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'tramite_id',
        'curso_id',
    ];

    /**
     * Relación con el trámite
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function tramite()
    {
        return $this->belongsTo(Tramite::class, 'tramite_id', 'id');
    }

    /**
     * Relación con el curso
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function curso()
    {
        return $this->belongsTo(\App\Curso::class, 'curso_id', 'id');
    }
}
