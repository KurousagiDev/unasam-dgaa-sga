<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Rendimiento extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Rendimiento';
    protected $primaryKey = 'Rendimiento';
    public $timestamps = false;

    protected $fillable = [
        'Alumno', 'Curso', 'Escuela', 'Curricula', 'Seccion', 'Grupo', 'UsuarioRegistro', 'Semestre', 'TipoAprobado', 'Vez', 'Promedio', 'PromedioAntes', 'Aplazado', 'EsAplazado', 'ES', 'Observaciones', 'modificable', 'adicional', 'ip'
    ];

    protected $casts = [
        'Encuesta' => 'boolean',
        'modificable' => 'boolean',
        'eliminable' => 'boolean'
    ];

    public function getEliminableAttribute()
    {
        return $this->modificable && !$this->matricula_id;
    }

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
     * Retorna el alumno al que pertenece el rendimiento
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'Alumno', 'Alumno');
    }

    /**
     * Retorna la matrícula (validación de matrícula) a la que está asignada este rendimiento.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function validacion_matricula()
    {
        return $this->belongsTo(Matricula::class);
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
        return $query->join('CursoProgramado', function ($join) {
            $join->on('CursoProgramado.Escuela', '=', 'Rendimiento.Escuela');
            $join->on('CursoProgramado.Curricula', '=', 'Rendimiento.Curricula');
            $join->on('CursoProgramado.Curso', '=', 'Rendimiento.Curso');
            $join->on('CursoProgramado.Semestre', '=', 'Rendimiento.Semestre');
            $join->on('CursoProgramado.Seccion', '=', "Rendimiento.Seccion");
        })->where('Rendimiento.Alumno', $alumno->getId())->where('Rendimiento.Semestre', $semestre->Semestre)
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

    public function scopeJoinCargaLectiva($query)
    {
        return $query->join('CargaLectivaZet', function ($join) {
            $join->on('CargaLectivaZet.Escuela', '=', 'Rendimiento.Escuela');
            $join->on('CargaLectivaZet.Curricula', '=', 'Rendimiento.Curricula');
            $join->on('CargaLectivaZet.Curso', '=', 'Rendimiento.Curso');
            $join->on('CargaLectivaZet.Semestre', '=', 'Rendimiento.Semestre');
            $join->on('CargaLectivaZet.Seccion', '=', "Rendimiento.Seccion");
            $join->on('CargaLectivaZet.Sede', '=', "Rendimiento.Sede");
        });
    }

    public function scopeCursosDesaprobadosAlumno($query, Alumno $alumno, $semestre)
    {
        return $query->select('Escuela', 'Curricula', 'Curso')
            ->where('Alumno', $alumno->alumno)->where('TipoAprobado', 'M')
            ->whereRaw("Promedio < 11 AND Semestre != '" . $semestre . "'");
    }

    public function scopeConAlumnos($query, $curso_programado)
    {
        if (is_string($curso_programado)) {
            $curso_programado = CursoProgramado::findOrFail($curso_programado);
        }

        return $query = $query->join('Alumno', 'Rendimiento.Alumno', ' = ', 'Alumno.Alumno')
            ->where('Rendimiento.Curso', $curso_programado->Curso)
            ->where('Rendimiento.Semestre', $curso_programado->Semestre)
            ->where('Rendimiento.Sede', $curso_programado->Sede)
            ->where('Rendimiento.Escuela', $curso_programado->Escuela)
            ->where('Rendimiento.Seccion', $curso_programado->Seccion)
            ->where('Rendimiento.TipoAprobado', 'M')
            ->orderBy('Alumno.NombreCompleto');
    }

    /**
     * Joins
     */

    public function scopeJoinAlumno($query)
    {
        return $query->join('Alumno', 'Rendimiento.Alumno', ' = ', 'Alumno.Alumno');
    }

    public function scopeConAmnistia($query)
    {
        return $query->where('Semestre', '>=', '2015-1')
            ->where('Semestre', '!=', '2020-0')
            ->where('Semestre', '!=', '2019-0')
            ->where('Semestre', '!=', '2018-0')
            ->where('Semestre', '!=', '2017-0');
    }
}
