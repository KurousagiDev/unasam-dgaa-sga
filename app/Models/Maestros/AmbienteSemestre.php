<?php

namespace App\Models\Maestros;

use Illuminate\Database\Eloquent\Model;

class AmbienteSemestre extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'AmbienteSemestre';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'Sede',
        'Ambiente',
        'Semestre',
        'Escuela',
        'TipoHorario',
        'Ciclo',
    ];

    protected $casts = [
        'Ambiente' => 'string',
    ];

    public function scopePorClave($query, $sede, $ambiente, $semestre, $escuela, $tipoHorario)
    {
        return $query
            ->where('Sede', $sede)
            ->where('Ambiente', $ambiente)
            ->where('Semestre', $semestre)
            ->where('Escuela', $escuela)
            ->where('TipoHorario', $tipoHorario);
    }

    public static function findPorClave($sede, $ambiente, $semestre, $escuela, $tipoHorario)
    {
        return static::porClave($sede, $ambiente, $semestre, $escuela, $tipoHorario)->first();
    }

    public static function eliminarPorClave($sede, $ambiente, $semestre, $escuela, $tipoHorario)
    {
        return static::porClave($sede, $ambiente, $semestre, $escuela, $tipoHorario)->delete();
    }

    public function ambienteRelacion()
    {
        return $this->belongsTo(Ambiente::class, 'Ambiente', 'Ambiente')
            ->where('Ambiente.Sede', $this->Sede);
    }

    public function tipoHorario()
    {
        return $this->belongsTo(TipoHorario::class, 'TipoHorario', 'TipoHorario');
    }
}
