<?php

namespace App\Http\Traits\Bienestar;

use App\Alumno;
use App\Ficha;

trait CalculaFichaSocioeconomica
{
    private function puntajeProcedencia(Ficha $ficha)
    {
        if ($ficha->datos_generales->distrito_id == 19) {
            return 14;
        }
        if ($ficha->datos_generales->departamento_id != 2) {
            return 16;
        }
        if ($ficha->datos_generales->distrito->tipo == 'Lejano') {
            return 20;
        }

        return 18;

    }

    private function puntajeCargaFamiliar(Ficha $ficha)
    {
        $hermanos = $ficha->datos_generales->hermanos_dependientes;

        if ($hermanos >= 5) {
            return 20;
        }
        if ($hermanos >= 3) {
            return 18;
        }
        return 16;

    }

    private function puntajeOrfandad(Ficha $ficha)
    {
        switch ($ficha->situacion_orfandad) {
            case 1:
                return 20;
                break;
            case 2:
                return 18;
                break;
            case 3:
                return 16;
                break;
            case 4:
                return 14;
                break;
            default:
                return 14;
        }
    }

    private function puntajeSituacionEconomica(Ficha $ficha)
    {
        $ingreso = $ficha->dependencia_economica->sum('ingreso');

        if ($ingreso <= 500) {
            return 20;
        }
        if ($ingreso <= 700) {
            return 18;
        }
        if ($ingreso <= 900) {
            return 16;
        }
        if ($ingreso <= 1100) {
            return 14;
        }
        return 12;
    }

    private function puntajeDependenciaEconomica(Ficha $ficha)
    {
        $dependencia = $ficha->dependencia_economica->count();
        $familiares = $ficha->dependencia_economica->whereIn('parentesco', ['Padre', 'Madre'])->count();

        if($ficha->situacion_economica){
        if ($dependencia == 0 && $ficha->situacion_economica->trabajo_estable) {
            return 12;
        }
        if ($dependencia == 0 && $ficha->situacion_economica->trabajo_eventual) {
            return 20;
        }}
        if ($dependencia != 0 && $familiares == 0) {
            return 18;
        }
        if ($dependencia != 0 && $familiares == 1) {
            return 16;
        }
        if ($dependencia != 0 && $familiares == 2) {
            return 14;
        }
        return 12;

    }

    private function puntajePension(Ficha $ficha)
    {
        $pension = $ficha->situacion_economica?$ficha->situacion_economica->pension:0;

        if ($pension <= 100) {
            return 20;
        }
        if ($pension <= 150) {
            return 18;
        }
        if ($pension <= 200) {
            return 16;
        }
        if ($pension <= 250) {
            return 14;
        }
        return 12;
    }

    private function puntajeVivienda(Ficha $ficha)
    {
        $vivienda = $ficha->situacion_vivienda?$ficha->situacion_vivienda->lugar_vivienda:'Alquilada';
        if ($vivienda == 'Alquilada') {
            return 20;
        }
        if ($vivienda == 'Amigos') {
            return 18;
        }
        if ($vivienda == 'Parientes') {
            return 16;
        }
        return 14;
    }

    private function puntajeMatriculados($value)
    {
        if ($value >= 19) {
            return 20;
        }
        if ($value >= 16) {
            return 18;
        }
        return 16;
    }

    private function puntajeAprobados($value)
    {
        if ($value >= 20) {
            return 20;
        }
        if ($value >= 16) {
            return 18;
        }
        return 16;
    }

    public function obtenerClase($puntaje, Alumno $alumno)
    {
        if ($alumno->esCachimbo()) {
            if ($puntaje < 99) {
                return 'A';
            }
            if ($puntaje < 123) {
                return 'B';
            }
            return 'C';
        }

        if ($puntaje < 144) {
            return 'A';
        }
        if ($puntaje < 164) {
            return 'B';
        }
        return 'C';

    }
}