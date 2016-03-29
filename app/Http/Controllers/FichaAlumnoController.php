<?php

namespace App\Http\Controllers;


use App\Alumno;
use App\DatosSocioeconomicos;
use App\Departamento;
use App\Distrito;
use App\Ficha;
use App\Http\Requests\StoreFichaRequest;
use App\Modalidad;
use App\SituacionEconomica;
use App\SituacionSalud;
use App\SituacionVivienda;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;


class FichaAlumnoController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:admin,alumno');
    }

    public function index(Alumno $alumno)
    {
        return view('pages.ficha.index')->withFichas($alumno->fichas);
    }

    /**
     * Retorna la página de creación de una nueva ficha
     *
     * @param Alumno $alumno
     * @return  Response;
     */
    public function create(Alumno $alumno)
    {

        $departamentos = Departamento::all();
        $distritos = Distrito::all();
        $modalidades = Modalidad::all();
        return view('pages.ficha.create', compact('modalidades', 'alumno', 'departamentos', 'distritos'));
    }

    public function store(Alumno $alumno, StoreFichaRequest $request)
    {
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
            'situacion_salud_id' => $situacion_salud->id, 'situacion_vivienda_id' => $situacion_vivienda->id,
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

}
