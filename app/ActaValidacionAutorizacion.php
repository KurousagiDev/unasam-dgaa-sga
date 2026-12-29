<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActaValidacionAutorizacion extends Model
{
    use SoftDeletes;

    protected $table = 'acta_validacion_autorizaciones';

    protected $fillable = [
        'escuela_id',
        'curso_programado_id',
        'semestre',
        'user_id',
        'justificacion',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'escuela_id');
    }

    /**
     * Autorización vigente para un curso programado y semestre.
     *
     * @param int $cursoProgramadoId
     * @param string $semestre
     * @return self|null
     */
    public static function activa($cursoProgramadoId, $semestre)
    {
        return static::where('curso_programado_id', $cursoProgramadoId)
            ->where('semestre', $semestre)
            ->first();
    }

    /**
     * El docente puede validar si el periodo está abierto o si hay autorización activa.
     *
     * @param int $cursoProgramadoId
     * @param string $semestre
     * @return bool
     */
    public static function permiteValidacionDocente($cursoProgramadoId, $semestre)
    {
        if (config('settings.actas_validables')) {
            return true;
        }

        return static::activa($cursoProgramadoId, $semestre) !== null;
    }

    /**
     * Da de baja la autorización vigente de un curso y semestre.
     *
     * @param int $cursoProgramadoId
     * @param string $semestre
     * @return int
     */
    public static function consumir($cursoProgramadoId, $semestre)
    {
        return static::where('curso_programado_id', $cursoProgramadoId)
            ->where('semestre', $semestre)
            ->delete();
    }
}
