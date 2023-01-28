<?php

namespace App\Models\Calidad;

use Illuminate\Database\Eloquent\Model;

class Variable extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'calidad.variables';

    protected $casts = [
        'numerador' => 'boolean'
    ];
    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public function valores ()
    {
        return $this->hasMany(Valor::class);
    }
}
