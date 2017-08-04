<?php

namespace App\Http\Controllers\Web\Escuela;

use App\Ciclo;
use App\Escuela;
use App\Http\Controllers\Controller;
use App\Semestre;
use App\Traits\AsignaVariables;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;

class HorarioController extends Controller
{
    use AsignaVariables;

    public function show(Escuela $escuela, $semestre, Request $request)
    {
        $ciclos = [];
        $semestre = Semestre::findOrFail($semestre);
        $ciclo = $request->get('ciclo');
        $ciclos_nombres = [$ciclo];
        if ($ciclo == 'All') {
            $ciclos_nombres = Ciclo::where('Ciclo', 'not like', 'E%')->pluck('Ciclo');
        }
        $ciclos = collect([]);
        foreach ($ciclos_nombres as $ciclo) {
            $secciones = DB::connection('sqlsrv')->select('EXEC spIT_CAReporteHorarioCiclo ?,?,?,?', [
                '01', $semestre->Semestre, $escuela->getId(), $ciclo
            ]);

            $horarios = collect([]);

            foreach ($secciones as $seccion) {
                $binds = [
                    '01', $semestre->Semestre, $escuela->getId(), $ciclo, $seccion->seccion
                ];
                $cabecera = DB::connection('sqlsrv')->select('EXEC spIT_CAReporteHorarioCicloZetCabecera ?,?,?,?,?', $binds);

                $cuerpo = DB::connection('sqlsrv')->select('EXEC spIT_CAReporteHorarioCicloZetNuevo ?,?,?,?,?', $binds);
                $horarios->push([
                    'cabecera' => $cabecera,
                    'cuerpo' => $cuerpo,
                    'seccion' => $seccion->seccion
                ]);
            }
            $ciclos->push([
                'horarios' => $horarios,
                'ciclo' => $ciclo,
            ]);
        }
        //dd($ciclos);
        //  return view('pages.horario.show', compact('semestre', 'secciones', 'horarios', 'escuela', 'ciclo'));
        return PDF::loadView('app.horario.show', compact('semestre', 'secciones', 'escuela', 'ciclos'))
            ->setOption('footer-center', 'P-[page]')->stream('Horario - ' . $escuela->abreviatura . ' - ' . $ciclo . '.pdf');
    }

    public function index(Escuela $escuela)
    {
        $ciclos = Ciclo::whereBetween('Valor', [1, 12])->orderBy('Valor')->get();
        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();
        $semestre = config('settings')->semestre;
        $escuelas = user()->escuelas;
        return view('app.horario.index', compact('escuela', 'ciclos', 'semestres', 'escuelas', 'semestre'));
    }

    public function edit(Escuela $escuela, $semestre, Request $request)
    {
        $sede = $this->inicializarSede($request);
        $ciclos = [];
        $semestre = Semestre::findOrFail($semestre);
        $ciclo = $request->get('ciclo');
        $ciclos_nombres = [$ciclo];
        if ($ciclo == 'All') {
            $ciclos_nombres = Ciclo::where('Ciclo', 'not like', 'E%')->pluck('Ciclo');
        }
        $ciclos = collect([]);
        foreach ($ciclos_nombres as $ciclo) {
            $secciones = DB::connection('sqlsrv')->select('EXEC spIT_CAReporteHorarioCiclo ?,?,?,?', [
                '01', $semestre->Semestre, $escuela->getId(), $ciclo
            ]);

            $horarios = collect([]);

            foreach ($secciones as $seccion) {
                $binds = [
                    '01', $semestre->Semestre, $escuela->getId(), $ciclo, $seccion->seccion
                ];
                $cabecera = DB::connection('sqlsrv')->select('EXEC spIT_CAReporteHorarioCicloZetCabecera ?,?,?,?,?', $binds);
                array_map(function ($item) {
                    $item->nombrecompleto = utf8_encode($item->nombrecompleto);
                    $item->nombrecurso = utf8_encode($item->nombrecurso);

                    return $item;
                }, $cabecera);
                $cuerpo = DB::connection('sqlsrv')->select('EXEC spIT_CAReporteHorarioCicloZetNuevo ?,?,?,?,?', $binds);
                $horarios->push([
                    'cabecera' => $cabecera,
                    'cuerpo' => $cuerpo,
                    'curso' => [],
                    'curso_seleccionado' => false,
                    'horario_docente' => [],
                    'horario_ambiente' => [],
                    'horario_nuevos' => [],
                    'seccion' => $seccion->seccion
                ]);
            }
            $ciclos->push([
                'horarios' => $horarios,
                'ciclo' => $ciclo,
            ]);
        }
        // dd($ciclos);

        if ($request->has('ajax') && $request->ajax()) {
            return $ciclos;
        }


        $ciclo_original = $request->get('ciclo');
        return view('app.escuela.horario.edit', compact('semestre', 'secciones', 'horarios', 'escuela', 'ciclos', 'ciclo_original'));
        // return PDF::loadView('app.horario.show', compact('semestre', 'secciones', 'escuela', 'ciclos','horarios'    ))
        //     ->setOption('footer-center', 'P-[page]')->stream('Horario - ' . $escuela->abreviatura . ' - ' . $ciclo . '.pdf');
    }

    public function store(Escuela $escuela, Request $request)
    {
        $sede = $this->asignarVariable('sede', '01', $request);
        $curso = (object)$request->get('curso');
        $grupo = '1';
        $tipoHora = 'T';
        $trabajador = $curso->seccion['TrabajadorTeoria'];

        if ($request->get('seleccion') != 'T') {
            $grupo = substr($request->get('seleccion'), -1);
            $tipoHora = 'P';
            $trabajador = collect($curso->seccion['grupos'])->where('Grupo', $grupo)->first()['Trabajador'];
        }

        $datos = [
            $sede, $escuela->escuela_id, $curso->Curricula, $curso->Curso, $request->get('semestre'), $request->get('seccion')
            , $grupo, $request->get('hora'), $request->get('ambiente'), $tipoHora, $trabajador
        ];

        $dato = DB::connection('sqlsrv')->insert("exec spIT_CACargaLectivaNuevo ?,?,?,?,?,?,?,?,?,?,?", $datos);

        dd($datos);
    }
}
