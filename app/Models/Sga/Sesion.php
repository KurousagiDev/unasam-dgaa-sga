<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Sesion extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'sga.sesiones';

    protected $fillable = [
        'fuente_type',
        'fuente_id',
        'semana',
        'inicio',
        'fin',
        'ambiente',
        'user_id',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    /**
     * Relación polimórfica: la entidad que origina la sesión (ej. HorarioGrupo, HorarioSeccion).
     */
    public function fuente()
    {
        return $this->morphTo();
    }

    /**
     * Usuario que registró o modificó la sesión.
     */
    public function user()
    {
        return $this->belongsTo(\App\User::class);
    }
}
