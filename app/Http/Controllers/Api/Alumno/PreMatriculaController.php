<?php

namespace App\Http\Controllers\Api\Alumno;

use App\Alumno;
use App\Boleta;
use App\Ciclo;
use App\Http\Requests\MatriculaRequest;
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
        // $this->middleware('prematricula', ['only' => ['edit', 'store', 'destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno)
    {
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Alumno $alumno
     * @param MatriculaRequest $request
     * @return \Illuminate\Http\Response
     */
    public function create(Alumno $alumno, MatriculaRequest $request)
    {
        $semestre = $this->inicializarSemestre($request);
        list($ciclo_maximo, $cursos) = $this->obtenCursosDisponibles($alumno, $semestre, false);

        $validado = $alumno->pago;

        $promedios = $this->obtenPromediosAnteriores($alumno, $semestre);

        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();

        return compact('cursos', 'validado', 'ciclo_maximo', 'promedios', 'estado_alumno');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Alumno $alumno
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Alumno $alumno, MatriculaRequest $request)
    {
       
        $semestre = $this->inicializarSemestre($request);
        $this->authorizeForUser(user(), 'prematricular', [$alumno, $semestre]);

        $promedios = $this->obtenPromediosAnteriores($alumno, $semestre);

        if ($alumno->rendimientosSinCurricula($semestre)->get()->count() >= config('settings.numero_maximo_cursos')) {
            return response([
                'message' => 'No puede matricularse a más de ' . $alumno->rendimientosSinCurricula($semestre)->get()->count() . ' cursos'
            ], 403);
        }

        $valida_matricula = $this->revisaValidadMatricula($alumno, $request, $semestre, $promedios);

        if (!user()->administrador()) {
            if (!$valida_matricula->estado) {
                $alumno->errores_matricula()->create([
                    'semestre' => $semestre,
                    'tipo' => 'Otro',
                    'detalle' => $request->get('curso') . '-' . decode($valida_matricula->mensaje)
                ]);
                return response([
                    'message' => $valida_matricula->mensaje
                ], 403);
            }
        }

        $rendimiento = Rendimiento::create([
            'Alumno' => $alumno->getId(),
            'Curso' => $request->get('curso'),
            'Escuela' => $request->get('escuela'),
            'Curricula' => $request->get('curricula'),
            'Seccion' => explode('-', $request->get('seccion'))[0] ?: '1',
            'Grupo' => explode('-', $request->get('seccion'))[1] ?: '1',
            'Semestre' => $semestre,
            'TipoAprobado' => 'M',
            'Vez' => $request->get('veces') + 1,
            'Promedio' => 0,
            'PromedioAntes' => 0,
            'UsuarioRegistro' => user()->getId(),
            'Aplazado' => 'NP',
            'EsAplazado' => 0,
            'Observaciones' => $request->has('motivo') ? $request->get('motivo') : '----',
            'modificable' => 1,
            'adicional' => 0
        ]);

        

        $rendimiento = Rendimiento::where('Alumno', $alumno->getId())
        ->where('Semestre', $semestre)
        ->where('Curricula', $request->get('curricula'))
        ->where('Escuela', $request->get('escuela'))
        ->where('Curso', $request->get('curso'))
        ->where('Seccion', explode('-', $request->get('seccion'))[0] ?: '1')
        ->where('Grupo', explode('-', $request->get('seccion'))[1] ?: '1')
        ->where('TipoAprobado', 'M')
        ->first();

        return response([
            'rendimiento' => [
                'seccion' => $rendimiento->Seccion . '-' . $rendimiento->Grupo,
                'id' => $rendimiento->Rendimiento,
            ],
            'modificable' => $rendimiento->modificable,
            'message' => '',
        ], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Alumno $alumno, $semestre, MatriculaRequest $request)
    {
        // return view('pages.alumno.matricula.show', compact('cursos', 'alumno', 'semestre','matricula'));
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

        $rendimiento = Rendimiento::findOrFail($id);

        $this->authorizeForUser(user(), 'eliminar', $rendimiento);

        $rendimiento_audit = $rendimiento->toArray();
        $rendimiento_audit['usuario'] = user()->getId();
        $rendimiento_audit['fecha_eliminacion'] = Carbon::now()->toDateTimeString();

        RendimientoEliminado::create($rendimiento_audit);

        $rendimiento->delete();

    }

    private function obtenCursosDisponibles(Alumno $alumno, $semestre, $con_llevables = true)
    {
        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_create ?,?', [$alumno->getId(), $semestre]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $grupos = collect();
        if ($con_llevables) {
            $grupos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_create_obtener_todos_grupos_alumno ?,?', [$semestre, $alumno->escuela->id]);
            $grupos = $this->convierteConsultaAObjeto($grupos);
        }

        $ciclo_maximo = $this->obtenerCicloMaximo($alumno, $semestre);
        $vez_maxima = $cursos->max('veces');

        $cursos->map(function ($curso) use ($ciclo_maximo, $vez_maxima, $grupos, $con_llevables) {
            if ($vez_maxima >= 3) {
                if ($curso->veces < 3) {
                    $curso->llevable = false;
                    $curso->motivos = $curso->motivos . '\n Solo puede llevar cursos en riesgo académico.';
                }
            }

            if ($curso->curso->ciclo->valor > $ciclo_maximo) {
                $curso->llevable = false;
                $curso->motivos = $curso->motivos . '\n Sólo puede llevar materias hasta el ciclo: ' . $ciclo_maximo;
            }

            $curso->grupos = collect([]);

            if ($con_llevables && ($curso->llevable || user()->administrador())) {
                $curso->grupos = $grupos->whereLoose('curso_id', $curso->curso->id)->values();
                if ($curso->grupos->count() == 0) {
                    $curso->llevable = false;
                    $curso->motivos = $curso->motivos . '\n No se aperturó este semestre.';
                }
            }

            $curso->motivos = explode('\n', $curso->motivos);

            return $curso;
        });
        $cursos = $cursos->sortBy('n')->values();

        return [$ciclo_maximo, $cursos];
    }

    private function obtenerCicloMaximo(Alumno $alumno, $semestre)
    {
        $ciclos_consecutivos = $this->convierteConsultaAObjeto(DB::connection('sqlsrv')->select('sga.kw_alumno_matricula_ciclos_ofertados ?, ?', [$alumno->codigo, $semestre]));
        $ciclo_maximo = $ciclos_consecutivos->where('es_ciclo_maximo', true)->first();

        return $ciclo_maximo->ciclo_id;
    }

    private function obtenPromediosAnteriores(Alumno $alumno, $semestre)
    {
        $resumen_academico = $alumno->getCondicionAcademica($semestre);

        return $resumen_academico;
    }

    private function revisaValidadMatricula(Alumno $alumno, MatriculaRequest $request, $semestre, $promedios)
    {
        $valida_matricula = collect(DB::connection('sqlsrv')->select("EXEC sga.kw_valida_matricula ?,?,?,?,?,?,?", [
            $alumno->Escuela, $alumno->Curricula, $request->get('curso'), $semestre, $alumno->getId(),
            $promedios->creditos_posibles, config('settings.horas_maximas')
        ]))->first();

        $valida_matricula->mensaje = encode($valida_matricula->mensaje);
        $valida_matricula->estado = $valida_matricula->estado == 1 ? true : false;
        return $valida_matricula;
    }


}
