<?php

namespace App\Http\Controllers\Web\Departamento;

use App\CursoProgramado;
use App\DepartamentoAcademico;
use App\Models\Asistencia\Sesiones;
use App\Semestre;
use App\Trabajador;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use PDF;

class AsistenciaController extends Controller
{
    use AsignaVariables;

    public function show($departamento, $semestre, Request $request)
    {
        
        abort(403, 'Reporte en mantenimiento');

        $asistencias = DB::connection('sqlsrv')->select('asistencia.kv_departamento_uso_asistencia ? ,?', [$departamento, $semestre]);
        $asistencias = $this->convierteConsultaAObjeto($asistencias);
        $semestres = Semestre::all();
        $tdocentes = $asistencias->count();
        if ($tdocentes == 0) {
            $tdocentes = 1;
        }
        $tdocentesusan = $asistencias->filter(function ($a) {
            return $a->ASISTENCIAS_REGISTRADAS > 0;
        });
        $tdocentesusan = $tdocentesusan->count();
        $tdocentesnousan = $asistencias->filter(function ($a) {
            return $a->ASISTENCIAS_REGISTRADAS <= 0;
        });
        $tdocentesnousan = $tdocentesnousan->count();
        $departamentos = user()->departamentos;
        $resumen_estadistico = collect([
            ['value' => $tdocentesusan, 'name' => 'Usan registro de asistencia'],
            ['value' => $tdocentesnousan, 'name' => 'No usan registro de asistencia']]);
        $titulos = collect(['Usan registro de asistencia', 'No usan registro de asistencia']);
        $departamento = user()->departamentos()->findOrFail($departamento);
        if ($request->has('pdf')) {
            return PDF::loadView('app.departamento.asistencia.print', compact('asistencias', 'semestres', 'departamentos', 'departamento', 'tdocentes', 'tdocentesusan', 'tdocentesnousan'))->stream();
        }
        return view('app.departamento.asistencia.show', compact('asistencias', 'semestres', 'departamentos', 'tdocentes', 'tdocentesusan', 'tdocentesnousan', 'resumen_estadistico', 'titulos'));
    }

    public function index($semestre, Request $request)
    {
        $asistencias = DB::connection('sqlsrv')->select('asistencia.kv_departamento_uso_asistencia_general ?', [$semestre]);
        $asistencias = $this->convierteConsultaAObjeto($asistencias);
        $semestres = Semestre::all();
        $tdocentes = $asistencias->sum('num_docentes');
        $tdocentesusan = $asistencias->sum('usan_asistencia');
        $tdocentesnousan = $asistencias->sum('no_usan_asistencia');
        $resumen_estadistico = collect([
            ['value' => $tdocentesusan, 'name' => 'Usan registro de asistencia'],
            ['value' => $tdocentesnousan, 'name' => 'No usan registro de asistencia']]);
        $titulos = collect(['Usan registro de asistencia', 'No usan registro de asistencia']);

        if ($request->has('pdf')) {
            return PDF::loadView('app.departamento.asistencia.print_consolidado', compact('asistencias', 'semestres', 'tdocentes', 'tdocentesusan', 'tdocentesnousan'))->stream();
        }
        return view('app.departamento.asistencia.index', compact('asistencias', 'semestres', 'tdocentes', 'tdocentesusan', 'tdocentesnousan', 'resumen_estadistico', 'titulos'));
    }

    public function ver_detalle($departamento, $semestre, $trabajador)
    {

        $trabajador = Trabajador::findOrFail($trabajador);
        $sesiones = $trabajador->sesiones()->where('semestre', $semestre)->get();

        $sesiones->load('curso_programado');
        $sesiones->each(function ($sesion) {
            return $sesion->curso_programado->load('datoscurso');
        });
        $cursos = $sesiones->groupBy('curso_programado.datoscurso.id');

        return view('app.departamento.asistencia.detalle', compact('semestre', 'trabajador', 'cursos'));
    }

}
