<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class SumillaCapacidad extends Model
{
    protected $table = 'sga.sumilla_capacidades';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'capacidad', 'sumilla_id'
    ];
}
