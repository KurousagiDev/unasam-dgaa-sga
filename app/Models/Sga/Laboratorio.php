<?php

namespace App\Models\Sga;

use App\Models\Maestros\Ambiente;
use Illuminate\Database\Eloquent\Model;

class Laboratorio extends Model
{
    protected $table = 'sga.laboratorios';
    protected $connection = 'sqlsrv';


    public function ambientes()
    {
        return $this->belongsToMany(Ambiente::class, 'sga.ambiente_laboratorio');
    }
}
