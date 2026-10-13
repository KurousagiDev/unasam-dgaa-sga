<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FormulaHabilitacion extends Model
{
    use SoftDeletes;

    protected $table = 'formula_habilitaciones';

    protected $fillable = [
        'escuela_id',
        'curso_programado_id',
        'formula_id',
        'semestre',
        'user_id',
        'justificacion',
        'documento_path',
        'habilitado_desde',
        'habilitado_hasta',
        'formulas_afectadas',
    ];

    protected $dates = [
        'habilitado_desde',
        'habilitado_hasta',
        'deleted_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'escuela_id');
    }

    public function formula()
    {
        return $this->belongsTo(Formula::class, 'formula_id');
    }

    /**
     * @param int $formulaId
     * @param string $semestre
     * @return bool
     */
    public static function yaHabilitado($formulaId, $semestre)
    {
        return static::where('formula_id', $formulaId)
            ->where('semestre', $semestre)
            ->exists();
    }
}
