<?php

namespace App\Models\Evaluacion;


use App\Models\Evaluacion\NecesidadCapacitacion\Curso;
use App\Models\Evaluacion\NecesidadCapacitacion\Funcion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NecesidadCapacitacion extends Model
{
    use SoftDeletes;
    protected $connection = 'sqlsrv';
    protected $table = 'evaluaciones.necesidades_capacitacion';

    protected $fillable = [
        'conocimiento', 'calidad', 'motivacion', 'orientacion', 'establecimiento', 'trabajo', 'pensamiento', 'personas',
        'decisiones', 'responsabilidades', 'comentarios', 'usuario_id', 'usuario_type'
    ];

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    protected $casts = [
        'conocimiento' => 'integer',
        'calidad' => 'integer',
        'motivacion' => 'integer',
        'orientacion' => 'integer',
        'establecimiento' => 'integer',
        'trabajo' => 'integer',
        'pensamiento' => 'integer',
        'personas' => 'integer',
        'decisiones' => 'integer',
        'responsabilidades' => 'integer'
    ];

    public function cursos()
    {
        return $this->hasMany(Curso::class, 'necesidad_id');
    }

    public function funciones()
    {
        return $this->hasMany(Funcion::class, 'necesidad_id');
    }

    public function usuario()
    {
        return $this->morphTo();
    }
}
