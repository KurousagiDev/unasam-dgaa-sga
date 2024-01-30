<?php

namespace Integracion\Http\Controllers;

use App\Curricula;
use App\Semestre;
use App\Escuela;
use App\Facultad;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Sga\Egresado;
use DB;

class ApiController extends Controller
{

    public function index(Request $request)
    {
        return view('integracion::pages.index');
    }    public function monitoreo(Request $request)
    {
        return view('integracion::pages.monitoreo');
    }
    public function indexEscuelas(Request $request)
    {
        return view('integracion::pages.index_escuela');
    }
    public function indexDepartamento(Request $request)
    {
        return view('integracion::pages.index_departamento');
    }

    public function escuelas(Request $request)
    {
        return Escuela::get();
    }
    public function escuela($escuela, Request $request)
    {
        $escuela = Escuela::find($escuela);
        return $escuela->load('curricula');
    }

    public function facultades(Request $request)
    {
        return Facultad::get();
    }
    public function facultad($facultad, Request $request)
    {
        $facultad = Facultad::find($facultad);
        return $facultad->load('escuelas');
    }

    public function semestres(Request $request)
    {
        return Semestre::ordenado()->get();
    }

    public function curriculas(Request $request)
    {
        return Curricula::where('Vigente', 1)->get();
    }
    public function curricula(Escuela $escuela, $curricula, Request $request)
    {
        return $escuela->curriculas()->where('Curricula', $curricula)->first();
    }


    public function egresados(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        return Egresado::where('semestre', $semestre)->get();
    }

    public function egresado($egresado, Request $request)
    {
        return Egresado::with('alumno')->where('alumno_id', $egresado)->first();
    }
}
