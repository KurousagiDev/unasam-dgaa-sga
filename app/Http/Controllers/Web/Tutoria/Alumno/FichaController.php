<?php

namespace App\Http\Controllers\Web\Tutoria\Alumno;

use App\Alumno;
use App\Models\Tutoria\ApoyoFamiliar;
use App\Models\Tutoria\DesarrolloPersonal;
use App\Models\Tutoria\Ficha;
use App\Models\Tutoria\HabitoEstudio;
use App\Models\Tutoria\Idioma;
use App\Models\Tutoria\NivelInstruccion;
use App\Models\Tutoria\Pasatiempo;
use App\Models\Tutoria\RazonEstudio;
use App\Models\Tutoria\RiesgoAprendizaje;
use App\Http\Requests\Alumno\AlumnoRequest as Request;
use PDF;

use App\Http\Controllers\Controller;

class FichaController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno, Request $request)
    {
        return view('tutoria.alumno.ficha.index', compact('alumno'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function create(Alumno $alumno, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $tutor = $alumno->tutores()->where('semestre', $semestre)->first();

        if (!$tutor) {
            return response([
                'message' => 'Este alumno no tiene un tutor asignado este semestre'
            ], 402);
        }

        return view('tutoria.alumno.ficha.create', compact('alumno', 'semestre'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Alumno $alumno, Request $request)
    {

    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($alumno, $ficha)
    {
        $ficha = Ficha::findOrFail($ficha);

        $niveles = NivelInstruccion::get();
        $niveles = $this->convierteConsultaAObjeto($niveles->toArray());

        $idiomas = Idioma::get();
        $idiomas = $this->convierteConsultaAObjeto($idiomas->toArray());

        $apoyos = ApoyoFamiliar::get();
        $apoyos = $this->convierteConsultaAObjeto($apoyos->toArray());

        $habitos = HabitoEstudio::get();
        $habitos = $this->convierteConsultaAObjeto($habitos->toArray());

        $razones = RazonEstudio::get();
        $razones = $this->convierteConsultaAObjeto($razones->toArray());

        $riesgos = RiesgoAprendizaje::get();
        $riesgos = $this->convierteConsultaAObjeto($riesgos->toArray());

        $pasatiempos = Pasatiempo::get();
        $pasatiempos = $this->convierteConsultaAObjeto($pasatiempos->toArray());

        $desarrollos = DesarrolloPersonal::get();
        $desarrollos = $this->convierteConsultaAObjeto($desarrollos->toArray());

        $alumno = $ficha->tutorado->alumno;

        if(usuario()->administrador()){
            return view('tutoria.alumno.ficha.show',
                compact('ficha', 'alumno', 'niveles', 'idiomas', 'apoyos', 'habitos', 'razones', 'riesgos', 'pasatiempos', 'desarrollos'));

        }

        return PDF::loadView('tutoria.alumno.ficha.show',
            compact('ficha', 'alumno', 'niveles', 'idiomas', 'apoyos', 'habitos', 'razones', 'riesgos', 'pasatiempos', 'desarrollos'))
            ->stream('Ficha de tutoria - ' . $alumno->getId() . '.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
