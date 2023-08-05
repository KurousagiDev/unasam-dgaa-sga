<?php

namespace App;

use App\Models\RequerimientoMateria;
use App\Models\Sga\AdaptacionNoPresencial;
use App\Models\Sga\AnalisisNoPresencial;
use App\Models\Sga\CursoAreaFormativa;
use App\Models\Sga\CursoSemestre;
use App\Models\Sga\EvaluacionCoherencia;
use App\Models\Sga\ObservacionSumilla;
use App\Models\Sga\PlanCapacidad;
use App\Models\Sga\PlanProblema;
use App\Models\Sga\UnidadCompetencia;
use Calidad\Models\Resultado;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'Curso';
    protected $primaryKey = 'Curso';
    public $timestamps = false;

    protected $hidden = ['Mascara'];
    protected $casts = [
        'Curso' => 'string',
        'Ciclo' => 'string',
        'Escuela' => 'string',
        'Curricula' => 'string',
        'NumeroCreditos' => 'integer',
        'investigacion' => 'boolean',
        'ciudadania' => 'boolean',
        'responsabilidad' => 'boolean',
        'experienciapre' => 'boolean',
    ];

    protected $guarded = [
        //  'Curso', 'valor', 'ciclo', 'Mascara', 'Nombre'
    ];

    public function getComponenteAttribute()
    {
        $componente = '';
        if ($this->investigacion) {
            $componente = 'investigacion';
        }
        if ($this->ciudadania) {
            $componente = 'ciudadania';
        }
        if ($this->responsabilidad) {
            $componente = 'responsabilidad';
        }
        if ($this->experienciapre) {
            $componente = 'experienciapre';
        }
        return $componente;
    }

    public function ciclo()
    {
        return $this->hasOne(Ciclo::class, 'Ciclo', 'Ciclo');
    }

    /**
     * Retorna la escuela del curso
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'Escuela');
    }
    public function curricula()
    {
        return $this->belongsTo(Curricula::class, 'Curricula');
    }

    /**
     * Retorna el departamento del curso
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function departamento()
    {
        return $this->belongsTo(DepartamentoAcademico::class, 'DepartamentoAcademico');
    }

    /**
     * Retorna todos los requerimientos que se hicieron de este curso
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function requerimientos_materia()
    {
        return $this->hasMany(RequerimientoMateria::class, 'curso_id', 'id');
    }
    public function curso_semestre()
    {
        return $this->hasMany(CursoSemestre::class, 'curso_id', 'id');
    }


    public function getNombreAttribute($value)
    {
        return encode($value);
    }

    /**
     * Retorna los cursos programados
     *
     * @param $query
     * @return mixed
     */
    public function scopeProgramados($query, $semestre)
    {
        if (!is_string($semestre)) {
            $semestre = $semestre->Semestre;
        }
        return $query->select(
            'Curso.Nombre as nombre',
            'Curso.Curso as curso',
            'Curso.Escuela as escuela',
            'Curso.DepartamentoAcademico',
            'Curso.Ciclo as ciclo',
            'Curso.Curricula as curricula',
            'CursoProgramado.Seccion as seccion',
            'CursoProgramado.Semestre as semestre',
            'CursoProgramado.CursoProgramado',
            'CursoProgramado.TrabajadorTeoria',
            'CursoProgramado.Matriculado as matriculados',
            'Trabajador.NombreCompleto as nombre_trabajador'
        )
            ->join('CursoProgramado', function ($join) {
                $join->on('CursoProgramado.Escuela', '=', 'Curso.Escuela');
                $join->on('CursoProgramado.Curricula', '=', 'Curso.Curricula');
                $join->on('CursoProgramado.Curso', '=', 'Curso.Curso');
            })
            ->join('Trabajador', 'Trabajador.Trabajador', '=', 'CursoProgramado.TrabajadorTeoria')->where('CursoProgramado.Semestre', $semestre);
    }


    /**
     * Retorna los cursos activos según curricula
     *
     * @param $query
     * @return mixed
     */
    public function scopeActivos($query)
    {
        return $query
            ->join('Curricula', function ($join) {
                $join->on('Curricula.Escuela', '=', 'Curso.Escuela');
                $join->on('Curricula.Curricula', '=', 'Curso.Curricula');
            })->where('Curricula.Activo', '1');
    }

    public function scopeJoinRendimiento($query)
    {
        return $query->leftJoin('Rendimiento', function ($join) {
            $join->on('Rendimiento.Escuela', '=', 'Curso.Escuela');
            $join->on('Rendimiento.Curricula', '=', 'Curso.Curricula');
            $join->on('Rendimiento.Curso', '=', 'Curso.Curso');
        });
    }

    public function silabo()
    {
        return $this->hasOne(Silabo::class, 'curso', 'curso')
            ->where('escuela_id', $this->escuela)
            ->where('curricula', $this->curricula);
    }

    public function prerequisitos()
    {
        return $this->hasMany(PreRequisito::class, 'Curso', 'Curso')
            ->where('Curricula', $this->Curricula)
            ->where('Escuela', $this->Escuela);
    }

    public function capacidades()
    {
        return $this->hasMany(PlanCapacidad::class, 'curso_id', 'id');
    }
    public function problemas()
    {
        return $this->hasMany(PlanProblema::class, 'curso_id', 'id');
    }
    public function unidadescompetencias()
    {
        return $this->belongsTo(UnidadCompetencia::class, 'unidad_competencia_id', 'id');
    }
    public function unidad_competencia()
    {
        return $this->belongsTo(UnidadCompetencia::class, 'unidad_competencia_id', 'id');
    }
    public function observaciones_sumilla()
    {
        return $this->hasMany(ObservacionSumilla::class, 'curso_id', 'id');
    }
    public function area_formativa()
    {
        return $this->belongsTo(CursoAreaFormativa::class, 'curso_area_formativa_id', 'id');
    }
    public function evaluaciones_coherencia()
    {
        return $this->hasMany(EvaluacionCoherencia::class, 'curso_id', 'id');
    }
    public function evaluaciones_coherencia_genericas()
    {
        return $this->hasMany(EvaluacionCoherencia::class, 'curso_id', 'id')->where('competencia_type', 'App\Models\Sga\CompetenciaGenerica');
    }
    public function evaluaciones_coherencia_especificas()
    {
        return $this->hasMany(EvaluacionCoherencia::class, 'curso_id', 'id')->where('competencia_type', 'App\Models\Sga\CompetenciaEspecifica');
    }


    public function analisis_no_presencial()
    {
        return $this->hasMany(AnalisisNoPresencial::class, 'curso_id', 'id');
    }
    public function adaptaciones_no_presencial()
    {
        return $this->hasMany(AdaptacionNoPresencial::class, 'curso_id', 'id');
    }

    public function resultados()
    {
        $this->primaryKey = 'id';
        return $this->belongsToMany(Resultado::class, 'calidad.curso_resultado');
    }
}
