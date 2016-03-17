<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DatosSocioeconomicos extends Model
{
    protected $table = 'datos_socioeconomicos';

    protected $guarded = [
        'id',
    ];

    public function  modalidad()
    {
        return $this->belongsTo(\App\Modalidad::class);
    }
}
