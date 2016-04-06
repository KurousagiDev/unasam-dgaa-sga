<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CursoProgramado extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'CursoProgramado';
    protected $primaryKey = 'CursoProgramado';

    public function datoscurso()
    {
        return $this->hasOne(\App\Curso::class, 'Curso', 'Curso')
            ->where('Escuela', $this->Escuela)
            ->where('Curricula', $this->Curricula);
    }

    public function escuela()
    {
        return $this->hasOne(\App\Escuela::class, 'id', 'Escuela');
    }
}
