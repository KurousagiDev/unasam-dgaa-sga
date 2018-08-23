<?php

namespace App\Models\Sga\Prematricula;

use Illuminate\Database\Eloquent\Model;

class DetallePrematricula extends Model
{
    protected $table = 'sga.prematricula_detalles';
    protected $primaryKey = 'Rendimiento';

    protected $connection = 'sqlsrv';


    /**
     * Joins
     */

    /**
     * Inner Join a CursoProgramado.
     *
     * @param $query
     * @param Alumno $alumno
     * @param Semestre $semestre
     * @return mixed
     */
    public function scopeJoinCursoProgramado($query)
    {
        return $query->join('CursoProgramado', function ($join) {
            $join->on('CursoProgramado.Escuela', '=', 'Rendimiento_PreMatricula.Escuela');
            $join->on('CursoProgramado.Curricula', '=', 'Rendimiento_PreMatricula.Curricula');
            $join->on('CursoProgramado.Curso', '=', 'Rendimiento_PreMatricula.Curso');
            $join->on('CursoProgramado.Semestre', '=', 'Rendimiento_PreMatricula.Semestre');
            $join->on('CursoProgramado.Seccion', '=', "Rendimiento_PreMatricula.Seccion");
            $join->on('CursoProgramado.Sede', '=', "Rendimiento_PreMatricula.Sede");
        });
    }
}
