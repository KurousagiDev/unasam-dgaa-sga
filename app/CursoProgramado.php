<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CursoProgramado extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'CursoProgramado';
    protected $primaryKey = 'CursoProgramado';


    protected $casts = [
        'Escuela' => 'integer',
        'escuela' => 'integer'
    ];
    protected $visible = [
        'Curso', 'escuela',
        'escuela_id', 'nombre_docente', 'nombre_curso', 'curricula', 'curso', 'nombre_escuela',
        'docente', 'silabo', 'seccion', 'variables', 'curso_programado_id', 'notas', 'formula'
    ];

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

    public function formulas()
    {
        return $this->hasMany(\App\Formula::class, 'curso_programado_id', 'CursoProgramado');
    }

    public function getCursoAttribute ($value)
    {
        return trim($value);
    }
}
