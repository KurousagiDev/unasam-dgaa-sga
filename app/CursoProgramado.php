<?php

namespace App;

use App\Models\Asistencia\Sesiones;
use App\Models\Sga\Departamento\NotificacionIncumplimiento;
use App\Models\Sga\EvaluacionRecursosDigitales;
use Illuminate\Database\Eloquent\Model;

class CursoProgramado extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'CursoProgramado';
    protected $primaryKey = 'CursoProgramado';
    public $timestamps = false;

    protected $casts = [
        'escuela' => 'integer',
        'revisado' => 'boolean',
        'completado' => 'boolean',
        'no_presencial' => 'boolean',
        'modificable' => 'boolean'
    ];
    /*
        protected $visible = [
            'Curso', 'escuela', 'revisado', 'CursoProgramado', 'completado', 'datos', 'correcto', 'alumnos_matriculados',
            'alumnos_con_notas', 'Semestre', 'semestre', 'tiene_acta', 'ciclo', 'nombre', 'acta',
            'escuela_id', 'nombre_docente', 'nombre_curso', 'curricula', 'curso', 'nombre_escuela',
            'docente', 'silabo', 'seccion', 'variables', 'curso_programado_id', 'notas', 'formula',
            'Escuela', 'Curricula', 'datoscurso', 'horas_teoria', 'horas_practica', 'grupos','Trabajador','TrabajadorTeoria'
        ];
    */
    protected $hidden = [
        'Nombredocente'
    ];
    protected $fillable = [
        'Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria', 'Nombredocente',
        'tipo', 'Capacidad', 'modificable', 'programador_id', 'ip', 'CuentaCarga', 'device'
    ];

    public function datoscurso()
    {
        return $this->hasOne(Curso::class, 'Curso', 'Curso')
            ->where('Escuela', $this->Escuela)
            ->where('Curricula', $this->Curricula);
    }

    public function escuela()
    {
        return $this->hasOne(Escuela::class, 'escuela_id', 'Escuela');
    }

    public function formulas()
    {
        return $this->hasMany(Formula::class, 'curso_programado_id', 'CursoProgramado');
    }
    public function formulas_ingresables()
    {
        return $this->hasMany(Formula::class, 'curso_programado_id', 'CursoProgramado')->where('tipo', 1);
    }

    public function acta()
    {
        return $this->hasOne(Acta::class, 'curso_programado_id', 'CursoProgramado');
    }

    public function evaluaciones_recursos_digitales()
    {
        return $this->hasOne(EvaluacionRecursosDigitales::class, 'curso_programado_id', 'CursoProgramado');
    }

    public function silabo()
    {
        return $this->hasOne(Silabo::class, 'curso', 'Curso')
            ->where('escuela_id', $this->Escuela)
            ->where('curricula', $this->Curricula);
    }

    public function silaboCompetencia()
    {
        return $this->hasOne(\App\Models\Sga\Silabo::class, 'CursoProgramado', 'CursoProgramado');
    }

    public function getCursoAttribute($value)
    {
        return trim($value);
    }

    public function trabajadorteoria()
    {
        return $this->belongsTo(Trabajador::class, 'TrabajadorTeoria', 'Trabajador');
    }

    public function trabajador()
    {
        return $this->belongsTo(Trabajador::class, 'TrabajadorTeoria', 'Trabajador');
    }

    /**
     * Retorna las notificaiones por incumplimiento de ingreso de recursos al sga del docente
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function notificaciones_incumplimiento()
    {
        return $this->hasMany(NotificacionIncumplimiento::class, 'curso_programado_id', 'CursoProgramado');
    }

    public function checkIfFormulaCorrecta()
    {
        $result = RevisionFormula::where('curso_programado_id', $this->CursoProgramado)->orderBy('id', 'Desc')->first();
        if (!$result) {
            return false;
        }
        return $result->completado;
    }

    public function checkIfFormulaRevisada()
    {
        $result = RevisionFormula::where('curso_programado_id', $this->CursoProgramado)->orderBy('id', 'Desc')->first();
        if (!$result) {
            return false;
        }
        return $result->revisado;
    }

    public function sesiones()
    {
        return $this->morphMany(Sesiones::class, 'curso_programado');
    }

    public function scopeProgramados($query, $semestre = null)
    {
        $new_query = $query->select(
            'Curso.Nombre as nombre',
            'Curso.Curso as curso',
            'Curso.Escuela as escuela',
            'Curso.DepartamentoAcademico',
            'Curso.Curricula as curricula',
            'CursoProgramado.Seccion as seccion',
            'CursoProgramado.Semestre as semestre',
            'Curso.HorasTeoria as horas_teoria',
            'Curso.HorasPractica as horas_practica',
            'CursoProgramado.TrabajadorTeoria',
            'CursoProgramado.CursoProgramado',
            'Escuela.Descripcion as nombre_escuela',
            'Curso.Ciclo as ciclo',
            'CursoProgramado.Matriculado',
            'CursoProgramado.tipo'
        )
            ->join('Curso', function ($join) {
                $join->on('CursoProgramado.Escuela', '=', 'Curso.Escuela');
                $join->on('CursoProgramado.Curricula', '=', 'Curso.Curricula');
                $join->on('CursoProgramado.Curso', '=', 'Curso.Curso');
            })
            ->join('Escuela', 'CursoProgramado.Escuela', '=', 'Escuela.Escuela');

        if (!is_null($semestre)) {
            $new_query = $new_query->where('CursoProgramado.Semestre', $semestre);
        }
        return $new_query;
    }

    public function scopeProgramadosUnicos($query, $semestre = null)
    {
        $new_query = $query->select(
            'Curso.Nombre as nombre',
            'Curso.Curso as curso',
            'Curso.Escuela as escuela',
            'Curso.DepartamentoAcademico',
            'CursoProgramado.Seccion as seccion',
            'Curso.HorasTeoria as horas_teoria',
            'Curso.HorasPractica as horas_practica',
            'Escuela.Descripcion as nombre_escuela',
            'Curso.Ciclo as ciclo'
        )
            ->join('Curso', function ($join) {
                $join->on('CursoProgramado.Escuela', '=', 'Curso.Escuela');
                $join->on('CursoProgramado.Curricula', '=', 'Curso.Curricula');
                $join->on('CursoProgramado.Curso', '=', 'Curso.Curso');
            })
            ->join('Escuela', 'CursoProgramado.Escuela', '=', 'Escuela.Escuela')->distinct();

        if (!is_null($semestre)) {
            $new_query = $new_query->where('CursoProgramado.Semestre', '>=', $semestre);
        }
        return $new_query;
    }


    /**
     * Scopes para joins
     */

    /**
     * Join a la tabla rendimientos
     *
     * @param $query
     * @return mixed
     */
    public function scopeJoinRendimientos($query)
    {
        return $query->join('Rendimiento', function ($join) {
            $join->on('CursoProgramado.Escuela', '=', 'Rendimiento.Escuela');
            $join->on('CursoProgramado.Curricula', '=', 'Rendimiento.Curricula');
            $join->on('CursoProgramado.Curso', '=', 'Rendimiento.Curso');
            $join->on('CursoProgramado.Semestre', '=', 'Rendimiento.Semestre');
            $join->on('CursoProgramado.Seccion', '=', "Rendimiento.Seccion");
        });
    }

    public function scopeJoinAlumno($query)
    {
        return $query->join('Alumno', 'Rendimiento.Alumno', ' = ', 'Alumno.Alumno');
    }

    public function scopeFiltrarCursoProgramado($query)
    {
        return $query->where('CursoProgramado', $this->CursoProgramado);
    }

    /**
     * Join a la tabla cursos
     *
     * @param $query
     * @return mixed
     */
    public function scopeJoinCursos($query)
    {
        return $query->join('Curso', function ($join) {
            $join->on('CursoProgramado.Escuela', '=', 'Curso.Escuela');
            $join->on('CursoProgramado.Curricula', '=', 'Curso.Curricula');
            $join->on('CursoProgramado.Curso', '=', 'Curso.Curso');
        });
    }

    /**
     * Left Join a CursoProgramadoGrupo
     */
    public function scopeLeftJoinGrupo($query)
    {
        return $query->leftJoin('CursoProgramadoGrupo', function ($join) {
            $join->on('CursoProgramado.Sede', '=', 'CursoProgramadoGrupo.Sede');
            $join->on('CursoProgramado.Escuela', '=', 'CursoProgramadoGrupo.Escuela');
            $join->on('CursoProgramado.Curricula', '=', 'CursoProgramadoGrupo.Curricula');
            $join->on('CursoProgramado.Curso', '=', 'CursoProgramadoGrupo.Curso');
            $join->on('CursoProgramado.Semestre', '=', 'CursoProgramadoGrupo.Semestre');
            $join->on('CursoProgramado.Seccion', '=', "CursoProgramadoGrupo.Seccion");
            $join->on('CursoProgramado.TrabajadorTeoria', '=', "CursoProgramadoGrupo.Trabajador");
        });
    }

    public function getId()
    {
        return $this->CursoProgramado;
    }

    public function matriculados($query, $semestre)
    {

        $new_query = $query->select('Rendimiento.Alumno')->join('Rendimiento', function ($join) {
            $join->on('CursoProgramado.Sede', '=', 'Rendimiento.Sede');
            $join->on('CursoProgramado.Escuela', '=', 'Rendimiento.Escuela');
            $join->on('CursoProgramado.Curricula', '=', 'Rendimiento.Curricula');
            $join->on('CursoProgramado.Curso', '=', 'Rendimiento.Curso');
            $join->on('CursoProgramado.Semestre', '=', 'Rendimiento.Semestre');
            $join->on('CursoProgramado.Seccion', '=', "Rendimiento.Seccion");
        })->where('Rendimiento.Semestre', '=', $semestre)
            ->where('CursoProgramado.CursoProgramado', '=', $this->CursoProgramado);
        return ($new_query);
    }
}
