<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Acta extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'curso_programado_id', 'semestre', 'aprobado', 'codigo', 'usuario_aprueba', 'correcto'
    ];
    protected $casts = [
        'aprobado' => 'boolean'
    ];

    public function cursoprogramado()
    {
        return $this->belongsTo(\App\CursoProgramado::class, 'curso_programado_id', 'CursoProgramado');
    }

    public function detalles()
    {
        return $this->hasMany(ActaDetalle::class);
    }
}
