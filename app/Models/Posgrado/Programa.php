<?php

namespace App\Models\Posgrado;

use Illuminate\Database\Eloquent\Model;

class Programa extends Model
{
    protected $table = 'programas';
    protected $connection = 'posgrado';

    public function unidad ()
    {
        return $this->belongsTo(Unidad::class);
    }
}
