<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PreRequisito extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'PreRequisito';

    protected $fillable = [
        'Escuela', 'Curricula', 'Curso', 'CursoPre'
    ];


    public function curso()
    {
        return $this->hasMany(Curso::class, 'Curso');
    }

}
