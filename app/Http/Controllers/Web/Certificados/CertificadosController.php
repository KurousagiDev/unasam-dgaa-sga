<?php

namespace App\Http\Controllers\Web\Certificados;

use App\Alumno;
use App\Models\Certificados\Certificado;
use Carbon\Carbon;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CertificadosController extends Controller
{

    public function getAll()
    {
        $certificados = Certificado::where('tipo', 'pregrado_2025')->latest()->get();
        return view('certificaciones.alumnos.all', compact('certificados'));
    }


    public function getAnios()
    {
        $anios = Certificado::where('nivel', 'pregrado')->select('anio')->distinct('anio')->orderBy('anio')->get()->pluck('anio');
        $anio = config('settings.anio');
        return compact('anios', 'anio');
    }
    public function getCertificados(Request $request)
    {
        $certificados = Certificado::select('certificados.certificados.*', 'Alumno.NombreCompleto as nombre_completo', 'Alumno.Alumno as codigo')
            ->join('Alumno', 'Alumno.id', '=', 'certificados.certificados.alumno_id')
            ->where('nivel', 'pregrado')->where('anio', $request->get('anio'))
            ->latest()->get();
        //$certificados = $this->ConvierteModelosAObjeto($certificados);
        return compact('certificados');
    }


    public function index(Request $request)
    {

        $this->validate($request, [
            'q' => 'min:4'
        ]);

        $criterio = $request->has('q') ? $request->get('q') : '';
        $activos = ($request->has('a') && $request->get('a') == 'true') || !$request->has('a') ? true : false;
        $resultados = [];

        if ($request->has('q')) {
            DB::enableQueryLog();
            $resultados = Alumno::select('alumno', 'NombreCompleto', 'Activo', 'Escuela', 'Dni', 'Varon')
                ->where('alumno', 'LIKE', '%' . $criterio . '%')
                ->orWhere('NombreCompleto', 'LIKE', '%' . decode($criterio) . '%')
                ->orWhere('Dni', 'LIKE', '%' . decode($criterio) . '%')
                ->get()
                ->whereInLoose('Escuela', user()->escuelas()->pluck('id')->toArray());
            $time = array_get(DB::getQueryLog(), '0.time');
            DB::disableQueryLog();
            $time = number_format(($time / 1000), 2);

            if ($activos) {
                $resultados = $resultados->where('Activo', 1);
            }

            $resultados->map(function ($resultado) {
                return $resultado->nombre = $resultado->NombreCompleto;
            });
        }
        return view('certificaciones.alumnos.index', compact('criterio', 'resultados', 'activos'));
    }

    public function show(Alumno $alumno)
    {
        $numero = Certificado::where('tipo', 'pregrado_2025')->max('numero') + 1;
        
        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_certificado_show ?,?', [$alumno->alumno, $alumno->escuela->id]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        return view('certificaciones.alumnos.show', compact('alumno', 'cursos', 'numero'));
   /*     return PDF::loadView('certificaciones.alumnos.show', compact('alumno', 'cursos', 'numero'))
            ->setOption('margin-bottom', '5')->setPaper('A4')->stream();*/
    }

    public function imprimir(Alumno $alumno, Request $request)
    {
        $numero = $request->get('numero');

        $procedimiento = 'kw_certificado_show';

        if ($request->has('con_equivalencias') && $request->get('con_equivalencias') == 'true') {
            $procedimiento = 'kw_certificado_show_equivalencias';
        }

        $cursos_all = DB::connection('sqlsrv')->select('EXEC sga.' . $procedimiento . ' ?,?', [$alumno->alumno, $alumno->escuela->id]);
        $cursos_all = $this->convierteConsultaAObjeto($cursos_all)->values();

        $cursos_all->map(function ($c, $i) {
            if ($i < 39) {
                return $c->mitad = true;
            }
            return $c->mitad = false;
        });
        $cursos = collect();
        $cursos->primera_mitad = $cursos_all->where('mitad', true);
        $cursos->segunda_mitad = $cursos_all->where('mitad', false);

        $certificado = new Certificado();
        $certificado->alumno_id = $alumno->id;
        $certificado->uuid = $alumno->id . '_' . Carbon::now()->timestamp . '_' . $numero;
        $certificado->numero = $numero;
        $certificado->tipo = 'pregrado_2025';
        $certificado->nivel = 'pregrado';
        $certificado->anio = config('settings.anio');
        $certificado->cursos = $cursos->count();
        $certificado->save();

        $view = 'print';
        if ($request->has('con_horas')) {
            $view = 'print_horas';
        }
        // return view('certificaciones.alumnos.'.$view, compact('alumno', 'cursos', 'numero', 'certificado', 'cursos_all'));

        $pdf = PDF::loadView('certificaciones.alumnos.' . $view, compact('alumno', 'cursos', 'numero', 'certificado', 'cursos_all'))
            ->setOption('margin-bottom', '5')->setPaper('A4');
        $pdf->save('res/certificados/' . $certificado->uuid . '.pdf', true);

        return $pdf->stream();
    }

    public function destroy(Certificado $certificado)
    {
        $certificado->delete();

        //return back();
    }

    public function view(Certificado $certificado)
    {
        return redirect('/res/certificados/' . $certificado->uuid . '.pdf');
    }
    public function verificar($uuid)
    {
        $certificado = Certificado::where('uuid', $uuid)->firstOrFail();
        $archivo = public_path('res/certificados/' . $certificado->uuid . '.pdf');
        return response()->file($archivo);
    }
}
