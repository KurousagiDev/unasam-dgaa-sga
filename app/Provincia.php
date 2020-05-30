<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Provincia extends Model
{
    protected $visible = [
        'id', 'nombre', 'distritos'
    ];

    public function distritos()
    {
        return $this->hasMany(\App\Distrito::class);
    }
}
