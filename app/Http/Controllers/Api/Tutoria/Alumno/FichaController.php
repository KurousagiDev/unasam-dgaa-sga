<?php

namespace App\Http\Controllers\Api\Tutoria\Alumno;

use App\Alumno;
use App\ModalidadIngreso;
use App\Models\Tutoria\ApoyoFamiliar;
use App\Models\Tutoria\DesarrolloPersonal;
use App\Models\Tutoria\HabitoEstudio;
use App\Models\Tutoria\Idioma;
use App\Models\Tutoria\NivelInstruccion;
use App\Models\Tutoria\Pasatiempo;
use App\Models\Tutoria\RazonEstudio;
use App\Models\Tutoria\RiesgoAprendizaje;
use Carbon\Carbon;
use DB;
use App\Http\Requests\Alumno\AlumnoRequest as Request;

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

        $fichas = DB::connection('sqlsrv')->select('EXEC tutoria.kw_alumno_fichas_index ?', [
            $alumno->id
        ]);
        $fichas = $this->convierteConsultaAObjeto($fichas);
        return compact('fichas');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($alumno, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $alumno = Alumno::select('NombreCompleto', 'Varon', 'alumno', 'id', 'Escuela', 'FechaNacimiento', 'Direccion', 'Telefono', 'Celular', 'Email', 'ModalidadIngreso')
            ->where('alumno', $alumno)->firstOrFail();
        $alumno->FechaNacimiento = Carbon::parse($alumno->FechaNacimiento)->toDateString();
        $alumno->Varon = (integer)$alumno->Varon;
        $alumno->load('escuela.facultad');
        $alumno = $this->convierteModeloAObjeto($alumno->toArray());

        $modalidades_ingreso = ModalidadIngreso::select('ModalidadIngreso as value', 'Descripcion as label')->get();
        $modalidades_ingreso = $this->convierteConsultaAObjeto($modalidades_ingreso->toArray());

        $niveles = NivelInstruccion::get();
        $niveles = $this->convierteConsultaAObjeto($niveles->toArray());

        $idiomas = Idioma::get();
        $idiomas = $this->convierteConsultaAObjeto($idiomas->toArray());

        $apoyos = ApoyoFamiliar::get();
        $apoyos = $this->convierteConsultaAObjeto($apoyos->toArray());
        $apoyos = $apoyos->chunk(2);

        $habitos = HabitoEstudio::get();
        $habitos = $this->convierteConsultaAObjeto($habitos->toArray());
        $habitos = $habitos->chunk($habitos->count() / 2);

        $razones = RazonEstudio::get();
        $razones = $this->convierteConsultaAObjeto($razones->toArray());
        $razones = $razones->chunk(3);

        $riesgos = RiesgoAprendizaje::get();
        $riesgos = $this->convierteConsultaAObjeto($riesgos->toArray());
        $riesgos = $riesgos->chunk(3);

        $pasatiempos = Pasatiempo::get();
        $pasatiempos = $this->convierteConsultaAObjeto($pasatiempos->toArray());
        $pasatiempos = $pasatiempos->chunk(3);

        $desarrollos = DesarrolloPersonal::get();
        $desarrollos = $this->convierteConsultaAObjeto($desarrollos->toArray());
        $desarrollos = $desarrollos->chunk($desarrollos->count() / 2);

        return compact('alumno', 'semestre', 'modalidades_ingreso', 'niveles', 'idiomas', 'apoyos', 'habitos', 'razones', 'riesgos', 'pasatiempos', 'desarrollos');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Alumno $alumno, Request $request)
    {

        $semestre = $this->inicializarSemestre($request);
        $data = $request->get('alumno');
        $data['Direccion'] = utf8_decode($data['Direccion']);
        $data['Email'] = utf8_decode($data['Email']);
        $tutor = $alumno->tutores()->where('semestre', $semestre)->first();

        if (!$tutor) {
            return response([
                'message' => 'Este alumno no tiene un tutor asignado este semestre'
            ], 402);
        }

        $tutorado = $alumno->designaciones_tutorado()->where('tutor_id', $tutor->id)->first();
        $alumno->update($data);
        $ficha = $tutorado->fichas()->create($request->get('ficha'));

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
    public function show($alumno)
    {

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
