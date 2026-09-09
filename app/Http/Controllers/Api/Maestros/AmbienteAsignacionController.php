<?php

namespace App\Http\Controllers\Api\Maestros;

use App\Escuela;
use App\Http\Controllers\Controller;
use App\Models\Maestros\Ambiente;
use App\Models\Maestros\AmbienteSemestre;
use Illuminate\Http\Request;

class AmbienteAsignacionController extends Controller
{
    const SEDE = '01';

    public function porAmbiente(Request $request)
    {
        $semestre = $request->get('semestre', config('settings.semestre'));
        $tipoHorario = $request->get('tipo_horario', '01');
        $ambiente = trim($request->get('ambiente'));
        $sede = self::SEDE;

        if (!$ambiente) {
            return response(['items' => []]);
        }

        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $asignados = AmbienteSemestre::where('Sede', $sede)
            ->where('Ambiente', $ambiente)
            ->where('Semestre', $semestre)
            ->where('TipoHorario', $tipoHorario)
            ->whereIn('Escuela', $escuelas->pluck('escuela_id'))
            ->pluck('Escuela')
            ->all();

        $items = $escuelas->map(function ($escuela) use ($asignados) {
            return [
                'id' => $escuela->id,
                'escuela_id' => $escuela->escuela_id,
                'nombre' => $escuela->nombre,
                'abreviatura' => $escuela->abreviatura,
                'asignado' => in_array($escuela->escuela_id, $asignados),
            ];
        });

        return response(['items' => $items]);
    }

    public function porEscuela(Request $request)
    {
        $semestre = $request->get('semestre', config('settings.semestre'));
        $tipoHorario = $request->get('tipo_horario', '01');
        $escuelaId = $request->get('escuela_id');
        $sede = self::SEDE;

        $escuela = user()->escuelas()->where('id', $escuelaId)->first();

        if (!$escuela) {
            abort(403, 'No puede consultar otra escuela');
        }

        $ambientes = Ambiente::where('Activo', 1)->orderBy('Ambiente')->get();
        $asignados = AmbienteSemestre::where('Sede', $sede)
            ->where('Semestre', $semestre)
            ->where('TipoHorario', $tipoHorario)
            ->where('Escuela', $escuela->escuela_id)
            ->pluck('Ambiente')
            ->all();

        $items = $ambientes->map(function ($ambiente) use ($asignados, $sede) {
            return [
                'sede' => trim($ambiente->Sede),
                'ambiente' => trim($ambiente->Ambiente),
                'descripcion' => $ambiente->Descripcion,
                'capacidad' => $ambiente->Capacidad,
                'asignado' => in_array($ambiente->Ambiente, $asignados),
            ];
        });

        return response(['items' => $items, 'escuela' => $escuela]);
    }

    public function toggle(Request $request)
    {
        $semestre = $request->get('semestre', config('settings.semestre'));
        $tipoHorario = $request->get('tipo_horario', '01');
        $ambiente = trim($request->get('ambiente'));
        $sede = self::SEDE;
        $asignado = $request->get('asignado') == 1;

        $escuela = Escuela::find($request->get('escuela_id'));
        if (!$escuela || !user()->escuelas()->where('id', $escuela->id)->exists()) {
            abort(403, 'No puede modificar otra escuela');
        }

        if ($asignado) {
            AmbienteSemestre::firstOrCreate([
                'Sede' => $sede,
                'Ambiente' => $ambiente,
                'Semestre' => $semestre,
                'Escuela' => $escuela->escuela_id,
                'TipoHorario' => $tipoHorario,
            ], [
                'Ciclo' => null,
            ]);
        } else {
            AmbienteSemestre::eliminarPorClave($sede, $ambiente, $semestre, $escuela->escuela_id, $tipoHorario);
        }

        return response(['ok' => true, 'asignado' => $asignado]);
    }
}
