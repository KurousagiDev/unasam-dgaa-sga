<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    protected $guarded = [
        'id'
    ];

    protected $casts = [
        'aviso' => 'boolean'
    ];
}
