<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\Ciclo;
use App\Fundado;
use App\Http\Requests\MatriculaRequest;
use App\Matricula;
use App\Models\Sga\MinimoCicloAlumno;
use App\Rendimiento;
use App\RendimientoEliminado;
use App\Semestre;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class PreMatriculaController extends Controller
{
    use AsignaVariables;

    public function __construct()
    {
       // $this->middleware('prematricula', ['only' => ['create', 'store', 'destroy', 'update']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno)
    {
        $semestres = $alumno->rendimientosSinCurricula()->where('TipoAprobado', 'M')->select('Semestre', 'Escuela')->distinct()->lists('Semestre');
        $ciclos = Ciclo::whereBetween('Valor', [1, 12])->orderBy('Valor')->get();
        return view('app.alumno.prematricula.index', compact('semestres', 'alumno', 'ciclos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Alumno $alumno
     * @param MatriculaRequest $request
     * @return \Illuminate\Http\Response
     */

    public function create(Alumno $alumno, Request $request){
        $semestre = $this->inicializarSemestre($request);
        $this->authorizeForUser(user(), 'prematricular', [$alumno, $semestre]);

        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();
        $resumen_academico = $alumno->getCondicionAcademica($semestre);

        $ciclos_consecutivos = $this->convierteConsultaAObjeto(DB::connection('sqlsrv')->select('sga.kw_alumno_matricula_ciclos_ofertados ?, ?', [$alumno->codigo, $semestre]));
        $ciclo_maximo = $ciclos_consecutivos->where('es_ciclo_maximo', true)->first();

        return view(
            'app.alumno.prematricula.create',
            compact('semestre', 'alumno', 'estado_alumno', 'resumen_academico', 'ciclos_consecutivos', 'ciclo_maximo')
        );
    }

    public function create2(Alumno $alumno, MatriculaRequest $request)
    {

        $semestre = $this->inicializarSemestre($request);
        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();
        $this->authorizeForUser(user(), 'prematricular', [$alumno, $semestre]);

        if (!$estado_alumno->puede_matricularse) {
            $razon = DB::connection('sqlsrv')->table('sga.estados')->where('id', $estado_alumno->estado_id)->first();
            $razon = $razon ? $razon->descripcion : '';
            return view('errors.401', compact('alumno', 'razon'));
            abort(401, encode($razon));
        }

        if (!user()->administrador()) {
          /*  if (!$estado_alumno->esta_matriculado) {
                abort(403, 'Usted no se encuentra matriculado el semestre 2018-2.');
            }
          */
            if (!$alumno->Activo) {
                abort(403, 'Alumno no activo');
            }
        }


        $rendimientos_eliminados = (object)DB::connection('sqlsrv')->select('EXEC kw_alumno_rendimientos_eliminados ?,?', [
            $alumno->getId(), $semestre
        ]);

        return view('app.alumno.prematricula.create_old',
            compact('semestre', 'alumno', 'rendimientos_eliminados', 'estado_alumno'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Alumno $alumno
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Alumno $alumno, $semestre, MatriculaRequest $request)
    {

     }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Alumno $alumno
     * @param $semestre
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit(Alumno $alumno, $semestre)
    {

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
     * @param Alumno $alumno
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Alumno $alumno, $id)
    {
       
    }


}
