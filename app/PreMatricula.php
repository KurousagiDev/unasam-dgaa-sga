<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PreMatricula extends Model
{

    protected  $table = 'prematriculas';
    protected $guarded = [
        'id'
    ];

    protected $casts = [
        'aviso' => 'boolean'
    ];
}
