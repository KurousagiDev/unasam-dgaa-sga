<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SituacionVivienda extends Model
{
    protected $table = 'situacion_vivienda';

    protected $guarded = [
        'id'
    ];
}
