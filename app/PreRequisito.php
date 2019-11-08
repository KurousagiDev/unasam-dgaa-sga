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
        return $this->hasMany(Curso::class, 'Curso')
            ->where('Escuela',$this->Escuela)
            ->where('Curricula',$this->Curricula);
    }
    public function curso_pre()
    {
        return $this->belongsTo(Curso::class, 'CursoPre', 'Curso')
            ->where('Escuela',$this->Escuela)
            ->where('Curricula',$this->Curricula);
    }

}
