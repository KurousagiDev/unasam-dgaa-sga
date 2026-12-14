<?php

namespace App\Http\Controllers\Inasistencia;

use App\CursoProgramado;
use App\Models\Asistencia\Clases;
use App\Trabajador;
use App\Http\Requests\TrabajadorRequest as Request;
use App\Traits\AsignaVariables;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request as HttpRequest;

class TrabajadorController extends Controller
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
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Trabajador $trabajador, Request $request)
    {
        $cursos = DB::connection('sqlsrv')->select("exec asistencia.kv_buscar_materias_programadas_ahora ?", [$trabajador->Trabajador]);
        $cursos = collect($cursos);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $data = ['docente' => $trabajador, 'cursos' => $cursos];

        if (user()->administrador()) {
            $semestre = $this->inicializarSemestre($request);
            $cursos_programacion = DB::connection('sqlsrv')->select("exec asistencia.ck_listar_materias_total ?,?", [
                $trabajador->Trabajador,
                $semestre
            ]);
            $cursos_programacion = $this->marcarCursosConSesiones(
                $this->convierteConsultaAObjeto(collect($cursos_programacion)),
                $semestre
            );
            $data['cursos_programacion'] = $cursos_programacion;
            $data['fecha_inicio_default'] = $this->fechaInicioDuracion($semestre);
            $data['semestre'] = $semestre;
        }

        return view('asistencia.docente.curso.index', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Trabajador $trabajador, Request $request)
    {
        $tipo_hora = $request->get('hora');
        $clase_id = $request->get('clase_id');
        $clase = Clases::findOrFail($clase_id);
        return view('asistencia.docente.curso.edit', compact('trabajador', 'tipo_hora', 'clase'));
    }

  
    public function reparar(Request $request, Trabajador $trabajador)
    {
        $semestre = $this->inicializarSemestre($request);
        $query = DB::connection('sqlsrv')->insert("EXEC asistencia.usako_corregir_codigo_docente_individual ?, ?", [$trabajador->Trabajador, $semestre]);
        return back();
    }
    public function reiniciar(Request $request, Trabajador $trabajador)
    {
        $semestre = $this->inicializarSemestre($request);
        $fecha_inicio = $request->get('fecha_inicio');
        $query = DB::connection('sqlsrv')->insert("EXEC asistencia.kv_programar_clases_por_docente ?, ?, ?", [$fecha_inicio, $semestre, $trabajador->Trabajador]);
        return back();
    }

    public function programarSesiones(HttpRequest $request, $curso_programado)
    {
        if (!user()->administrador()) {
            abort(403);
        }

        $this->validate($request, [
            'curso_programado_type' => 'required|string',
            'fecha_inicio' => 'required|date',
            'num_semanas' => 'required|integer|min:1|max:52',
        ]);

        $semestre = $this->inicializarSemestre($request);
        $type = $request->get('curso_programado_type');
        $fechaInicio = $request->get('fecha_inicio');
        $numSemanas = (int) $request->get('num_semanas', 16);

        DB::connection('sqlsrv')->insert(
            'EXEC asistencia.usako_asistencia_programar_clases_individual ?, ?, ?, ?, ?',
            [$semestre, $fechaInicio, $curso_programado, $type, $numSemanas]
        );

        $cursoPadre = CursoProgramado::find($curso_programado);

        if ($cursoPadre) {
            $cursosHijos = CursoProgramado::join('CursoIntegrado', function ($join) {
                $join->on('CursoProgramado.Sede', '=', 'CursoIntegrado.Sedei')
                    ->on('CursoProgramado.Escuela', '=', 'CursoIntegrado.Escuelai')
                    ->on('CursoProgramado.Curricula', '=', 'CursoIntegrado.Curriculai')
                    ->on('CursoProgramado.Curso', '=', 'CursoIntegrado.Cursoi')
                    ->on('CursoProgramado.Semestre', '=', 'CursoIntegrado.Semestrei')
                    ->on('CursoProgramado.Seccion', '=', 'CursoIntegrado.Seccioni');
            })
                ->where('CursoIntegrado.Sede', $cursoPadre->Sede)
                ->where('CursoIntegrado.Escuela', $cursoPadre->Escuela)
                ->where('CursoIntegrado.Curricula', $cursoPadre->Curricula)
                ->where('CursoIntegrado.Curso', $cursoPadre->Curso)
                ->where('CursoIntegrado.Semestre', $cursoPadre->Semestre)
                ->where('CursoIntegrado.Seccion', $cursoPadre->Seccion)
                ->pluck('CursoProgramado.CursoProgramado')
                ->unique();

            foreach ($cursosHijos as $cursoHijoId) {
                if ((int) $cursoHijoId === (int) $curso_programado) {
                    continue;
                }

                DB::connection('sqlsrv')->insert(
                    'EXEC asistencia.usako_asistencia_programar_clases_individual ?, ?, ?, ?, ?',
                    [$semestre, $fechaInicio, $cursoHijoId, $type, $numSemanas]
                );
            }
        }

        return back()->with('flash_message', 'Sesiones programadas correctamente.');
    }

    public function consolidarDuplicados(HttpRequest $request, $curso_programado)
    {
        if (!user()->administrador()) {
            abort(403);
        }

        $this->validate($request, [
            'curso_programado_type' => 'required|string',
        ]);

        $semestre = $this->inicializarSemestre($request);
        $type = $request->get('curso_programado_type');

        DB::connection('sqlsrv')->insert(
            'EXEC asistencia.usako_asistencia_consolidar_duplicados_curso ?, ?, ?',
            [$semestre, $curso_programado, $type]
        );

        return back()->with('flash_message', 'Asistencias duplicadas consolidadas correctamente.');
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
