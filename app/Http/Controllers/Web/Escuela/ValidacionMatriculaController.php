<?php

namespace App\Http\Controllers\Web\Escuela;

use App\CursoProgramado;
use App\Escuela;
use App\Formula;
use App\Models\Alumno\Matricula;
use App\Models\Sga\RecomendacionSilabo;
use App\Models\Sga\Silabo;
use App\Rendimiento;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ValidacionMatriculaController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        $this->authorizeForUser(user(), 'validarMatriculas', $escuela);
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();
        $semestre = $this->inicializarSemestre($request);

        return view('app.escuela.matricula.validacion.index', compact('escuela', 'escuelas', 'semestre', 'semestres'));
    }

}
