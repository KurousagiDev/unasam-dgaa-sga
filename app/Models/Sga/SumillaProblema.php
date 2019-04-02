<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class SumillaProblema extends Model
{
    protected $table = 'sga.sumilla_problemas';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'problema', 'sumilla_id'
    ];
}
