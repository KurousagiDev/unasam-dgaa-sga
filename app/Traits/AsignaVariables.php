<?php

namespace App\Traits;

use App\Models\Asistencia\Alumno;
use App\Models\Asistencia\Sesiones;
use App\Models\Sga\Duracion;
use App\Semestre;

trait AsignaVariables
{

    public function asignarVariable($nombre, $valor_por_defecto = 1, $request)
    {
        return $request->has($nombre) ? $request->get($nombre) : $valor_por_defecto;
    }


    public function inicializarSemestre($request = null)
    {
        if(is_null($request)){
            $request = request();
        }
        return $this->asignarVariable('semestre', config('settings.semestre'), $request);
    } 
     public function inicializarSemestreAdelantado($request = null)
    {
        if(is_null($request)){
            $request = request();
        }
        return $this->asignarVariable('semestre', config('settings.semestre_adelanto')?:config('settings.semestre'), $request);
    }

    public function inicializarSelectorEscuelas($semestre_inicial = '2016-1')
    {
        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $semestres = Semestre::where('Semestre', '>=', $semestre_inicial)->orderBy('Semestre', 'Desc')->get();

        return [$escuelas, $semestres];
    }

    public function inicializarSelectorDepartamentos($semestre_inicial = '2016-1')
    {
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $semestres = $this->listarSemestres($semestre_inicial);

        return [$departamentos, $semestres];
    }

    public function listarSemestres($semestre_inicial = '2016-1')
    {
        $semestres = Semestre::where('Semestre', '>=', $semestre_inicial)->orderBy('Semestre', 'Desc')->get();

        return $semestres;
    }   
    
    public function inicializarSede($request)
    {
        return $this->asignarVariable('sede', '01', $request);
    }

    public function recolectarParametros($request)
    {
        return [$this->inicializarSemestre($request), $this->inicializarSede($request)];
    }

