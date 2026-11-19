<?php

namespace Certificados\Http\Controllers;

use App\Models\Posgrado\Alumno;
use Certificados\Models\Certificado;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Helpers\NumerosEnLetras;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

/**
 * Controlador para gestionar los certificados de posgrado
 */
class PosgradoController extends Controller
{
    /**
     * Obtiene todos los certificados de posgrado del año 2026
     * 
     * @return \Illuminate\View\View Vista que muestra la lista de certificados
     */
    public function getAll()
    {
        $certificados = Certificado::where('tipo','posgrado_2026')->latest()->get();
        return view('certificados::app.posgrado.all', compact('certificados'));
    }

    /**
     * Obtiene los años disponibles para los certificados de posgrado
     * 
     * @return array Array con los años disponibles y el año actual configurado
     */
    public function getAnios()
    {
        $anios = Certificado::where('nivel','posgrado')->select('anio')->distinct('anio')->orderBy('anio')->get()->pluck('anio');
        $anio = config('settings.anio');
        return compact('anios', 'anio');
    }

    /**
     * Obtiene los certificados de posgrado filtrados por año
     * 
     * @param Request $request Solicitud HTTP que contiene el año a filtrar
     * @return array Array con los certificados encontrados
     */
    public function getCertificados(Request $request)
    {
        $certificados = Certificado::where('nivel','posgrado')->where('anio', $request->get('anio'))
        ->with('alumnopg.persona')->latest()->get();
        return compact('certificados');
    }

    /**
     * Muestra la página principal de búsqueda de alumnos de posgrado
     * 
     * @param Request $request Solicitud HTTP que puede contener criterios de búsqueda
     * @return \Illuminate\View\View Vista con los resultados de la búsqueda
     * @throws \Illuminate\Validation\ValidationException Si el criterio de búsqueda es menor a 4 caracteres
     */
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

        return view('certificados::app.posgrado.index', compact('criterio', 'resultados', 'activos'));
    }

    /**
     * Muestra la vista detallada de un alumno de posgrado con sus cursos y notas
     * 
     * @param Alumno $alumno Modelo del alumno a mostrar
     * @return \Illuminate\View\View Vista con los detalles del alumno
     */
    public function show(Alumno $alumno)
    {
        $numero = Certificado::where('tipo', 'posgrado_2026')->max('numero') + 1;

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

        return view('certificados::app.posgrado.show', compact('alumno', 'cursos', 'numero', 'resumen'));
    }

    /**
     * Genera e imprime el certificado de posgrado para un alumno
     * 
     * @param Alumno $alumno Modelo del alumno
     * @param Request $request Solicitud HTTP que contiene el número de certificado
     * @return \Barryvdh\Snappy\Pdf\Pdf PDF del certificado generado
     */
    public function imprimir(Alumno $alumno, Request $request)
    {
        $numero = $request->get('numero');
        $con_dni = $request->get('con_dni') == 'true';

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
        $certificado->tipo = 'posgrado_2026';
        $certificado->nivel = 'posgrado';
        $certificado->anio = config('settings.anio');
        $certificado->cursos = $cursos->count();
        $certificado->save();

        $pdf = PDF::loadView('certificados::app.posgrado.print', compact('alumno', 'cursos', 'numero', 'certificado', 'cursos_all', 'resumen', 'con_dni'))
            ->setOption('margin-bottom', '5')->setPaper('A4');
        $pdf->save('res/certificados/' . $certificado->uuid . '.pdf', true);

        return $pdf->stream();
    }

    /**
     * Elimina un certificado de posgrado
     * 
     * @param Certificado $certificado Modelo del certificado a eliminar
     * @return void
     */
    public function destroy(Certificado $certificado)
    {
        $certificado->delete();
    }

    /**
     * Redirige a la vista del PDF del certificado
     * 
     * @param Certificado $certificado Modelo del certificado a visualizar
     * @return \Illuminate\Http\RedirectResponse Redirección al archivo PDF
     */
    public function view(Certificado $certificado)
    {
        return redirect('/res/certificados/' . $certificado->uuid . '.pdf');
    }
}
