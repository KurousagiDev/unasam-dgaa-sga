<?php

namespace App\Models;

use App\Curso;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RequerimientoMateria extends Model
{
    use SoftDeletes;

    protected $table = 'sga.requerimiento_materias';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'curso_id', 'semestre', 'solicitante_type', 'solicitante_id', 'solicitado', 'updated_by'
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
