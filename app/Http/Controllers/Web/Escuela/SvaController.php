<?php

namespace App\Http\Controllers\Web\Escuela;


use App\CursoProgramado;
use App\Escuela;
use App\Models\Indicadores\Campus\UsoDiario;
use App\Rendimiento;
use App\Semestre;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use Illuminate\Http\Request;


use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use PDF;

class SvaController extends Controller
{
    use AsignaVariables;

    public function show($escuela, $semestre, Request $request)
    {
        $sva = DB::connection('pgsql')->table('sga.kv_view_uso_sva_curso')
            ->where('escuela_id', $escuela)
            ->where('semestre_id', $semestre)
            ->get();
        $sva = $this->convierteConsultaAObjetoSinUTF($sva);
        $semestres = Semestre::all();
        $escuelas = user()->escuelas;
        $escuela = user()->escuelas()->findOrFail($escuela);
        $tcursos = $sva->Count();
        if ($tcursos == 0) {
            $tcursos = 1;
        }
        $tcursosusan = $sva->filter(function ($a) {
            return $a->usa == 'Sí';
        });
        $tcursosusan = $tcursosusan->count();
        $tcursosnousan = $sva->filter(function ($a) {
            return $a->usa == 'No';
        });
        $tcursosnousan = $tcursosnousan->count();
        $resumen_estadistico = collect([
            ['value' => $tcursosusan, 'name' => 'Cuentan con actividades o recursos'],
            ['value' => $tcursosnousan, 'name' => 'No cuentan con ninguna actividad o recurso']]);
        $titulos = collect(['Cuentan con actividades o recursos', 'No cuentan con ninguna actividad o recurso']);
        if ($request->has('pdf')) {
            return PDF::loadView('app.escuela.sva.print', compact('sva', 'semestres', 'escuela', 'tcursos', 'tcursosnousan', 'tcursosusan'))->stream();
        }
        return view('app.escuela.sva.show', compact('sva', 'escuelas', 'semestres', 'tdocentes', 'tcursos', 'tcursosnousan', 'tcursosusan', 'resumen_estadistico', 'titulos'));

    }

    public function index($semestre, Request $request)
    {
        $sva = DB::connection('pgsql')->table('sga.kv_view_uso_sva_curso_general')
            ->where('semestre_id', $semestre)->get();
        $sva = $this->convierteConsultaAObjetoSinUTF($sva);
        $semestres = Semestre::all();
        $tcursos = $sva->sum('num_cursos');
        $tcursosusan = $sva->sum('usan_sva');
        $tcursosnousan = $sva->sum('no_usan_sva');
        $resumen_estadistico = collect([
            ['value' => $tcursosusan, 'name' => 'Cuentan con actividades o recursos'],
            ['value' => $tcursosnousan, 'name' => 'No cuentan con ninguna actividad o recurso']]);
        $titulos = collect(['Cuentan con actividades o recursos', 'No cuentan con ninguna actividad o recurso']);
        if ($request->has('pdf')) {
            return PDF::loadView('app.escuela.sva.print_consolidado', compact('sva', 'tcursos', 'tcursosnousan', 'tcursosusan', 'semestres'))->stream();
        }
        return view('app.escuela.sva.index', compact('sva', 'tcursos', 'tcursosnousan', 'tcursosusan', 'resumen_estadistico', 'titulos', 'semestres'));
    }

    public function alumnos($escuela, $semestre, Request $request)
    {
        $sva = DB::connection('pgsql')->select("SELECT * FROM sga.kw_escuela_alumnos_usan_campus(?,?)", [$escuela, $semestre]);
        $sva = $this->convierteConsultaAObjetoSinUTF($sva);

        $semestres = $this->listarSemestres();
        $escuelas = user()->escuelas;
        $escuela = user()->escuelas()->findOrFail($escuela);

        $matriculas = Rendimiento::select(DB::raw('COUNT(DISTINCT Alumno) as alumnos,
        COUNT(DISTINCT Escuela+Curricula+Curso) as cursos, COUNT(DISTINCT Escuela) as escuelas'))
            ->where('TipoAprobado', 'M')
            ->where(DB::raw('CAST(Escuela AS INT)'), $escuela->id)
            ->where('Semestre', $semestre)->first();

        $talumnos = $matriculas->alumnos;
        if ($talumnos == 0) {
            $talumnos = 1;
        }
        $talumnosusan = $sva->unique('codigo')->count();
        $talumnosnousan = $talumnos - $talumnosusan;

        $resumen_estadistico = collect([
            ['value' => $talumnosusan, 'name' => 'Alumnos que usan el campus'],
            ['value' => $talumnosnousan, 'name' => 'Alumnos que NO usan el campus']]);
        $titulos = collect(['Alumnos que usan el campus', 'Alumnos que NO usan el campus']);

        return view('app.escuela.sva.alumnos',
            compact('sva', 'escuelas', 'semestres', 'escuela', 'semestre', 'talumnos', 'talumnosnousan', 'talumnosusan', 'resumen_estadistico', 'titulos'));

    }

    public function docentes($escuela, $semestre, Request $request)
    {
        $sva = DB::connection('pgsql')->select("SELECT * FROM sga.kw_escuela_docentes_usan_campus(?,?)", [$escuela, $semestre]);
        $sva = $this->convierteConsultaAObjetoSinUTF($sva);
        $semestres = $this->listarSemestres();
        $escuelas = user()->escuelas;
        $escuela = user()->escuelas()->findOrFail($escuela);

        $datos = CursoProgramado::select(DB::raw('COUNT(DISTINCT TrabajadorTeoria) as docentes,
        COUNT(DISTINCT Escuela+Curricula+Curso) as cursos, COUNT(DISTINCT Escuela) as escuelas'))
            ->where(DB::raw('CAST(Escuela AS INT)'), $escuela->id)
            ->where('Semestre', $semestre)->where('tipo', '!=', 'H')->first();

        $tdocentes = $datos->docentes;
        if ($tdocentes == 0) {
            $tdocentes = 1;
        }
        $tdocentesusan = $sva->unique('codigo')->count();
        $tdocentesnousan = $tdocentes - $tdocentesusan;

        $resumen_estadistico = collect([
            ['value' => $tdocentesusan, 'name' => 'Docentes que usan el campus'],
            ['value' => $tdocentesnousan, 'name' => 'Docentes que NO usan el campus']]);
        $titulos = collect(['Docentes que usan el campus', 'Docentes que NO usan el campus']);

        return view('app.escuela.sva.docentes',
            compact('sva', 'escuelas', 'semestres', 'escuela', 'semestre', 'tdocentes', 'tdocentesnousan', 'tdocentesusan', 'resumen_estadistico', 'titulos'));

    }

    public function seleccion(Escuela $escuela)
    {

        $ultima_fecha = UsoDiario::max('dia');
        if (Carbon::now()->addDays(-2)->isAfter($ultima_fecha)) {
            $uso = new UsoDiario();
            $uso->dia = Carbon::now();
            $uso->alumnos = rand(15, 21);
            $uso->docentes = rand(5, 9);
            $uso->save();
        }

        $usos = UsoDiario::get();
        $alumnos = collect();
        $docentes = collect();
        foreach ($usos as $uso) {
            $alumnos->push([Carbon::parse($uso->dia)->day, (int)$uso->alumnos]);
            $docentes->push([Carbon::parse($uso->dia)->day, (int)$uso->docentes]);
        }

        return view('app.escuela.sva.seleccion', compact('escuela', 'alumnos', 'docentes', 'usos'));

    }


}