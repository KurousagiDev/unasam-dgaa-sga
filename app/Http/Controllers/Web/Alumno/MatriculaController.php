<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\Ciclo;
use App\Fundado;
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
use App\Http\Controllers\Api\Escuela\ValidacionMatriculaController;
use App\Http\Controllers\Controller;
use App\Models\Sga\Constancia;

class MatriculaController extends Controller
{
    use AsignaVariables;

    public function __construct()
    {
        $this->middleware('matricula_habilitada', ['only' => ['store', 'update']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno)
    {
        $this->authorizeForUser(user(), 'manage', $alumno);

        $semestre = $this->inicializarSemestre();
        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();
        $proceso = $alumno->escuela->procesos()->wherePivot('permitido', '1')->wherePivot('semestre_id', $semestre)
            ->wherePivot('proceso_id', config('settings.proceso_matricula_id'))->first();
        $horario = $alumno->escuela->horarios()->where('semestre', $semestre)->where('validado', true)->first();

        $resumen_academico = $alumno->getCondicionAcademica($semestre);
        $ciclos_consecutivos = $this->convierteConsultaAObjeto(DB::connection('sqlsrv')->select('sga.kw_alumno_matricula_ciclos_ofertados ?, ?', [$alumno->codigo, $semestre]));
        $ciclo_maximo = $ciclos_consecutivos->where('es_ciclo_maximo', true)->first();

        $validacion = $alumno->matriculas()->where('semestre', $semestre)->first();
        return view('app.alumno.matricula.index', compact('alumno', 'semestre', 'estado_alumno', 'proceso', 'horario', 'resumen_academico', 'ciclos_consecutivos', 'ciclo_maximo', 'validacion'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Alumno $alumno
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function create2(Alumno $alumno, Request $request)
    {

        $semestre = $this->inicializarSemestre($request);
        $this->authorizeForUser(user(), 'matricular', [$alumno, $semestre]);
        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();

        return view(
            'app.alumno.matricula.create_old',
            compact('semestre', 'alumno', 'estado_alumno')
        );
    }
    public function create(Alumno $alumno, Request $request)
    {

        $semestre = $this->inicializarSemestre($request);
        $this->authorizeForUser(user(), 'matricular', [$alumno, $semestre]);


        DB::connection('sqlsrv')->select(
            'EXEC sga.usako_alumno_convalidacion_cambio_curricula ?, ?',
            [$alumno->alumno, $alumno->Curricula]
        );

        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();
        $resumen_academico = $alumno->getCondicionAcademica($semestre);
        $ciclos_consecutivos = $this->convierteConsultaAObjeto(DB::connection('sqlsrv')->select('sga.kw_alumno_matricula_ciclos_ofertados ?, ?', [$alumno->codigo, $semestre]));
        $ciclo_maximo = $ciclos_consecutivos->where('es_ciclo_maximo', true)->first();

        return view(
            'app.alumno.matricula.create',
            compact('semestre', 'alumno', 'estado_alumno', 'resumen_academico', 'ciclos_consecutivos', 'ciclo_maximo')
        );
    }

    public function createEspecial(Alumno $alumno, Request $request)
    {
        // TEMPORAL_MATRICULA_ESPECIAL: acceso dedicado a vista temporal.
        $semestre = $this->inicializarSemestre($request);
        $this->authorizeForUser(user(), 'matricular', [$alumno, $semestre]);

        if (!((string) $alumno->Escuela === '37'
            && (string) $alumno->Curricula === '01'
            && (string) $semestre === (string) config('settings.semestre'))) {
            abort(403, 'Alumno no elegible para matrícula especial');
        }

        $estado_alumno = $alumno->estado()->where('semestre', $semestre)->first();
        $resumen_academico = $alumno->getCondicionAcademica($semestre);
        $ciclos_consecutivos = $this->convierteConsultaAObjeto(DB::connection('sqlsrv')->select('sga.kw_alumno_matricula_ciclos_ofertados ?, ?', [$alumno->codigo, $semestre]));
        $ciclo_maximo = $ciclos_consecutivos->where('es_ciclo_maximo', true)->first();

        return view(
            'app.alumno.matricula.create_especial',
            compact('semestre', 'alumno', 'estado_alumno', 'resumen_academico', 'ciclos_consecutivos', 'ciclo_maximo')
        );
    }

    public function verEliminadas(Alumno $alumno, Request $request)
    {

        $semestre = $this->inicializarSemestre($request);
        $this->authorizeForUser(user(), 'ver_matriculas_eliminadas', [$alumno, $semestre]);
        $matriculas_eliminadas = $this->convierteConsultaAObjeto(DB::connection('sqlsrv')->select('sga.kw_alumno_matricula_ver_eliminadas ?, ?', [$alumno->codigo, $semestre]));

        return view('app.alumno.matricula.eliminadas', compact('semestre', 'alumno', 'matriculas_eliminadas'));
    }

    public function apiDocentes($semestre)
    {
        $docentes = DB::connection('sqlsrv')->select('EXEC sga.kw_facultad_docentes_resumen ?', [$semestre]);
        $docentes = $this->convierteConsultaAObjeto($docentes);
        return $docentes;
    }
    public function apiDocentesDetalle($semestre)
    {
        $docentes = DB::connection('sqlsrv')->select('EXEC sga.kw_facultad_docentes_resumen_detalle ?', [$semestre]);
        $docentes = $this->convierteConsultaAObjeto($docentes);
        return $docentes;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Alumno $alumno
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Alumno $alumno, $semestre, Request $request)
    {
        $this->authorizeForUser(user(), 'verFichaMatricula', [$alumno, $semestre]);

        $semestre = Semestre::findOrFail($semestre);
        DB::connection('sqlsrv')->update('EXEC sga.kw_procesos_actualiza_veces_matriculadas_alumno ?, ?', [
            $semestre->Semestre,
            $alumno->codigo,
        ]);
        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_show ?, ?', [$alumno->codigo, $semestre->Semestre]);
        $cursos = collect($this->convierteConsultaAObjeto($cursos));
        $estado_alumno = $alumno->estado()->where('semestre', $semestre->Semestre)->first();
        $validacion = $alumno->matriculas()->where('semestre', $semestre->Semestre)->first();
        $matricula = $validacion;

        $matriculado = !$cursos->isEmpty();
        $validacion_sin_matricula = (bool) ($validacion && !$matriculado);
        $cursos_distintos = $validacion
            && $matriculado
            && !is_null($validacion->cursos)
            && (int) $validacion->cursos !== $cursos->count();

        $constancia = null;
        $archivo_constancia = null;
        if ($validacion && $validacion->uuid) {
            $constancia = Constancia::where('uuid', $validacion->uuid)->first();
            if ($constancia) {
                $archivo_constancia = storage_path('app/public/constancias/' . $constancia->tipo . '/' . $constancia->codigo . '.pdf');
            }
        }
        $constancia_disponible = $archivo_constancia && is_file($archivo_constancia);
        $puede_revalidar = $matriculado
            && $semestre->Semestre == config('settings.semestre')
            && guard() == 'admin'
            && config('settings.validacion_matricula')
            && user()->escuelas->contains('escuela_id', $alumno->Escuela);

        if ($request->has('constancia')) {
            if (!$constancia_disponible) {
                return redirect()->route('alumno.matricula.show', [$alumno, $semestre->Semestre]);
            }

            return response()->file($archivo_constancia);
        }

        if ($request->has('pdf')) {
            if (!$matriculado) {
                return redirect()->route('alumno.matricula.show', [$alumno, $semestre->Semestre]);
            }

            if ($constancia_disponible && !$cursos_distintos) {
                return response()->file($archivo_constancia);
            }

            return PDF::loadView('app.alumno.matricula.show', compact('cursos', 'alumno', 'semestre', 'matricula', 'estado_alumno', 'validacion'))
                ->stream('Ficha de matricula - ' . $alumno->getId() . ' - ' . $semestre->Semestre . '.pdf');
        }

        return view('app.alumno.matricula.ver', compact(
            'cursos',
            'alumno',
            'semestre',
            'estado_alumno',
            'validacion',
            'matriculado',
            'validacion_sin_matricula',
            'cursos_distintos',
            'constancia_disponible',
            'puede_revalidar'
        ));
    }

    public function revalidar(Alumno $alumno, $semestre, Request $request)
    {
        $semestre = Semestre::findOrFail($semestre);
        $this->authorizeForUser(user(), 'validarMatricula', [$alumno, $semestre->Semestre]);

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_show ?, ?', [$alumno->codigo, $semestre->Semestre]);
        $cursos = collect($this->convierteConsultaAObjeto($cursos));
        if ($cursos->isEmpty()) {
            return redirect()->route('alumno.matricula.show', [$alumno, $semestre->Semestre])
                ->with('status', 'No se puede revalidar porque el alumno no tiene cursos matriculados.')
                ->with('alert', 'danger');
        }

        $validacion = $alumno->matriculas()->where('semestre', $semestre->Semestre)->first();
        $request->merge(array(
            'semestre' => $semestre->Semestre,
            'exonerado' => $validacion ? $validacion->exonerado : $request->get('exonerado'),
        ));

        app(ValidacionMatriculaController::class)->validar($alumno->id, $request);

        return redirect()->route('alumno.matricula.show', [$alumno, $semestre->Semestre])
            ->with('status', 'La matrícula fue revalidada.')
            ->with('alert', 'success');
    }


    public function apiMontoMatricula($dni)
    {
        $semestre = $this->inicializarSemestre();

        $alumno = Alumno::where('alumnos.Dni', $dni)->firstOrFail();

        $total_pago = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_calcula_monto_matricula_semestre_dni ?, ?', [$dni, $semestre]);
        $total_pago = $this->convierteConsultaAObjeto($total_pago);

        return $total_pago;
    }

    public function apiDatosAlumno($dni)
    {
        $alumno = Alumno::query()
            ->leftJoin('Escuela', 'Escuela.Escuela', '=', 'alumnos.Escuela')
            ->where('alumnos.Dni', $dni)
            ->select([
                'alumnos.alumno',
                'alumnos.id',
                'alumnos.Dni as dni',
                'alumnos.codigo',
                'alumnos.NombreCompleto as nombre_completo',
                'alumnos.Email as email',
                'alumnos.Telefono as telefono',
                'alumnos.Celular as celular',
                'alumnos.Escuela as escuela_id',
                DB::raw('Escuela.Descripcion as escuela'),
                'alumnos.foto as foto_url',
            ])
            ->firstOrFail();

        return response()->json([
            'alumno' => $alumno->alumno,
            'id' => $alumno->id,
            'dni' => $alumno->Dni,
            'codigo' => $alumno->codigo,
            'nombre_completo' => $alumno->NombreCompleto,
            'email' => $alumno->Email,
            'telefono' => $alumno->Telefono,
            'celular' => $alumno->Celular,
            'escuela_id' => $alumno->escuela_id,
            'escuela' => $alumno->escuela,
            'foto_url' => '/res/fotos/' . $alumno->alumno . '.jpg',
        ]);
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
        $this->authorizeForUser(user(), 'puede_realizar_retiro_materias', [$alumno->escuela, $semestre]);
        $semestre = Semestre::findOrFail($semestre);


        DB::connection('sqlsrv')->update('EXEC sga.kw_procesos_actualiza_veces_matriculadas_alumno ?, ?', [
            $semestre->Semestre,
            $alumno->codigo,
        ]);
        $en_riesgo_academico = config('settings.retiro_materias_riesgo');

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_show_con_convalidacion_desaprobados ?, ?, ?', [
            $alumno->codigo,
            $semestre->Semestre,
            $en_riesgo_academico ? '1' : '0'
        ]);
        $cursos = collect($this->convierteConsultaAObjeto($cursos));

        $retiros = $alumno->retiros_materia()->get();

        return view('app.alumno.matricula.edit', compact('cursos', 'alumno', 'semestre', 'retiros'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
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
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Alumno $alumno, $id)
    {
        $rendimiento = Rendimiento::findOrFail($id);

        $dato_rendimiento = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_destroy_calcula_matriculados ?', [$rendimiento->Rendimiento]);
        $dato_rendimiento = $this->convierteConsultaAObjeto($dato_rendimiento)->first();

        if (!$dato_rendimiento) {

            $rendimiento_audit = $rendimiento->toArray();
            $rendimiento_audit['razon_eliminacion'] = decode('Eliminado manualmente, no se encontró matrícula o sección');
            $rendimiento_audit['usuario'] = user()->getId();
            $rendimiento_audit['fecha_eliminacion'] = Carbon::now()->toDateTimeString();
            RendimientoEliminado::create($rendimiento_audit);

            $rendimiento->delete();

            return response([
                'message' => "Eliminado.",
                'minimo' =>  0,
                'matriculados' => 0
            ], 200);
        }

        if (!user()->administrador()) {
            if (config('settings.matriculas_eliminables_sin_restriccion')) {
                $dato_rendimiento->eliminable = true;
            }

            if (!$dato_rendimiento->eliminable) {
                return response([
                    'message' => "No se puede eliminar, el curso bajaria del número mínimo de alumnos. Mínimo: {$dato_rendimiento->alumnos_requeridos}, Matriculados: {$dato_rendimiento->matriculados}",
                    'minimo' => $dato_rendimiento->alumnos_requeridos,
                    'matriculados' => $dato_rendimiento->matriculados
                ], 403);
            }
        }
        $this->authorizeForUser(user(), 'eliminar', $rendimiento);

        $rendimiento_audit = $rendimiento->toArray();
        $rendimiento_audit['razon_eliminacion'] = decode('Eliminado manualmente ');
        $rendimiento_audit['usuario'] = user()->getId();
        $rendimiento_audit['fecha_eliminacion'] = Carbon::now()->toDateTimeString();
        RendimientoEliminado::create($rendimiento_audit);

        $rendimiento->delete();
    }

    private function checkIfMatriculaHabilitada($alumno) {}

    /**
     * @param Alumno $alumno
     * @param $semestre
     * @return array
     */
    private function getPromedioAnterior(Alumno $alumno, $semestre)
    {
        $promedios = DB::connection('sqlsrv')->select("exec spIT_CAPromedioAnteriorNuevisimo ?,?,?,?", [$alumno->alumno, $alumno->Escuela, $alumno->Curricula, $semestre])[0];


        $creditos_posibles = $promedios->creditosaprobados > 11 ? ($promedios->promediosemestreanterior >= 13 ? 25 : 24) : 11;

        if ($alumno->forzar_regular == 1) {
            $creditos_posibles = $creditos_posibles > 24 ? $creditos_posibles : 24;
        }
        if ($alumno->forzar_regular == 2) {
            $creditos_posibles = 25;
        }
        if ($alumno->forzar_regular == 3) {
            $creditos_posibles = 29;
            return array($promedios, $creditos_posibles);
        }

        return array($promedios, $creditos_posibles);
    }
}
