<?php

namespace App\Traits;


use App\Semestre;

trait AsignaVariables
{

    private function asignarVariable($nombre, $valor_por_defecto = 1, $request)
    {
        return $request->has($nombre) ? $request->get($nombre) : $valor_por_defecto;
    }


    private function inicializarSemestre($request)
    {
        return $this->asignarVariable('semestre', config('settings.semestre'), $request);
    }

    private function inicializarSelectorEscuelas($semestre_inicial = '2016-1')
    {
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $semestres = Semestre::where('Semestre', '>=', $semestre_inicial)->orderBy('Semestre', 'Desc')->get();

        return [$escuelas, $semestres];
    }

    private function listarSemestres($semestre_inicial = '2016-1')
    {
        $semestres = Semestre::where('Semestre', '>=', $semestre_inicial)->orderBy('Semestre', 'Desc')->get();

        return $semestres;
    }

    private function inicializarSede($request)
    {
        return $this->asignarVariable('sede', '01', $request);
    }

    private function recolectarParametros($request)
    {
        return [$this->inicializarSemestre($request), $this->inicializarSede($request)];
    }

    private function convierteConsultaAObjeto($collection)
    {
        $items = collect([]);
        foreach ($collection as $key => $campo) {
            $array = [];
            foreach ($campo as $key => $value) {
                if ($this->endsWith($key, '_boolean')) {
                    $valor = $value == 1;
                    array_set($array, substr($key, 0, (strlen($key) - 8)), $valor);
                    continue;
                }
                if ($this->endsWith($key, '_int')) {
                    array_set($array, substr($key, 0, (strlen($key) - 4)), (int)$value);
                    continue;
                }
                $valor = utf8_encode($value);
                array_set($array, $key, $valor);
            }
            $items->push($array);
        }
        return collect(json_decode(json_encode($items)));
    }

    private function convierteConsultaAObjetoSinUTF($collection)
    {

        $items = collect([]);
        foreach ($collection as $key => $campo) {
            $array = [];
            foreach ($campo as $key => $value) {
                if ($this->endsWith($key, '_boolean')) {
                    $valor = $value == 1;
                    array_set($array, substr($key, 0, (strlen($key) - 8)), $valor);
                    continue;
                }
                $valor = $value;
                array_set($array, $key, $valor);
            }
            $items->push($array);
        }

        return collect(json_decode(json_encode($items)));
    }

    private function codificaUtf($collection)
    {
        $items = collect([]);
        foreach ($collection as $key => $campo) {
            $array = [];
            foreach ($campo as $key => $value) {
                if ($this->endsWith($key, '_boolean')) {
                    $valor = $value == 1;
                    array_set($array, substr($key, 0, (strlen($key) - 8)), $valor);
                    continue;
                }
                $valor = utf8_encode($value);
                array_set($array, $key, $valor);
            }
            $items->push($array);
        }
        return collect(json_decode(json_encode($items)));
    }

    private function endsWith($haystack, $needle)
    {
        $length = strlen($needle);
        if ($length == 0) {
            return true;
        }

        return (substr($haystack, -$length) === $needle);
    }
}