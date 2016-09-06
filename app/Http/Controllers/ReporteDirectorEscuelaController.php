<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

use App\Http\Requests;

class ReporteDirectorEscuelaController extends Controller
{
    public function mismoDocente (Request $request)
    {
        if ($request->wantsJson() || $request->ajax()) {
          //  $veces = $request->has('veces') ? $request->get('veces') : 3;
            $escuela = $request->has('escuela') ? $request->get('escuela') : '25';

            $alumnos = $this->getAlumnosVeces($escuela);

            array_map(function ($alumno) {
                $alumno->nombres = utf8_encode($alumno->nombres);
                $alumno->curso = utf8_encode($alumno->curso);
                $alumno->docente = utf8_encode($alumno->docente);
                return $alumno;
            }, $alumnos);

            return response([
                'alumnos' => $alumnos
            ], 200);
        }
        return view('pages.reportes.mismodocente')->withEscuelas(user()->escuelas);
    }

    /**
     * Devuela la lista de alumnos que desaprobaron cursos un número de veces
     *
     * @param $escuela
     * @param $veces
     * @return mixed
     */
    private function getAlumnosVeces($escuela)
    {
        return DB::connection('sqlsrv')->select('EXEC kw_alumnos_mismo_docente_20162 ?', [sprintf('%02d', $escuela)]);
    }
}
