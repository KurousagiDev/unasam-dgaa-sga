<?php

namespace App\Models\Sga;

use App\Escuela;
use App\Curricula;
use App\Ciclo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EscuelaCicloCredito extends Model
{
    use SoftDeletes;

    protected $table = 'sga.escuela_ciclo_creditos';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'escuela_id',
        'ciclo_id', 
        'obligatorios',
        'electivos',
        'desde',
        'hasta',
        'curricula'
    ];

    protected $casts = [
        'obligatorios' => 'integer',
        'electivos' => 'integer',
        'desde' => 'integer',
        'hasta' => 'integer'
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /**
     * Relación con la escuela
     */
    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'escuela_id', 'id');
    }

    /**
     * Relación con el ciclo
     */
    public function ciclo()
    {
        return $this->belongsTo(Ciclo::class, 'ciclo_id', 'id');
    }

    /**
     * Scope para filtrar por escuela
     */
    public function scopePorEscuela($query, $escuela_id)
    {
        return $query->where('escuela_id', $escuela_id);
    }

    /**
     * Scope para filtrar por curricula
     */
    public function scopePorCurricula($query, $curricula)
    {
        return $query->where('curricula', $curricula);
    }

    /**
     * Scope para filtrar por ciclo
     */
    public function scopePorCiclo($query, $ciclo_id)
    {
        return $query->where('ciclo_id', $ciclo_id);
    }
}
