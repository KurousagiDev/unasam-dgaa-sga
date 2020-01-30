<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class HabitoEstudio extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.habitos_estudio';
    protected $hidden = [
        'created_at', 'updated_at'
    ];

}
