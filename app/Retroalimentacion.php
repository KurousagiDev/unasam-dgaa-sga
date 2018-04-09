<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Retroalimentacion extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Hr_Retroalimentacion';
    protected $primaryKey = 'id';
}
