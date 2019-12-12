<?php

namespace App\Models\Calidad;

use Illuminate\Database\Eloquent\Model;

class Proceso extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'calidad.procesos';

    public function indicadores ()
    {
        return $this->hasMany(Indicador::class);
    }
}
