<?php

namespace App\Http\Controllers\Inasistencia;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Http\Controllers\Controller;
use App\Models\Asistencia\ClaseReprogramada;
use App\Models\Asistencia\Clases;
use App\Models\Asistencia\ValidacionAsistencias;
use App\Trabajador;
use Carbon\Carbon;
use DB;
use Exception;
use Illuminate\Http\Request;

class DiagnosticoClaseController extends Controller
{
    public function index($curso_programado, Request $request)
    {
        if (!user()->puedeRegularizarAsistencia()) {
            abort(403);
        }

        $this->validate($request, [
            'tipo' => 'required',
        ]);

        list($curso, $trabajador, $tipo) = $this->resolverCurso($curso_programado, $request->get('tipo'));
        $clases = $this->agruparClases($curso, $trabajador);

        return view('asistencia.docente.reportes.diagnostico', compact(
            'curso',
            'trabajador',
            'clases',
            'tipo',
            'curso_programado'
        ));
    }

    public function edit($curso_programado, $clase, Request $request)
    {
        if (!user()->puedeRegularizarAsistencia()) {
            abort(403);
        }

        $this->validate($request, [
            'tipo' => 'required',
        ]);

        $tipo = $request->get('tipo');
        list($curso, $trabajador) = $this->resolverCurso($curso_programado, $tipo);
        $clase = $this->resolverClaseDelCurso($clase, $curso);

        return view('asistencia.docente.reportes.diagnostico_edit', compact(
            'curso',
            'trabajador',
            'clase',
            'tipo',
            'curso_programado'
        ));
    }

    public function update($curso_programado, $clase, Request $request)
    {
        if (!user()->puedeRegularizarAsistencia()) {
            abort(403);
        }

        $this->validate($request, [
            'tipo' => 'required',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'estado' => 'required|in:pendiente,COMPLETADO,RECUPERADO',
            'ambiente' => 'string|max:100',
            'numero_semana' => 'required|integer|min:1|max:52',
        ]);

        $tipo = $request->get('tipo');
        list($curso) = $this->resolverCurso($curso_programado, $tipo);
        $clase = $this->resolverClaseDelCurso($clase, $curso);

        $clase->update([
            'fecha_inicio' => Carbon::parse($request->get('fecha_inicio'))->format('Y-m-d H:i:s'),
            'fecha_fin' => Carbon::parse($request->get('fecha_fin'))->format('Y-m-d H:i:s'),
            'estado' => $request->get('estado'),
            'ambiente' => $request->get('ambiente'),
            'numero_semana' => (int) $request->get('numero_semana'),
        ]);

        return redirect()
            ->route('asistencia.curso.s02.diagnostico', [$curso_programado, 'tipo' => $tipo])
            ->with('flash_message', 'Clase actualizada correctamente.');
    }

    public function destroy($curso_programado, $clase, Request $request)
    {
        if (!user()->puedeRegularizarAsistencia()) {
            abort(403);
        }

        $this->validate($request, [
            'tipo' => 'required',
        ]);

        $tipo = $request->get('tipo');
        list($curso) = $this->resolverCurso($curso_programado, $tipo);
        $clase = $this->resolverClaseDelCurso($clase, $curso);

        try {
            DB::connection('sqlsrv')->transaction(function () use ($clase) {
                $clase->inasistencias()->delete();
                ClaseReprogramada::withTrashed()->where('clase_id', $clase->id)->forceDelete();
                ValidacionAsistencias::where('clase_id', $clase->id)->delete();
                $clase->delete();
            });
        } catch (Exception $e) {
            return redirect()
                ->route('asistencia.curso.s02.diagnostico', [$curso_programado, 'tipo' => $tipo])
                ->with('flash_error', 'No se pudo eliminar la clase. Verifique dependencias: ' . $e->getMessage());
        }

        return redirect()
            ->route('asistencia.curso.s02.diagnostico', [$curso_programado, 'tipo' => $tipo])
            ->with('flash_message', 'Clase eliminada correctamente.');
    }

    protected function resolverCurso($curso_programado, $tipo)
    {
        if ($tipo == 'App\CursoProgramado') {
            $curso = CursoProgramado::findOrFail($curso_programado);
            $trabajador = Trabajador::findOrFail($curso->TrabajadorTeoria);
        } elseif ($tipo == 'App\CursoProgramadoGrupo') {
            $curso = CursoProgramadoGrupo::findOrFail($curso_programado);
            $trabajador = Trabajador::findOrFail($curso->Trabajador);
        } else {
            abort(422, 'Tipo de curso no válido');
        }

        return [$curso, $trabajador, $tipo];
    }

    /**
     * La grilla agrupa por asignatura+sección (teoría y práctica juntas),
     * así que no exigimos el mismo curso_programado_id/type de la URL.
     */
    protected function resolverClaseDelCurso($claseId, $curso)
    {
        $clase = Clases::with('sesion')->findOrFail($claseId);
        $sesion = $clase->sesion;
        $cursoClase = $sesion ? $sesion->curso_programado : null;

        if (!$sesion || !$cursoClase) {
            abort(404, 'La clase no pertenece al curso indicado');
        }

        $curso_igual = $cursoClase->datoscurso->id == $curso->datoscurso->id;
        $seccion_igual = $cursoClase->Seccion == $curso->Seccion;

        if (!$curso_igual || !$seccion_igual) {
            abort(404, 'La clase no pertenece al curso indicado');
        }

        return $clase;
    }

    protected function agruparClases($curso, Trabajador $trabajador)
    {
        $cronogramas = $trabajador->sesiones()->orderBy('id', 'ASC')
            ->with(['curso_programado', 'clases.inasistencias'])
            ->where('semestre', $curso->Semestre)
            ->get();

        $cronogramas = $cronogramas->filter(function ($cronograma) use ($curso) {
            $curso_igual = $cronograma->curso_programado->datoscurso->id == $curso->datoscurso->id;
            $seccion_igual = $cronograma->curso_programado->Seccion == $curso->Seccion;

            return $curso_igual && $seccion_igual;
        });

        $clases = collect();
        foreach ($cronogramas as $cronograma) {
            $num_clases_sesion = $cronograma->clases->count();
            foreach ($cronograma->clases as $clase) {
                $clase->curso_programado = $cronograma->curso_programado;
                $clase->sesion_numero = $cronograma->numero_sesion;
                $clase->horas = $cronograma->numero_horas;
                $clase->num_clases_sesion = $num_clases_sesion;
                $clase->num_inasistencias = $clase->inasistencias->count();
                $clases->push($clase);
            }
        }

        $clases = $clases->sortBy('numero_semana')->groupBy('numero_semana');
        $clases->transform(function ($semana) {
            return $semana->sortBy('sesion_id');
        });

        return $clases;
    }
}
