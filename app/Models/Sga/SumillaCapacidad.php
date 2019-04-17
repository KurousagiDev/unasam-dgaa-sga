<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class SumillaCapacidad extends Model
{
    protected $table = 'sga.sumilla_capacidades';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'created_at','updated_at'
    ];

    protected $fillable = [
        'capacidad', 'sumilla_id'
    ];
}
