<?php

namespace Tramites\Models;

use App\Alumno;
use App\Semestre;
use Illuminate\Database\Eloquent\Model;

class RetiroSemestre extends Model
{
    protected $table = 'tramites.retiro_semestres';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'semestre_id', 'alumno_id', 'revisado', 'ejecutado', 'observacion', 'justificacion'
    ];

    protected $casts = [
        'ejecutado' => 'boolean',
        'revisado' => 'boolean'
    ];

    /**
     * Get the alumno that owns the RetiroSemestre
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    /**
     * Get the semestre that owns the RetiroSemestre
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function semestre()
    {
        return $this->belongsTo(Semestre::class, 'semestre_id');
    }
}
