<?php

namespace App;

use App\Models\Alumno\Dni;
use App\Models\Asistencia\ClaseReprogramada;
use App\Models\Sga\ConstanciaNoPresencial;
use App\Models\Sga\EscuelaCiclo;
use App\Models\Sga\Horario;
use App\Models\Sga\MinimoCicloAlumno;
use App\Models\Sga\PlanEstudio;
use App\Models\Sga\Proceso;
use App\Models\Sga\ValidacionCursoSemestre;
use DB;
use Illuminate\Database\Eloquent\Model;


class Escuela extends Model
{

    protected $casts = [
        'id' => 'string',
        'escuela_id' => 'string',
        'facultad_id' => 'string'
    ];

    protected $visible = [
        'id', 'nombre', 'facultad', 'escuela_id', 'curriculas', 'curriculas_activas', 'abreviatura'
    ];

    public function alumnos()
    {
        return $this->hasMany(Padron::class);
    }

    public function lista_alumnos()
    {
        return $this->hasMany(Alumno::class, 'Escuela', 'escuela_id');
    }

    public function facultad()
    {
        return $this->belongsTo(Facultad::class);
    }

    public function rendimientos()
    {
        return $this->hasMany(Rendimiento::class, 'Escuela', 'escuela_id');
    }

    public function silabos()
    {
        return $this->hasMany(Silabo::class);
    }

    /*
        public function getNombreAttribute($value)
        {
            return ucfirst(mb_strtolower($value, 'UTF-8'));
        }
    */
    public function users()
    {
        return $this->belongsToMany(\App\User::class);
    }

    public function dnis()
    {
        return $this->hasMany(Dni::class);
    }

    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }

    public function horario($semestre = null)
    {
        $semestre = $semestre ? $semestre : config('settings.semestre');
        $horario = $this->horarios()->where('semestre', $semestre)->first();

        if (!$horario) {
            $this->horarios()->create([
                'semestre' => $semestre,
                'validado' => false
            ]);
        }

        return $this->horario = $horario;
    }

    public function minimo_alumnos_por_ciclo()
    {
        return $this->hasMany(MinimoCicloAlumno::class);
    }


    public function procesos()
    {
        return $this->belongsToMany(Proceso::class, 'sga.escuela_proceso')->withPivot('permitido', 'semestre_id');
    }

    /**
     * Retorna los cursos por curricula de una escuela
     *
     * @param null $curricula
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cursos($curricula = null)
    {
        if (!$curricula) {
            return $this->hasMany(Curso::class, 'Escuela', 'escuela_id');
        }

        return $this->hasMany(Curso::class, 'Escuela', 'escuela_id')
            ->where('Curricula', $curricula);
    }

    /**
     * Retorna la curricula de la escuela
     *
     * @param null $vigente
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function curricula($vigente = null)
    {
        if (!$vigente) {
            return $this->hasMany(Curricula::class, 'Escuela', 'escuela_id');
        }

        return $this->hasOne(Curricula::class, 'Escuela', 'escuela_id')
            ->where('Vigente', '1')->where('antiguo', '0');
    }

    public function curriculas()
    {
        return $this->hasMany(Curricula::class, 'Escuela', 'escuela_id');
    }
    public function curriculas_activas()
    {
        return $this->hasMany(Curricula::class, 'Escuela', 'escuela_id')->where('Activo', 1)->orderBy('Curricula', 'Desc');
    }

    public function curricula_vigente()
    {
        return $this->hasOne(Curricula::class, 'Escuela', 'escuela_id')
            ->where('Vigente', '1')->where('antiguo', '0');
    }

    /*
     * Retorna los cursos programados (Teoria) en la secuela
     */
    public function cursos_programados()
    {
        return $this->hasMany(CursoProgramado::class, 'Escuela', 'escuela_id');
    }

    /*
     * Retorna los cursos programados (Practica) en la secuela
     */
    public function cursos_programados_grupo()
    {
        return $this->hasMany(CursoProgramadoGrupo::class, 'Escuela', 'escuela_id');
    }


    /**
     * Retorna los ciclos, por semestre, aperturados en una escuela.
     *
     * @param null $semestre
     * @return Escuela
     */
    public function getCiclosAttribute()
    {
        return $this->ciclos();
    }

    public function ciclos($semestre = null)
    {
        if ($semestre) {
            if (!is_string($semestre)) {
                $semestre = $semestre->Semestre;
            }
            return Ciclo::select('Ciclo.Escuela', 'Ciclo.Ciclo', 'Ciclo.Valor')->join('sga.escuela_ciclo', 'Ciclo.Valor', '=', 'sga.escuela_ciclo.ciclo')
                ->where('sga.escuela_ciclo.escuela_id', $this->id)->where('sga.escuela_ciclo.semestre', $semestre);

        }
        return Ciclo::join('sga.escuela_ciclo', 'Ciclo.Valor', '=', 'sga.escuela_ciclo.ciclo')
            ->where('sga.escuela_ciclo.escuela_id', $this->id);
    }

    public function ciclos_aperturados($semestre = null)
    {
        if ($semestre) {
            if (!is_string($semestre)) {
                $semestre = $semestre->Semestre;
            }
            return $this->hasMany(EscuelaCiclo::class)->where('semestre', $semestre);

        }
        return $this->hasMany(EscuelaCiclo::class);
    }

    /**
     * Retorna las supervisiones S04 realizadas a en la escuela
     */
    public function supervisiones_s04()
    {
        return $this->hasMany(Models\Supervision\S04::class);
    }


    public function getId()
    {
        return sprintf('%02d', $this->id);
    }

    public function numero_alumnos($semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings')->semestre;
        }
        $rendimientos = Rendimiento::where('Escuela', $this->escuela_id)
            ->where('Semestre', $semestre)
            ->where('TipoAprobado', 'M')
            ->select(DB::raw('COUNT(DISTINCT Alumno) as numero'))->distinct()->first()->numero;
        // $alumnos = Alumno::whereIn('Alumno', $rendimientos->pluck('Alumno')->toArray())->get();

        return $rendimientos;
    }


    public function rendimientos_eliminados()
    {
        return $this->hasMany(RendimientoEliminado::class, 'Escuela', 'escuela_id');
    }

    public function numero_alumnos_validados($semestre = null, $pago = true)
    {
        if (is_null($semestre)) {
            $semestre = config('settings')->semestre;
        }
        $numero = $this->lista_alumnos()->joinRendimiento()->select(DB::raw('COUNT(DISTINCT Rendimiento.Alumno) as numero'))
            ->where('Rendimiento.Semestre', $semestre)->distinct()->where('pago', $pago)->first();
        return $numero ? $numero->numero : 0;
    }

    public function reprogramaciones()
    {

        return $this->hasMany(ClaseReprogramada::class);
    }

    public function planes_estudio()
    {
        return $this->hasMany(PlanEstudio::class);
    }
    public function plan_estudio()
    {
        return $this->hasOne(PlanEstudio::class);
    }

    public function constancias_no_presenciales ()
    {
        return $this->hasMany(ConstanciaNoPresencial::class);
    }

    public function validaciones_curso_semestre ()
    {
        return $this->hasMany(ValidacionCursoSemestre::class);
    }
}
