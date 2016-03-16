<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Ficha extends Model
{
    public function alumno()
    {
        return $this->belongsTo(\App\Alumno::class);
    }
}
