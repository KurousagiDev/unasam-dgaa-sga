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
    protected $fillable = [
        'Alumno', 'Curso', 'Escuela', 'Curricula', 'Seccion', 'Grupo', 'UsuarioRegistro', 'Semestre', 'TipoAprobado', 'Vez', 'Promedio', 'PromedioAntes', 'Aplazado', 'EsAplazado', 'ES', 'Observaciones'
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

    /**
     * Scope Rendimiento -> CursoProgramados
     *
     * @param $query
     * @param Alumno $alumno
     * @param Semestre $semestre
     * @return mixed
     */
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

    /**
     * Scope Rendimiento -> CursoProgramado
     *
     * @param $query
     * @param Alumno $alumno
     * @param Semestre $semestre
     * @return mixed
     */
    public function scopeCursoProgramado($query)
    {
        return $query->select('CursoProgramado.CursoProgramado')->join('CursoProgramado', function ($join) {
            $join->on('CursoProgramado.Escuela', '=', 'Rendimiento.Escuela');
            $join->on('CursoProgramado.Curricula', '=', 'Rendimiento.Curricula');
            $join->on('CursoProgramado.Curso', '=', 'Rendimiento.Curso');
            $join->on('CursoProgramado.Semestre', '=', 'Rendimiento.Semestre');
            $join->on('CursoProgramado.Seccion', '=', "Rendimiento.Seccion");
        })->where('Rendimiento.Alumno', $this->Alumno)->where('Rendimiento.Semestre', $this->Semestre)
            ->where('Rendimiento.Escuela', $this->Escuela)
            ->where('Rendimiento.Curso', $this->Curso)
            ->where('Rendimiento.Seccion', $this->Seccion)
            ->where('Rendimiento.Curricula', $this->Curricula)
            ->where('Rendimiento.TipoAprobado', 'M')
            ->first()->CursoProgramado;
    }


    public function scopeCursosDesaprobadosAlumno($query, Alumno $alumno, $semestre)
    {
        return $query->select('Escuela', 'Curricula', 'Curso')
            ->where('Alumno', $alumno->alumno)->where('TipoAprobado', 'M')
            ->whereRaw("(Vez > 1 OR (Vez = 1 AND Promedio < 11 AND Semestre != '" . $semestre . "'))");
    }
}
