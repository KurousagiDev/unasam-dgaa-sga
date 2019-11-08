<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Aviso extends Model
{
    protected $table = 'sga.avisos';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];
}
