<?php

namespace App\Http\Controllers\Tutoria;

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
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use PDF;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class FichaController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Alumno $alumno)
    {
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

        return view('tutoria.ficha.create',
            compact('alumno', 'niveles', 'idiomas', 'apoyos', 'habitos', 'razones', 'riesgos', 'pasatiempos', 'desarrollos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Alumno $alumno, Request $request)
    {
        $data = $request->get('alumno');
        $data['Direccion'] = utf8_decode($data['Direccion']);
        $data['Email'] = utf8_decode($data['Email']);

        $alumno->update($data);
        $ficha = $alumno->fichas_tutoria()->create($request->get('ficha'));
        foreach ($request->get('ficha')['familiares'] as $familiar) {
            $familiar = $ficha->familiares()->create($familiar);
            $familiar->idiomas()->sync($familiar['idiomas']);

        }

        $ficha->apoyo_familiar()->sync($request->get('ficha')['apoyos_familiares']);
        $ficha->desarrollo_personal()->sync($request->get('ficha')['desarrollos_personales']);
        $ficha->habitos_estudio()->sync($request->get('ficha')['habitos_estudio']);
        $ficha->pasatiempos()->sync($request->get('ficha')['pasatiempos']);
        $ficha->razones_estudio()->sync($request->get('ficha')['razones_estudio']);
        $ficha->riesgos_aprendizaje()->sync($request->get('ficha')['riesgos_aprendizaje']);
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

        $alumno = $ficha->alumno;

        return PDF::loadView('tutoria.ficha.show',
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
