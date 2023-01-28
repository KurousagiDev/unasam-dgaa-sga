<?php

namespace App\Http\Controllers\Api\Alumno;

use App\Alumno;
use Illuminate\Http\Request;

use App\Http\Requests;
use DB;
use App\Http\Controllers\Controller;

class CurriculaController extends Controller
{
    public function actualizarCurricula(Alumno $alumno)
    {
        if (!user()->administrador()) {
            abort(403);
        }
        $curricula_vigente = $alumno->escuela->curriculas()->where('Vigente', 1)->first();

        if ($curricula_vigente) {
            $alumno->update([
                'Curricula' => $curricula_vigente->Curricula
            ]);
            DB::connection('sqlsrv')->query('EXEC spIT_CAConvalidarEquivalenciaGrupo ?,?,?', [
                $alumno->alumno, $alumno->Escuela, $alumno->Curricula
            ]);
            return response([
                'mensaje' => 'Completado'
            ], 200);
        }

        return response([
            'mensaje' => 'No se encontró currículo vigente'
        ], 403);
    }
}
