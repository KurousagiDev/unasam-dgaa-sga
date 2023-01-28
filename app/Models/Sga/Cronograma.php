<?php

namespace App\Models\Sga;

use Illuminate\Database\Eloquent\Model;

class Cronograma extends Model
{
    protected $table = 'sga.cronogramas';
    protected $connection = 'sqlsrv';

    protected $fillable = [
        'proceso_id', 'semestre', 'fecha_inicio', 'fecha_fin'
    ];

    protected $dates = [
      //  'fecha_inicio', 'fecha_fin'
    ];
}
