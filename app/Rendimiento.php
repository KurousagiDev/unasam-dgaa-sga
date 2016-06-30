<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Rendimiento extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Rendimiento';
    protected $primaryKey = 'Rendimiento';
    public $timestamps = false;

    protected $casts = [
        'Encuesta' => 'boolean'
    ];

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

    public function scopeCursosProgramados($query, Alumno $alumno, Semestre $semestre)
    {
        return $query->select('CursoProgramado.CursoProgramado')->distinct()->join('CursoProgramado', function ($join) {
            $join->on('CursoProgramado.Escuela', '=', 'Rendimiento.Escuela');
            $join->on('CursoProgramado.Curricula', '=', 'Rendimiento.Curricula');
            $join->on('CursoProgramado.Curso', '=', 'Rendimiento.Curso');
            $join->on('CursoProgramado.Semestre', '=', 'Rendimiento.Semestre');
            $join->on('CursoProgramado.Seccion', '=', "Rendimiento.Seccion");
        })->where('Rendimiento.Alumno', $alumno->id)->where('Rendimiento.Semestre', $semestre->Semestre)
            ->where('Rendimiento.Escuela', $alumno->Escuela)
            ->where('Rendimiento.TipoAprobado', 'M');
    }

}
