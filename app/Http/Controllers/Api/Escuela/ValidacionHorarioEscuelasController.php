<?php

namespace App\Http\Controllers\Api\Escuela;

use App\CargaLectiva;
use App\Escuela;
use App\Models\Sga\Horario;
use Carbon\Carbon;
use App\Http\Requests\EscuelaRequest as Request;
use App\Http\Controllers\Controller;

class ValidacionHorarioEscuelasController extends Controller
{
    public function validar(Escuela $escuela, Request $request)
    {
        $semestre = $request->get('semestre', config('settings.semestre'));

        $horario = $escuela->horarios()->where('semestre', $semestre)->first();

        $datos = [
            'validado' => true,
            'validador_id' => user()->getId(),
            'validador_type' => get_class(user()),
            'fecha_validacion' => Carbon::now(),
        ];

        if (!$horario) {
            $escuela->horarios()->create(array_merge($datos, ['semestre' => $semestre]));
        } else {
            $horario->update($datos);
        }

        CargaLectiva::where('Semestre', $semestre)->where('Escuela', $escuela->escuela_id)->update([
            'modificable' => 0
        ]);

        return redirect()->route('escuelas.validacion_horario.index', ['semestre' => $semestre]);
    }

    public function destroy(Escuela $escuela, $horario, Request $request)
    {
        $horario = Horario::findOrFail($horario);
        $semestre = $horario->semestre;

        if ($horario->escuela_id != $escuela->id) {
            abort(403, 'No puede modificar otro horario');
        }

        CargaLectiva::where('Semestre', $horario->semestre)->where('Escuela', $escuela->escuela_id)->update([
            'modificable' => 1
        ]);

        $horario->delete();

        return redirect()->route('escuelas.validacion_horario.index', ['semestre' => $semestre]);
    }
}
