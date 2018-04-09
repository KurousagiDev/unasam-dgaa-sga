<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CargaLectivaSimulacion extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Hr_CargaLectivaSimulacion';
    protected $primaryKey = 'CargaLectiva';

    public function curso()
    {
        return $this->hasOne(\App\Curso::class, 'Curso', 'Curso')
            ->where('Escuela', $this->Escuela)
            ->where('Curricula', $this->Curricula);
    }
}
