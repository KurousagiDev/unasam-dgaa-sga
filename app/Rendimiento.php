<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Rendimiento extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Rendimiento';
    protected $primaryKey = 'Rendimiento';
    public $timestamps = false;

    /**
     * Informacion del Curso a Matricular
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function curso()
    {
        return $this->hasOne('App\Curso', 'Curso', 'Curso')
            ->where('Escuela', $this->Escuela)
            ->where('Curricula', $this->Curricula);
    }

}
