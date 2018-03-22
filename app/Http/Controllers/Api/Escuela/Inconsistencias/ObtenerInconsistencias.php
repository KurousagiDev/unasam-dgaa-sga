<?php

namespace App\Http\Controllers\Api\Escuela\Inconsistencias;

use DB;

class ObtenerInconsistencias
{
    public function horariosPorTurno($escuela, $semestre, $seccion)
    {
        $horarios_par_impar = collect(DB::connection('sqlsrv')
            ->select('EXEC sga.kw_inconsistencias_escuela_turno_par_impar ?,?,?', [$semestre, $escuela, $seccion]));

        $horarios_par_impar->map(function ($horario) {
            $horario->curso = utf8_encode($horario->curso);
            $horario->docente = utf8_encode($horario->docente);
            $horario->tipos = collect(explode(',', $horario->tipo_hora));
            $horario->tipos->transform(function ($hora) {
                return $hora = trim($hora) == 'T' ? 'Teoría' : 'Práctica';
            });
            $horario->tipos = implode(' y ', $horario->tipos->toArray());
            return $horario;
        });

        $horarios_ciclos_pares = $horarios_par_impar->filter(function ($horario) {
            return $horario->valor % 2 == 0;
        })->groupBy('valor');
        $horarios_ciclos_impares = $horarios_par_impar->filter(function ($horario) {
            return $horario->valor % 2 != 0;
        })->groupBy('valor');


        return [$horarios_ciclos_pares, $horarios_ciclos_impares];
    }
}