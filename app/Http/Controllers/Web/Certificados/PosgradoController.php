<?php

namespace App\Http\Controllers\Web\Certificados;

use App\Models\Posgrado\Alumno;
use App\Models\Posgrado\Persona;
use App\Models\Certificados\Certificado;
use Carbon\Carbon;
use DB;
use Helpers\NumerosEnLetras;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class PosgradoController extends Controller
{

    public function getAll()
    {
        $certificados = Certificado::where('tipo','posgrado_2025')->latest()->get();
        return view('certificaciones.posgrado.all', compact('certificados'));

    }

    public function getAnios()
    {
        $anios = Certificado::where('nivel','posgrado')->select('anio')->distinct('anio')->orderBy('anio')->get()->pluck('anio');
        $anio = config('settings.anio');
        return compact('anios', 'anio');
    }
    public function getCertificados(Request $request)
    {
        $certificados = Certificado::where('nivel','posgrado')->where('anio', $request->get('anio'))
        ->with('alumnopg.persona')->latest()->get();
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
            $criterio = strtoupper($criterio);
            $resultados = Alumno::join('personas', 'alumnos.persona_id','=','personas.id')
                ->select('alumnos.id', 'alumnos.codigo', 'personas.apellido_paterno', 'personas.apellido_materno', 'personas.nombre', 'alumnos.curricula_id', 'personas.dni')
                ->where('alumnos.codigo', 'LIKE', '%' . $criterio . '%')
                ->orWhere('personas.apellido_paterno', 'LIKE', '%' . $criterio . '%')
                ->orWhere('personas.apellido_materno', 'LIKE', '%' . $criterio . '%')
                ->orWhere('personas.nombre', 'LIKE', '%' . $criterio . '%')
                ->orWhere('personas.dni', 'LIKE', '%' . $criterio. '%')
                ->orWhere(DB::raw("CONCAT(personas.apellido_paterno, ' ', personas.apellido_materno, ' ', personas.nombre)"), 'LIKE', '%' . $criterio. '%')
                ->with('persona', 'curricula.programa')
                ->get();

            $time = array_get(DB::getQueryLog(), '0.time');
            DB::disableQueryLog();
            $time = number_format(($time / 1000), 2);
        }


        return view('certificaciones.posgrado.index', compact('criterio', 'resultados', 'activos'));
    }

    public function show(Alumno $alumno)
    {
        $numero = Certificado::where('tipo', 'posgrado_2025')->max('numero') + 1;

        $notas = collect(DB::connection('posgrado')->select("SELECT * FROM app.kw_rci_obtener_lista_cursos(?)", [$alumno->id]));

        $cursos = $alumno->curricula->cursos()->orderBy('codigo')->with('ciclo')->get();
        $cursos = $cursos->sortBy('ciclo.romano');
        $cursos->map(function ($curso) use ($notas) {
            $c = $notas->where('curso_id', $curso->id)->first();
            $curso->promedio_final = $c ? $c->promedio_final : 0;
            $curso->valor = $c ? $c->promedio_final * $c->numero_creditos : 0;
            $curso->condicion = $c ? ($c->promedio_final >= 14 ? 'A' : 'D') : '';
            $curso->semestre = $c ? $c->semestre : '';
            $curso->abreviacion_aprobado = $c ? $c->abreviacion_aprobado : '';
            return $curso;
        });
        $resumen = (object)[
            'creditos_obligatorios_aprobados' => $cursos->where('tipo_id', 1)->where('condicion', 'A')->sum('numero_creditos'),
            'creditos_electivos_aprobados' => $cursos->where('tipo_id', 2)->where('condicion', 'A')->sum('numero_creditos'),
            'promedio_ponderado' => $cursos->where('condicion', 'A')->sum('valor')/($cursos->where('condicion', 'A')->sum('numero_creditos')>0?$cursos->where('condicion', 'A')->sum('numero_creditos'):1)
        ];

        return view('certificaciones.posgrado.show', compact('alumno', 'cursos', 'numero', 'resumen'));
 /*       return PDF::loadView('certificaciones.posgrado.show', compact('alumno', 'cursos', 'numero'))
            ->setOption('margin-bottom', '5')->setPaper('A4')->stream();*/
    }

    public function imprimir(Alumno $alumno, Request $request)
    {
        $numero = $request->get('numero');

        $notas = collect(DB::connection('posgrado')->select("SELECT * FROM app.kw_rci_obtener_lista_cursos(?)", [$alumno->id]));
        $letras = new NumerosEnLetras();
        $cursos = $alumno->curricula->cursos()->orderBy('codigo')->with('ciclo')->get();
        $cursos = $cursos->sortBy('ciclo.romano');
        $cursos->map(function ($curso) use ($notas, $letras) {
            $c = $notas->where('curso_id', $curso->id)->first();
            $curso->promedio_final = $c ? $c->promedio_final : 0;
            $curso->valor = $c ? $c->promedio_final * $c->numero_creditos : 0;
            $curso->condicion = $c ? ($c->promedio_final >= 14 ? 'A' : 'D') : '';
            $curso->semestre = $c ? $c->semestre : '';
            $curso->abreviacion_aprobado = $c ? $c->abreviacion_aprobado : '';
            $curso->texto  = $letras->convertir($curso->promedio_final);
            return $curso;
        });
        $resumen = (object)[
            'creditos_obligatorios_aprobados' => $cursos->where('tipo_id', 1)->where('condicion', 'A')->sum('numero_creditos'),
            'creditos_electivos_aprobados' => $cursos->where('tipo_id', 2)->where('condicion', 'A')->sum('numero_creditos'),
            'promedio_ponderado' => $cursos->where('condicion', 'A')->sum('valor')/($cursos->where('condicion', 'A')->sum('numero_creditos')>0?$cursos->where('condicion', 'A')->sum('numero_creditos'):1)
        ];



        $certificado = new Certificado();
        $certificado->alumno_id = $alumno->id;
        $certificado->uuid = $alumno->id . '_' . Carbon::now()->timestamp . '_' . $numero;
        $certificado->numero = $numero;
        $certificado->tipo = 'posgrado_2025';
        $certificado->nivel = 'posgrado';
        $certificado->anio = config('settings.anio');
        $certificado->cursos = $cursos->count();
        $certificado->save();

        $pdf = PDF::loadView('certificaciones.posgrado.print', compact('alumno', 'cursos', 'numero', 'certificado', 'cursos_all', 'resumen'))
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
}
