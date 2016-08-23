<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones';

    protected $fillable = [
        'actas'
    ];


    protected $casts = [
        'matricula' => 'boolean',
        'actas' => 'boolean',
        'pedir_ficha' => 'boolean'
    ];

    /**
     * Devuelve el primer registro en estado activo, ordenado por semestre reciente.
     *
     * @param $query
     * @return mixed
     */
    public function scopeActivo($query)
    {
        return $query->orderBy('semestre', 'desc')->where('activo', 1)->first();
    }
}
