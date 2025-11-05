<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Curso;

class CursoSemestreModalidadDictado extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'sga.curso_semestre_modalidad_dictado';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'curso_id',
        'semestre',
        'separaciones'
    ];

    protected $casts = [
        'curso_id' => 'integer',
        'separaciones' => 'integer'
    ];

    /**
     * Relación con el curso
     */
    public function curso()
    {
        return $this->belongsTo(Curso::class, 'curso_id', 'id');
    }
}

