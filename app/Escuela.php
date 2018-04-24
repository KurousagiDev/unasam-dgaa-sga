<?php

namespace App;

use App\Models\Alumno\Dni;
use App\Models\Sga\Horario;
use App\Models\Sga\MinimoCicloAlumno;
use DB;
use Illuminate\Database\Eloquent\Model;


class Escuela extends Model
{

    protected $casts = [
        'id' => 'string',
        'facultad_id' => 'string'
    ];

    protected $visible = [
        'id', 'nombre', 'facultad', 'escuela_id', 'curriculas', 'abreviatura'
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

    public function getNombreAttribute($value)
    {
        return ucfirst(mb_strtolower($value, 'UTF-8'));
    }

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

    /**
     * Retorna los cursos por curricula de una escuela
     *
     * @param null $curricula
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cursos($curricula = null)
    {
        if (!$curricula) {
            return $this->hasMany(Curso::class, 'Escuela');
        }

        return $this->hasMany(Curso::class, 'Escuela')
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
        return $this->lista_alumnos()->joinRendimiento()->select(DB::raw('COUNT(DISTINCT Rendimiento.Alumno) as numero'))
            ->where('Rendimiento.Semestre', $semestre)->distinct()->where('pago', $pago)->first()->numero;
    }
}
