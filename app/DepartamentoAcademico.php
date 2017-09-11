<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DepartamentoAcademico extends Model
{
    protected $table = 'departamentos_academicos';

    protected $fillable = [
        'nombre', 'facultad_id', 'activo', 'id'
    ];

    public function facultad()
    {
        return $this->belongsTo(Facultad::class);
    }

    public function trabajadores()
    {
        return $this->hasMany(Trabajador::class, 'DepartamentoAcademico');
    }

    public function cursos()
    {
        return $this->hasMany(Curso::class, 'DepartamentoAcademico');
    }
    public function scopeJoinCurso($query)
    {
        return $query->join('Curso', 'Curso.DepartamentoAcademico', '=', 'DepartamentoAcademico.DepartamentoAcademico');
    }

}
