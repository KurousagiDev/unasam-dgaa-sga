<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.configuraciones';

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public function encuesta_satisfaccion()
    {
        return $this->hasOne(Encuesta::class, 'id', 'encuesta_satisfaccion_id');
    }

    /**
     * Devuelve el primer registro en estado activo.
     *
     * @param $query
     * @return mixed
     */
    public function scopeActivo($query)
    {
        return $query->where('activo', true)->latest()->first();
    }
}
