<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Escuela;
use App\Models\Sga\EscuelaProceso;
use App\Models\Sga\Proceso;
use App\Rendimiento;
use App\Http\Requests\EscuelaRequest as Request;
use App\Http\Controllers\Controller;

class EscuelaProcesosController extends Controller
{
    public function toggle(Escuela $escuela, Request $request)
    {
        $this->validarEscuelaAsignada($escuela);

        $semestre = $request->get('semestre', config('settings.semestre'));
        $procesoId = (int) $request->get('proceso_id');
        $permitido = $request->get('permitido') == 1;

        Proceso::findOrFail($procesoId);

        $registro = EscuelaProceso::updateOrCreate(
            [
                'semestre_id' => $semestre,
                'escuela_id' => $escuela->id,
                'proceso_id' => $procesoId,
            ],
            ['permitido' => $permitido]
        );

        return response()->json([
            'ok' => true,
            'permitido' => (bool) $registro->permitido,
        ]);
    }

    public function toggleBloque(Request $request)
    {
        $semestre = $request->get('semestre', config('settings.semestre'));
        $procesoId = (int) $request->get('proceso_id');
        $permitido = $request->get('permitido') == 1;

        Proceso::findOrFail($procesoId);

        $escuelas = $this->escuelasVisibles($semestre);
        $actualizados = 0;

        foreach ($escuelas as $escuela) {
            EscuelaProceso::updateOrCreate(
                [
                    'semestre_id' => $semestre,
                    'escuela_id' => $escuela->id,
                    'proceso_id' => $procesoId,
                ],
                ['permitido' => $permitido]
            );
            $actualizados++;
        }

        return response()->json([
            'ok' => true,
            'actualizados' => $actualizados,
            'permitido' => $permitido,
        ]);
    }

    protected function validarEscuelaAsignada(Escuela $escuela)
    {
        if (!user()->escuelas()->where('id', $escuela->id)->exists()) {
            abort(403, 'No puede modificar procesos de otra escuela');
        }
    }

    protected function escuelasVisibles($semestre)
    {
        $escuelasConRendimiento = Rendimiento::where('Semestre', $semestre)
            ->distinct()
            ->pluck('Escuela');

        return Escuela::whereIn('escuela_id', $escuelasConRendimiento)
            ->whereIn('id', user()->escuelas()->pluck('id'))
            ->orderBy('nombre', 'Asc')
            ->get();
    }
}
