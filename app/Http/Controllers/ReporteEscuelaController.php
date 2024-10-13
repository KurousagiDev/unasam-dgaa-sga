<?php

namespace App\Http\Controllers;

use DB;
use App\Foto;
use App\Alumno;
use App\Silabo;
use App\Escuela;
use App\Formula;
use App\Semestre;
use Carbon\Carbon;
use App\Rendimiento;

use Illuminate\Http\Request;
use Chumper\Zipper\Facades\Zipper;
use Illuminate\Support\Facades\Storage;

class ReporteEscuelaController extends Controller
{
    public function desaprobados(Request $request)
    {
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();

        $semestre = $this->inicializarSemestre($request);

        $escuela = $request->has('escuela') ? $request->get('escuela') : $escuelas->first()->id;
        $escuela = Escuela::findOrFail($escuela);

        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_reportes_alumnmos_riesgo_academico ?, ?', [$semestre, $escuela->id]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);

        return view('pages.reportes.veces', compact('escuelas', 'escuela', 'semestres', 'semestre', 'alumnos'));
    }
    public function egresados(Request $request)
    {
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();

        $semestre = $this->inicializarSemestre($request);

        $escuela = $request->has('escuela') ? $request->get('escuela') : $escuelas->first()->id;
        $escuela = Escuela::findOrFail($escuela);

        $egresados = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_egresados ?, ?', [$semestre, $escuela->id]);
        $egresados = $this->convierteConsultaAObjeto($egresados);

        return view('app.escuela.reportes.egresados', compact('escuelas', 'escuela', 'semestres', 'semestre', 'egresados'));
    }

    public function riesgo_desercion(Request $request)
    {
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();

        $semestre = $this->inicializarSemestre($request);

        $escuela = $request->has('escuela') ? $request->get('escuela') : $escuelas->first()->id;
        $escuela = Escuela::findOrFail($escuela);

        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_riesgo_desercion ?, ?', [$semestre, $escuela->id]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);

        return view('app.escuela.reportes.riesgo_desercion', compact('escuelas', 'escuela', 'semestres', 'semestre', 'alumnos'));
    }


    public function suspendidos(Request $request)
    {
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();

        $semestre = $this->inicializarSemestre($request);

        $escuela = $request->has('escuela') ? $request->get('escuela') : $escuelas->first()->id;
        $escuela = Escuela::findOrFail($escuela);

        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_suspendidos ?, ?', [$semestre, $escuela->id]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);

        return view('app.escuela.reportes.suspendidos', compact('escuelas', 'escuela', 'semestres', 'semestre', 'alumnos'));
    }


    public function separados(Request $request)
    {
        list($escuelas, $semestres) = $this->inicializarSelectorEscuelas();

        $semestre = $this->inicializarSemestre($request);

        $escuela = $request->has('escuela') ? $request->get('escuela') : $escuelas->first()->id;
        $escuela = Escuela::findOrFail($escuela);

        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_separados ?, ?', [$semestre, $escuela->id]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);

        return view('app.escuela.reportes.separados', compact('escuelas', 'escuela', 'semestres', 'semestre', 'alumnos'));
    }

    public function alumnos_escuela(Request $request)
    {
        if ($request->wantsJson() || $request->ajax()) {
            $escuela = $request->has('escuela') ? $request->get('escuela') : '25';

            $alumnos = $this->getAlumnos($escuela);

            array_map(function ($alumno) {
                $alumno['NombreCompleto'] = encode($alumno['NombreCompleto']);
                $alumno['Direccion'] = encode($alumno['Direccion']);
                return $alumno;
            }, $alumnos);

            return response([
                'alumnos' => $alumnos
            ], 200);
        }
        return view('pages.admin.fotos')->withEscuelas(user()->escuelas->load('facultad'));
    }

    public function fotos(Request $request)
    {
        if ($request->wantsJson() || $request->ajax()) {
            $escuela = $request->has('escuela') ? $request->get('escuela') : '25';
            $alumnos = $this->getAlumnosConFoto($escuela);
            return response([
                'alumnos' => $alumnos
            ], 200);
        }
        $semestres = Foto::select('semestre')->distinct()->lists('semestre');
        return view('pages.admin.fotos')->withEscuelas(user()->escuelas->load('facultad'))
            ->withSemestres($semestres);
    }

