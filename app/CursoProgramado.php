<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CursoProgramado extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'CursoProgramado';
    protected $primaryKey = 'CursoProgramado';


    protected $casts = [
        'escuela' => 'integer',
        'revisado' => 'boolean',
        'completado' => 'boolean'
    ];
    protected $visible = [
        'Curso', 'escuela', 'revisado', 'CursoProgramado', 'completado', 'datos', 'correcto', 'alumnos_matriculados',
        'alumnos_con_notas',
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

    public function getCursoAttribute($value)
    {
        return trim($value);
    }

    public function trabajadorteoria()
    {
        return $this->belongsTo(Trabajador::class, 'TrabajadorTeoria', 'Trabajador');
    }

    public function checkIfFormulaCorrecta()
    {
        $result = RevisionFormula::where('curso_programado_id', $this->CursoProgramado)->first();
        if (!$result) {
            return false;
        }
        return $result->completado;
    }

    public function checkIfFormulaRevisada()
    {
        $result = RevisionFormula::where('curso_programado_id', $this->CursoProgramado)->first();
        if (!$result) {
            return false;
        }
        return $result->revisado;
    }
}
