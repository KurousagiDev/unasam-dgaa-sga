<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Escuela;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrediccionPrematriculaController extends Controller
{
    public function index(Request $request)
    {
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();
        $semestre = $this->inicializarSemestre($request);

        $escuelaId = $request->has('escuela') ? $request->get('escuela') : $escuelas->first()->id;
        $escuela = Escuela::findOrFail($escuelaId);

        if (!user()->escuelas->contains('id', $escuela->id)) {
            abort(403);
        }


        $datos = DB::connection('sqlsrv')->select('EXEC sga.usako_prediccion_docentes_semestre_ejecutar ?', [$semestre]);
        $datos = $this->convierteConsultaAObjeto($datos);

        $columnasSemestre = [];
        $factorPerfil = 1;
        $perfil = $request->get('perfil', 'realista');
        $factores = ['pesimista' => 1.01, 'realista' => 1, 'conservador' => 0.96];
        if (isset($factores[$perfil])) {
            $factorPerfil = $factores[$perfil];
        }

        if (!$datos->isEmpty()) {
            $fijos = ['departamento_id', 'departamento'];
            $columnasSemestre = array_diff(array_keys(get_object_vars($datos->first())), $fijos);
            $columnasSemestre = array_values($columnasSemestre);
        }

        return view('app.escuela.prediccion_prematricula.index', compact('escuelas', 'semestres', 'escuela', 'semestre', 'datos', 'columnasSemestre', 'perfil', 'factorPerfil'));
    }
}
