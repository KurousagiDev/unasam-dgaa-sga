<?php

namespace Evaluacion\Http\Controllers;

use Carbon\Carbon;
use App\Departamento;
use App\Http\Requests;

use Evaluacion\Models\OpinionSgaDocente;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Evaluacion\Models\OpinionSgaAlumno;

class OpinionSatisfaccionSGAController extends Controller
{
    public function create()
    {

        if (guard() != 'alumno'){
            abort(403);
        }
        
        $opinion = OpinionSgaAlumno::where('alumno_id', user()->getId())->first();
        if (!$opinion) {
            $opinion = new OpinionSgaAlumno();
        }

        return view('addons.evaluaciones.opinion_sga_alumnos.create', compact('opinion'));
    }

    public function store(Request $request)
    {
        if (guard() != 'alumno'){
            abort(403);
        }

        $this->validate($request, [
            '6_frecuencia' => 'required',
            '6_2_a' => 'required',
            '6_2_b' => 'required',
            '6_2_c' => 'required',
            '6_2_d' => 'required',
            '6_2_e' => 'required',
            '7_a' => 'required',
            '7_b' => 'required',
            '7_c' => 'required',
            '7_d' => 'required',
            '7_e' => 'required',
            '7_f' => 'required',
            '7_g' => 'required',
        ]);

        $data = $request->all();

        $data['alumno_id'] = user()->getId();
        $data['semestre'] = config('settings.semestre');

        OpinionSgaAlumno::where('alumno_id', user()->getId())->delete();
        OpinionSgaAlumno::create($data);

        user()->update([
            'FechaNacimiento' => $request->fecha_nacimiento
        ]);

        return back();
    }

    public function docentesCreate()
    {

        if (guard() != 'docente'){
            abort(403);
        }

        $opinion = OpinionSgaDocente::where('trabajador_id', user()->getId())->first();
        if (!$opinion) {
            $opinion = new OpinionSgaDocente();
        }

        return view('addons.evaluaciones.opinion_sga_docentes.create', compact('opinion'));
    }

    public function docentesStore(Request $request)
    {
        if (guard() != 'docente'){
            abort(403);
        }

        $this->validate($request, [
            '6_anios' => 'required',
            '7_frecuencia' => 'required',
            '7_a' => 'required',
            '7_b' => 'required',
            '7_c' => 'required',
            '7_d' => 'required',
            '7_e' => 'required',
            '7_f' => 'required',
            '7_g' => 'required',
            '7_h' => 'required',
            '7_i' => 'required',
            '7_j' => 'required',
            '7_k' => 'required',
            '7_l' => 'required',
            '8_a' => 'required',
            '8_b' => 'required',
            '8_c' => 'required',
            '8_d' => 'required',
            '8_e' => 'required',
            '8_f' => 'required',
            '8_g' => 'required',
            '8_h' => 'required',
        ]);

        $data = $request->all();

        $data['trabajador_id'] = user()->getId();
        $data['semestre'] = config('settings.semestre');

        OpinionSgaDocente::where('trabajador_id', user()->getId())->delete();
        OpinionSgaDocente::create($data);

        return back();
    }

}
