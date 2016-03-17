<?php

namespace App\Http\Controllers;

use App\Alumno;
use App\DatosSocioeconomicos;
use App\Ficha;
use App\Modalidad;
use App\SituacionEconomica;
use App\SituacionSalud;
use App\SituacionVivienda;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;

class FichaAlumnoController extends Controller
{

    public function index(Alumno $alumno)
    {
        return view('pages.ficha.index')->withFichas($alumno->fichas);
    }

    /**
     * Retorna la página de creación de una nueva ficha
     *
     * @param Alumno $alumno
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create(Alumno $alumno)
    {

        $modalidades = Modalidad::all();
        return view('pages.ficha.create', compact('modalidades', 'alumno'));
    }

    public function store(Alumno $alumno, Request $request)
    {
        $this->validarFicha($request);
        $this->guardarFicha($alumno, $request);
    }

    public function show(Alumno $alumno, Ficha $ficha)
    {
        return view('pages.ficha.show', compact('ficha', 'alumno'));
    }

    private function guardarFicha(Alumno $alumno, Request $request)
    {
        $datos_socioeconomicos = DatosSocioeconomicos::create($request->get('datos_socioeconomicos'));
        $situacion_economica = SituacionEconomica::create($request->get('situacion_economica'));
        $situacion_vivienda = SituacionVivienda::create($request->get('situacion_vivienda'));
        $situacion_salud = SituacionSalud::create($request->get('situacion_salud'));

        $ficha = $alumno->fichas()->save(new Ficha([
            'datos_socioenomonicos_id' => $datos_socioeconomicos->id, 'situacion_economica_id' => $situacion_economica->id,
            'situacion_salud_id' => $situacion_salud->id, 'situacion_vivienda_id' => $situacion_vivienda,
            'observaciones' => $request->get('observaciones')
        ]));

        $familiares_directos = array_map(function ($array) use ($ficha) {
            return array_add($array, 'ficha_id', $ficha->id);
        }, $request->get('familiares_directos'));
        $familiares_estudiante = array_map(function ($array) use ($ficha) {
            return array_add($array, 'ficha_id', $ficha->id);
        }, $request->get('familiares_estudiante'));
        $dependencia_economica = array_map(function ($array) use ($ficha) {
            return array_add($array, 'ficha_id', $ficha->id);
        }, $request->get('situacion_economica')['dependencia_economica']);
        $salud_familiar = array_map(function ($array) use ($ficha) {
            return array_add($array, 'ficha_id', $ficha->id);
        }, $request->get('situacion_salud')['salud_familiar']);

        $ficha->composicion_familiar()->insert($familiares_directos);
        $ficha->composicion_familiar()->insert($familiares_estudiante);
        $ficha->dependencia_economica()->insert($dependencia_economica);
        $ficha->salud_familiar()->insert($salud_familiar);
    }

    private function validarFicha(Request $request)
    {
        $this->validate($request, [
            'dni' => 'size:8|required',
            'es_varon' => 'in:0,1|required',
            'datos_socioeconomicos.colegio_procedencia' => 'required',
            'datos_socioeconomicos.egreso_secundaria' => 'required',
            'datos_socioeconomicos.ubicacion_colegio' => 'required',
            'datos_socioeconomicos.fecha_ingreso_universidad' => 'required',
            'datos_socioeconomicos.modalidad_id' => 'required',
            'datos_socioeconomicos.fecha_ingreso_comedor' => 'required',
            'datos_socioeconomicos.estado_civil' => 'required',
            'datos_socioeconomicos.hermanos_dependientes' => 'required|integer',
            'datos_socioeconomicos.hermanos_independientes' => 'required|integer',
            'datos_socioeconomicos.hermanos_unasam' => 'required|integer',
            'datos_socioeconomicos.domicilio_origen' => 'required',
            'datos_socioeconomicos.referencia_origen' => 'required',
            'datos_socioeconomicos.telefono_origen' => 'required',
            'datos_socioeconomicos.lugar_nacimiento_distrito' => 'required',
            'datos_socioeconomicos.lugar_nacimiento_departamento' => 'required',
            'familiares_directos.*.nombre_completo' => 'required',
            'familiares_directos.*.parentesco' => 'required',
            'familiares_directos.*.lugar_nacimiento' => 'required',
            'familiares_directos.*.estado_civil' => 'required',
            'familiares_directos.*.grado_instruccion' => 'required',
            'familiares_directos.*.ocupacion' => 'required',
            'familiares_directos.*.centro_trabajo' => 'required',
            'familiares_directos.*.ingresos' => 'required|numeric',
            'familiares_estudiante.*.nombre_completo' => 'required',
            'familiares_estudiante.*.parentesco' => 'required',
            'familiares_estudiante.*.lugar_nacimiento' => 'required',
            'familiares_estudiante.*.estado_civil' => 'required',
            'familiares_estudiante.*.grado_instruccion' => 'required',
            'familiares_estudiante.*.ocupacion' => 'required',
            'familiares_estudiante.*.centro_trabajo' => 'required',
            'familiares_estudiante.*.ingresos' => 'required|numeric',
            'situacion_economica.dependencia_economica.*.parentesco' => 'required',
            'situacion_economica.dependencia_economica.*.ocupacion' => 'required',
            'situacion_economica.dependencia_economica.*.ingreso' => 'required',

        ]);
    }
}
