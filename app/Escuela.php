<?php

namespace App;

use App\Models\Alumno\Dni;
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

    public function facultad()
    {
        return $this->belongsTo(Facultad::class);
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

        return $this->hasMany(Curricula::class, 'Escuela', 'escuela_id')
            ->where('Vigente', '1')->where('antiguo', '0');
    }

    public function curriculas()
    {
        return $this->hasMany(Curricula::class, 'Escuela', 'escuela_id');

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
            ->select('Alumno')->distinct()->get()->count();
        // $alumnos = Alumno::whereIn('Alumno', $rendimientos->pluck('Alumno')->toArray())->get();

        return $rendimientos;
    }


    public function rendimientos_eliminados()
    {
        return $this->hasMany(RendimientoEliminado::class, 'Escuela', 'escuela_id');
    }
}
