<?php

namespace App\Models\Calidad;

use Illuminate\Database\Eloquent\Model;

class Periodo extends Model
{

    protected $connection = 'sqlsrv';
    protected $table = 'calidad.periodos';
    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public function valores ()
    {
        return $this->hasMany(Valor::class);
    }
}
