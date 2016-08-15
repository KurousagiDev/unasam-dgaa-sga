<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Curricula extends Model
{
    protected $table = 'Curricula';
    protected $primaryKey = 'Escuela';
    public $timestamps = false;

    protected $connection = 'sqlsrv';

    public function scopeVigente($query, $escuela)
    {
        return $query->where('Escuela', $escuela->getId())->where('Vigente', '1')->firstOrFail();
    }

}
