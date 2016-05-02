<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Formula extends Model
{
    protected $fillable = [
        'curso_programado_id', 'variable', 'peso', 'descripcion', 'tipo', 'variable_id'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public function cursoprogramado()
    {
        return $this->belongsTo(\App\CursoProgramado::class, 'curso_programado_id', 'CursoProgramado');
    }

    public function notas()
    {
        return $this->hasMany(\App\Nota::class);
    }
}