    public function fotos_general(Request $request)
    {
        $criterio = request()->has('q') ? request()->get('q') : '.';

        $revisado = $request->has('revisado') ? $request->get('revisado') : '0';
        $correcto = $request->has('correcto') ? $request->get('correcto') : '0';
        //->where('foto_correcta', $correcto)
        $alumnos = Foto::where('semestre', config('settings')->semestre)
            ->where('alumno_id', 'LIKE', '%' . $criterio . '%')
            ->where('revisado', $revisado)->paginate(20);
        //  dd($alumnos->items());
        $alumnos->load('alumno');
        $alumnos->transform(function ($alumno) {
            $alumno->alumno->NombreCompleto = encode($alumno->alumno->NombreCompleto);
            $alumno->alumno->Direccion = encode($alumno->alumno->Direccion);
            return $alumno;
        });
        return view('pages.admin.fotos_general', compact('alumnos'));
    }
    public function recibos(Escuela $escuela, Request $request)
    {
        $semestre = $this->inicializarSemestre();
        $storage = Storage::disk('vouchers');

        $archivos = $storage->allFiles('new');
        $storage->delete($archivos);

        $recibos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_vouchers_semestre_index ?,?', [$escuela->id, $semestre]);
        foreach ($recibos as $recibo) {
            try {
                if ($storage->exists($recibo->archivo)) {
                    $storage->copy($recibo->archivo, 'new/' . $recibo->archivo);
                }
            } catch (Exception $e) {
            }
        }
        $name = $request->has('name') ? $request->get('name') : 'recibos - ' . $escuela->nombre . ' - ' . Carbon::now()->timestamp;

        $files = glob('res/vouchers/new/');
        Zipper::make('res/vouchers/alumnos/' . $name . '/new/' . $name . '.zip')->add($files)->close();

        return redirect('res/vouchers/alumnos/' . $name . '/new/' . $name . '.zip');

    }


    public function silabo(Escuela $escuela)
    {
        $silabos = Silabo::where('semestre', config('settings')->semestre)->where('escuela_id', $escuela->id)->get();

        return view('pages.reportes.silabo', compact('silabos', 'escuela'));
    }

    public function formula(Escuela $escuela)
    {
        $formulas = Formula::where('semestre', config('settings')->semestre)->where('escuela_id', $escuela->id)->get();

        return view('pages.reportes.formula', compact('formulas'));
    }


    public function reporteConsolidado(Escuela $escuela, $semestre)
    {
        $sede = '01';
        $cursos = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_consolidado_aarobados ?,?,?', [
            $sede,
            $semestre,
            $escuela->escuela_id
        ]));

        $cursos->map(function ($curso) {
            $curso->curso = encode($curso->curso);
            return $curso;
        });

        $escuelas = user()->escuelas;
        $semestres = Semestre::select('Semestre')->orderBy('Semestre', 'Desc')->get();

        return view('app.escuela.reportes.consolidado_aprobados', compact('cursos', 'escuelas', 'semestres', 'escuela', 'semestre'));

    }

    /**
     * Devuela la lista de alumnos que desaprobaron cursos un número de veces
     *
     * @param $escuela
     * @param $veces
     * @return mixed
     */
    private function getAlumnosDesaprobadosVeces($escuela, $veces)
    {
        return DB::connection('sqlsrv')->select('EXEC kw_alumnos_numero_veces_20162 ?,?', [$veces, sprintf('%02d', $escuela)]);
    }

    /**
     * @param $escuela
     * @param $veces
     * @return mixed
     */
    private function getAlumnos($escuela)
    {
        $alumnos = Rendimiento::where('Semestre', config('settings')->semestre)->where('Escuela', $escuela)
            ->select('Alumno')->distinct()->lists('Alumno');

        $alumnos = Alumno::whereIn('Alumno', $alumnos)->get()->toArray();
        //  dd($alumnos);
        return $alumnos;
    }

    /**
     * @param $escuela
     * @return mixed
     */
    private function getAlumnosConFoto($escuela)
    {

        $fotos = Foto::where('semestre', config('settings')->semestre)->select('alumno_id')
            ->lists('alumno_id');

        $alumnos = Rendimiento::where('Semestre', config('settings')->semestre)->where('Escuela', $escuela)
            ->whereIn('Alumno', $fotos)
            ->select('Alumno')->distinct()->lists('Alumno');

        $alumnos = Alumno::whereIn('Alumno', $alumnos)->with([
            'fotos' => function ($query) {
                $query->where('semestre', '=', config('settings')->semestre);
            }
        ])->get()->toArray();

        array_map(function ($alumno) {
            $alumno['NombreCompleto'] = encode($alumno['NombreCompleto']);
            $alumno['Direccion'] = encode($alumno['Direccion']);
            return $alumno;
        }, $alumnos);
        return $alumnos;
    }
}
