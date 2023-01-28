<?php

namespace App\Models\Posgrado;

use Illuminate\Database\Eloquent\Model;

class Unidad extends Model
{
    protected $table = 'unidades';
    protected $connection = 'posgrado';

    public function facultad ()
    {
        return $this->belongsTo(Facultad::class);
    }
}
