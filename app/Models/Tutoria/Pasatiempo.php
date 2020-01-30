<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Pasatiempo extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.pasatiempos';
    protected $hidden = [
        'created_at', 'updated_at'
    ];
}
