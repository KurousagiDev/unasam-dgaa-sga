<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CargaLectiva extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'CargaLectivaZet';
    protected $primaryKey = 'CargaLectiva';
    public $timestamps = false;
    public function curso()
    {
        return $this->hasOne(\App\Curso::class, 'Curso', 'Curso')
            ->where('Escuela', $this->Escuela)
            ->where('Curricula', $this->Curricula);
    }
}
