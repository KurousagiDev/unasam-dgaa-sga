<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Idioma extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.idiomas';
    protected $hidden = [
        'created_at', 'updated_at'
    ];

}
