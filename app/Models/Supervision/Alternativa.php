<?php

namespace App\Models\Supervision;

use Illuminate\Database\Eloquent\Model;

class Alternativa extends Model
{
    protected $table = 'supervisiones.alternativas';
    protected $connection = 'sqlsrv';
}
