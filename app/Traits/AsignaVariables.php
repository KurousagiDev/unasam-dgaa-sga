<?php

namespace App\Traits;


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

    private function inicializarSede($request)
    {
        return $this->asignarVariable('sede', '01', $request);
    }

    private function recolectarParametros($request)
    {
        return [$this->inicializarSemestre($request), $this->inicializarSede($request)];
    }

}