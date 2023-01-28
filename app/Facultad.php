<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Facultad extends Model
{
    protected $table = 'facultades';
    protected $casts = [
        'id' => 'string'
    ];
    protected $fillable = [
        'nombre', 'abreviatura', 'activo', 'id'
    ];

    protected $appends = ['codigo'];
    public function getCodigoAttribute()
    {
        return sprintf('%02d', $this->id);
    }
    public function escuelas()
    {
        return $this->hasMany(Escuela::class);
    }

    public function departamentos()
    {
        return $this->hasMany(DepartamentoAcademico::class);
    }


    public function numero_alumnos($semestre = null)
    {
        if (is_null($semestre)) {
            $semestre = config('settings')->semestre;
        }
        $rendimientos = Rendimiento::whereIn('Escuela', $this->escuelas()->pluck('escuela_id')->toArray())
            ->where('Semestre', $semestre)
            ->where('TipoAprobado', 'M')
            ->select('Alumno')->distinct()->get()->count();
        // $alumnos = Alumno::whereIn('Alumno', $rendimientos->pluck('Alumno')->toArray())->get();

        return $rendimientos;
    }
}
