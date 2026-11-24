<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CursoIntegrado extends Model
{
    protected $table = 'Curricula';
    protected $primaryKey = 'Escuela';
    public $timestamps = false;

    protected $connection = 'sqlsrv';

    protected $casts = [
        'antiguo' => 'boolean',
        'Activo' => 'boolean',
        'Vigente' => 'boolean'
    ];
    public function scopeVigente($query, $escuela)
    {
        return $query->where('Escuela', $escuela->getId())->where('Vigente', '1')->orderBy('Curricula','Desc')->firstOrFail();
    }

    public function scopeAntigua($query, $escuela)
    {
        return $query->where('Escuela', $escuela->getId())->where('antiguo', '1')->orderBy('Curricula','Desc')->firstOrFail();
    }

}
