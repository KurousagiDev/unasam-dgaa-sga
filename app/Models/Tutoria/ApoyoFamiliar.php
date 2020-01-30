<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class ApoyoFamiliar extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.apoyo_familiar';

    protected $hidden = [
        'created_at', 'updated_at'
    ];
}
