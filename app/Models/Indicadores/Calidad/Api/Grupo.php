<?php

namespace App\Models\Indicadores\Calidad\Api;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'indicadores.calidad_api_grupos';

    protected $casts = [];

    protected $hidden = [
        'created_at', 'updated_at'
    ];


    public function requerimientos()
    {
        return $this->hasMany(Requerimiento::class);
    }
}
