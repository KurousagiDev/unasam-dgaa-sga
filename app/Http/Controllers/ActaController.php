<?php

namespace App\Http\Controllers;

use App\Acta;
use App\Configuracion;
use App\Curso;
use App\CursoProgramado;
use App\Rendimiento;
use App\Semestre;
use DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;

class ActaController extends Controller
{

    /**
     * Create a new controller instance.
     *
     */

    public function __construct()
    {
        if (guard() == 'admin') {
            $this->middleware('auth:admin');
        } else {
            $this->middleware('auth:docente', ['except' => ['index', 'create', 'store', 'destroy']]);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $cursos_programados = CursoProgramado::programados($semestre)->get();
        $cursos_en_actas = Acta::where('semestre', $semestre)->select('curso_programado_id')->get();
        $cursos_programados = $cursos_programados->load('acta');
        $semestres = Semestre::all();

        return view('app.actas.create', compact('cursos_programados', 'cursos_en_actas', 'semestre', 'semestres'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $cursos = CursoProgramado::where('Semestre', config('settings')->semestre)
            ->select('CursoProgramado as curso_programado_id', 'Semestre as semestre')
            ->distinct('CursoProgramado')->get()->toArray();
        Configuracion::activo()->update(['actas' => 1]);
        Acta::insert($cursos);

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $curso
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit($curso)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param $curso
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function update(Request $request, $curso)
    {
        $curso = CursoProgramado::findOrFail($curso);
        $rendimientos = $curso->rendimientos()->where('CursoProgramado.CursoProgramado', $curso->CursoProgramado)->pluck('Rendimiento');
        $rendimientos = Rendimiento::whereIn('Rendimiento', $rendimientos)->get();

        if ($curso->acta) {
            if ($curso->acta->imprimir) {
                return response(['No puede modificar esta acta'], 403);
            }
        }

        $codigo = $curso->Semestre . '-' . sprintf('%09d', $curso->CursoProgramado) . '-' . Carbon::now()->timestamp;

        $curso->acta()->update([
            'aprobado' => '1',
            'correcto' => '30',
            'usuario_aprueba' => user()->getId() . ' - EXTEMPORANEO',
            'codigo' => $codigo
        ]);
        //JIC
        $curso->acta->detalles()->delete();
        foreach ($request->get('alumnos') as $alumno) {
            $alumno['aplazado'] = isset($alumno['aplazado']) ? ($alumno['aplazado'] == '' ? 21 : $alumno['aplazado']) : 21;
            $alumno['promedio_sustituido'] = $alumno['promedio_sustituido'] == '' ? 21 : $alumno['promedio_sustituido'];
            $curso->acta->detalles()->create($alumno);
        }

        foreach ($curso->acta->detalles as $nota) {
            $rendimiento = $rendimientos->whereLoose('Alumno', $nota->alumno)->first();
            /*
                        $rendimiento->update([
                            'Promedio' => $nota->promedio_calculado_final,
                            'PromedioAntes' => $nota->promedio_final,
                            'Aplazado' => $nota->aplazado > 20 ? 'NP' : $nota->aplazado,
                            'EsAplazado' => $nota->aplazado > 20 ? '0' : '1'
                        ]);
            */
        }
        // return redirect(route('nota.show', [$curso, 'save' => 1]));
        return response(['message' => 'Finalizado', 200]);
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


    /*
     * Correcciones
     */

    public function corregir(Request $request, $curso)
    {


        $curso = CursoProgramado::findOrFail($curso);
        $rendimientos = $curso->rendimientos()->where('CursoProgramado.CursoProgramado', $curso->CursoProgramado)->pluck('Rendimiento');
        $rendimientos = Rendimiento::whereIn('Rendimiento', $rendimientos)->get();
        /*if ($curso->acta) {
            if ($curso->acta->imprimir) {
                return response(['No puede modificar esta acta'], 403);
            }
        }*/

        $codigo = $curso->Semestre . '-' . sprintf('%09d', $curso->CursoProgramado) . '-' . Carbon::now()->timestamp;
        $curso->acta()->update([
            'correcto' => '1',
            //'codigo' => $codigo,
            //'usuario_aprueba' => 'OGEUNASAM'
        ]);
        $curso->acta->detalles()->delete();
        foreach ($request->get('notas') as $grupo) {
            foreach ($grupo as $alumno) {
                $alumno['aplazado'] = isset($alumno['aplazado']) ? ($alumno['aplazado'] == '' ? 21 : $alumno['aplazado']) : 21;
//                $alumno['promedio_sustituido'] = $alumno['promedio_final'] == '' ? 21 : $alumno['promedio_final'];
                $alumno['promedio_calculado_final'] = $alumno['p_final'];
                $curso->acta->detalles()->create($alumno);
            }
        }

        foreach ($curso->acta->detalles as $nota) {
            $rendimiento = $rendimientos->whereLoose('Alumno', $nota->alumno)->first();

            $rendimiento->update([
                'Promedio' => $nota->promedio_calculado_final,
                'PromedioAntes' => $nota->promedio_final,
                'Aplazado' => $nota->aplazado > 20 ? 'NP' : sprintf('%02d', $nota->aplazado),
                'EsAplazado' => $nota->aplazado > 20 ? '0' : '1',
                //'ES' => $nota->sustitutorio > 20 ? '0' : '1',
                'Observaciones' => 'Transferido 18-08-2016 desde MySQl'
            ]);
        }
        //return redirect(route('nota.show', [$curso, 'save' => 1]));
        $siguiente = Acta::where('aprobado', 1)->where('correcto', 5)->first();
        return response([
            'message' => 'Finalizado', 'redirect' => $siguiente->curso_programado_id, 'correcto' => $request->get('correcto')
        ], 200);
    }
}
