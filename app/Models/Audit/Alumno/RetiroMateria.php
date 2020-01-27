<?php

namespace App\Models\Audit\Alumno;

use App\RendimientoEliminado;
use Illuminate\Database\Eloquent\Model;

class RetiroMateria extends Model
{
    protected $table = 'audit.alumno_retiro_materias';
    protected $connection = 'sqlsrv';

    protected $fillable = ['alumno_id', 'retirador_id', 'retirador_type', 'semestre', 'rendimiento_eliminado_id', 'motivo'];


    public function rendimiento()
    {
        return $this->belongsTo(RendimientoEliminado::class, 'rendimiento_eliminado_id', 'id');
    }
}
