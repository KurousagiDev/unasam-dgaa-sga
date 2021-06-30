<?php

namespace Evaluacion\Models;

use Illuminate\Database\Eloquent\Model;

class Ubigeo extends Model
{
    protected $table = 'evaluaciones.ubigeos';
    protected $connection = 'sqlsrv';

    public function scopeDepartamentos()
    {
        return $this->select('departamento')->distinct()->orderBy('departamento');
    }

    public function scopeProvincias()
    {
        return $this->select('provincia')->distinct()->orderBy('provincia');
    }

    public function scopeDistritos()
    {
        return $this->select('distrito')->distinct()->orderBy('distrito');
    }

    public function scopeLocalidades($distrito)
    {
        return $this->select('id', 'localidad')->distinct()->orderBy('localidad');
    }
}