    public function convierteConsultaAObjeto($collection)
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
                if ($this->endsWith($key, '_float')) {
                    array_set($array, substr($key, 0, (strlen($key) - 6)), number_format((float)$value, 2));
                    continue;
                }
                if ($this->endsWith($key, '_double')) {
                    array_set($array, substr($key, 0, (strlen($key) - 7)), (float)$value);
                    continue;
                }
                if ($this->endsWith($key, '_noencode')) {
                    array_set($array, substr($key, 0, (strlen($key) - 9)), $value);
                    continue;
                }  
                if ($this->endsWith($key, '_date')) {
                    array_set($array, substr($key, 0, (strlen($key) - 5)), \Carbon\Carbon::parse($value)->format('d/m/Y'));
                    continue;
                }
                if ($this->endsWith($key, '_datetime')) {
                    array_set($array, substr($key, 0, (strlen($key) - 9)), \Carbon\Carbon::parse($value)->format('d/m/Y h:i A'));
                    continue;
                }
                if ($this->endsWith($key, '_datetimeu')) {
                    array_set($array, substr($key, 0, (strlen($key) - 10)), \Carbon\Carbon::parse($value));
                    continue;
                }
                if ($this->endsWith($key, '_money')) {
                    array_set($array, substr($key, 0, (strlen($key) - 6)), 'S/. ' . sprintf('%0.2f', $value));
                    continue;
                }
                if ($key == 'id') {
                    array_set($array, $key, (int)$value);
                    continue;
                }
                $valor = encode($value);
                array_set($array, $key, $valor);
            }
            $items->push($this->arrayToObject($array));
        }
        return $items;
    }

    private function arrayToObject($array)
    {
        if (!is_array($array)) {
            return $array;
        }
        
        $obj = new \stdClass();
        foreach ($array as $key => $value) {
            $obj->{$key} = is_array($value) ? $this->arrayToObject($value) : $value;
        }
        return $obj;
    }

    public function convierteModeloAObjeto($collection)
    {
        if (is_null($collection) /*|| $collection->isEmpty()*/) {
            return collect(['id' => 0]);
        }
        $collection = (array)collect(array_dot($collection));

        $items = collect([]);
        foreach ($collection as $key2 => $campo) {
            $array = [];
            foreach ($campo as $key => $value) {
                if (is_array($value)) {
                    if (is_array(collect($value)->first())) {
                        array_set($array, $key, $this->convierteModelosAObjeto(collect($value)));
                        continue;
                    }
                    array_set($array, $key, $this->convierteModeloAObjeto(collect($value)));
                    continue;
                }
                if ($key === 'id') {
                    array_set($array, $key, (int)$value);
                    continue;
                }
                if (is_int($value)) {
                    array_set($array, $key, (int)$value);
                    continue;
                }
                if ($this->endsWith($key, '_id')) {
                    array_set($array, $key, (int)$value);
                    continue;
                }
                if ($this->endsWith($key, '_int')) {
                    array_set($array, substr($key, 0, (strlen($key) - 4)), (int)$value);
                    continue;
                }
                if ($this->endsWith($key, '_boolean')) {
                    $valor = $value == 1;
                    array_set($array, substr($key, 0, (strlen($key) - 8)), $valor);
                    continue;
                }
                if ($this->endsWith($key, '_int')) {
                    array_set($array, substr($key, 0, (strlen($key) - 4)), (int)$value);
                    continue;
                }
                $valor = encode($value);
                array_set($array, $key, $valor);
            }
            $items->push($array);
        }
        $items = $items->first();

        return collect(json_decode(json_encode($items)));
    }

    public function convierteModelosAObjeto($collection)
    {
        if (is_null($collection)) {
            return $collection;
        }

        $collection = $collection->toArray();
        $items = collect([]);
        foreach ($collection as $key => $campo) {
            $array = [];
            foreach ($campo as $key => $value) {
                if (is_array($value)) {
                    if ($value === []) {
                        array_set($array, $key, collect($value));
                        continue;
                    }
                    if (is_array(collect($value)->first())) {
                        array_set($array, $key, $this->convierteModelosAObjeto(collect($value)));
                        continue;
                    }
                    array_set($array, $key, $this->convierteModeloAObjeto(collect($value)));
                    continue;
                }
                if ($key === 'id') {
                    array_set($array, $key, (int)$value);
                    continue;
                }
                if ($this->endsWith($key, '_boolean')) {
                    $valor = $value == 1;
                    array_set($array, substr($key, 0, (strlen($key) - 8)), $valor);
                    continue;
                }
                if ($this->endsWith($key, '_int')) {
                    array_set($array, substr($key, 0, (strlen($key) - 4)), (int)$value);
                    continue;
                }
                if (is_bool($value)) {
                    array_set($array, $key, $value);
                    continue;
                }
                if ($this->endsWith($key, '_noencode')) {
                    array_set($array, substr($key, 0, (strlen($key) - 9)), $value);
                    continue;
                }
                $valor = encode($value);
                array_set($array, $key, $valor);
            }
            $items->push($array);
        }

        return collect(json_decode(json_encode($items)));
    }

    public function convierteConsultaAObjetoSinUTF($collection)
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

    public function codificaUtf($collection)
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
                $valor = encode($value);
                array_set($array, $key, $valor);
            }
            $items->push($array);
        }
        return collect(json_decode(json_encode($items)));
    }

    public function endsWith($haystack, $needle)
    {
        $length = strlen($needle);
        if ($length == 0) {
            return true;
        }

        return (substr($haystack, -$length) === $needle);
    }

    /**
     * Marca cada curso con tiene_sesiones según asistencia.sesiones (morph + semestre).
     */
    public function marcarCursosConSesiones($cursos, $semestre)
    {
        $cursos = collect($cursos);
        $ids = $cursos->pluck('curso_programado_id')->unique()->filter()->values()->all();

        $existentes = [];
        if (!empty($ids)) {
            $sesiones = Sesiones::where('semestre', $semestre)
                ->whereIn('curso_programado_id', $ids)
                ->get(['curso_programado_id', 'curso_programado_type']);

            foreach ($sesiones as $sesion) {
                $existentes[$sesion->curso_programado_id . '|' . $sesion->curso_programado_type] = true;
            }
        }

        return $cursos->map(function ($curso) use ($existentes) {
            $key = $curso->curso_programado_id . '|' . $curso->curso_programado_type;
            $curso->tiene_sesiones = isset($existentes[$key]);
            return $curso;
        });
    }

    public function fechaInicioDuracion($semestre)
    {
        $fecha = Duracion::where('semestre', $semestre)->value('fecha_inicio');
        if (!$fecha) {
            return null;
        }
        return $fecha instanceof \Carbon\Carbon ? $fecha->format('Y-m-d') : substr((string) $fecha, 0, 10);
    }
}