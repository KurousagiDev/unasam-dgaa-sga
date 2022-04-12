<?php

namespace App\Models\Indicadores\Calidad\Api;

use Illuminate\Database\Eloquent\Model;

class Requerimiento extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'indicadores.calidad_api_requerimientos';

    protected $casts = [
        'numero' => 'int',
        'implementado' => 'boolean'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }

    public function getNumeroAttribute($value)
    {
        return sprintf('%02d', $value);
    }
}
