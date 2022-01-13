<?php

namespace App\Models;

use App\Curso;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CriticoVirtual extends Model
{
    use SoftDeletes;

    protected $table = 'sga.criticos_virtuales';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'curso_id', 'semestre_id', 'tipo_id', 'solicitado'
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
