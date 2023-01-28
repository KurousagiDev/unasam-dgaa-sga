<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Egresado extends Model
{
    protected $table = 'sga.egresados';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];
}
