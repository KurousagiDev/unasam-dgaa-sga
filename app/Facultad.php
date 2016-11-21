<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Facultad extends Model
{
    protected $table = 'facultades';
    protected $casts = [
        'id' => 'string'
    ];

    public function escuelas()
    {
        return $this->hasMany(Escuela::class);
    }


    public function numero_alumnos()
    {
        $rendimientos = Rendimiento::whereIn('Escuela', $this->escuelas()->pluck('escuela_id')->toArray())
            ->where('Semestre', config('settings')->semestre)
            ->select('Alumno')->distinct()->get()->count();
        // $alumnos = Alumno::whereIn('Alumno', $rendimientos->pluck('Alumno')->toArray())->get();

        return $rendimientos;
    }
}
