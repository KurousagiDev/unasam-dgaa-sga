<?php

namespace Certificados\Http\Controllers;

use App\Alumno;
use Certificados\Models\Certificado;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Http\Request;
use Certificados\Services\DigitalSignatureService;

use App\Http\Controllers\Controller;

/**
 * Controlador para gestionar certificados de pregrado
 */
class PregradoController extends Controller
{
    /**
     * Muestra la página principal de búsqueda de alumnos para certificados
     * 
     * @param Request $request La solicitud HTTP que puede contener:
     *                        - q: Criterio de búsqueda (mínimo 4 caracteres)
     *                        - a: Filtro de alumnos activos (true/false)
     * @return \Illuminate\View\View Vista con los resultados de la búsqueda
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
        return view('certificados::app.pregrado.index', compact('criterio', 'resultados', 'activos'));
    }

    /**
     * Muestra el detalle de un alumno y sus cursos para generar certificado
     * 
     * @param Alumno $alumno Modelo del alumno seleccionado
     * @return \Illuminate\View\View Vista con los detalles del alumno y sus cursos
     */
    public function show(Alumno $alumno)
    {
        $numero = Certificado::where('tipo', 'pregrado_2026')->max('numero') + 1;

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_certificado_show ?,?', [$alumno->alumno, $alumno->escuela->id]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        return view('certificados::app.pregrado.show', compact('alumno', 'cursos', 'numero'));
    }

    /**
     * Genera e imprime el certificado de estudios del alumno
     * 
     * @param Alumno $alumno Modelo del alumno
     * @param Request $request La solicitud HTTP que puede contener:
     *                        - numero: Número del certificado
     *                        - con_equivalencias: Si se deben incluir equivalencias
     *                        - con_horas: Si se debe incluir horas de clase
     *                        - con_dni: Si se debe imprimir el DNI
     * @return \Illuminate\Http\Response PDF del certificado
     */
    public function imprimir(Alumno $alumno, Request $request)
    {
        $numero = $request->get('numero');
        $con_dni = $request->get('con_dni') == 'true';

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
        $cursos = [
            'primera_mitad' => $cursos_all->where('mitad', true),
            'segunda_mitad' => $cursos_all->where('mitad', false)
        ];

        $certificado = new Certificado();
        $certificado->alumno_id = $alumno->id;
        $certificado->uuid = $alumno->id . '_' . Carbon::now()->timestamp . '_' . $numero;
        $certificado->numero = $numero;
        $certificado->tipo = 'pregrado_2026';
        $certificado->nivel = 'pregrado';
        $certificado->anio = config('settings.anio');
        $certificado->cursos = count($cursos);
        $certificado->save();

        $view = 'print';
        if ($request->has('con_horas')) {
            $view = 'print_horas';
        }

        $pdf = PDF::loadView('certificados::app.pregrado.' . $view, compact('alumno', 'cursos', 'numero', 'certificado', 'cursos_all', 'con_dni'))
            ->setOption('margin-bottom', '5')->setPaper('A4');

        $pdf->save('res/certificados/' . $certificado->uuid . '.pdf', true);

        return $pdf->stream();
    }

    /**
     * Genera e imprime el certificado de estudios del alumno (versión digital de plantilla)
     *
     * @param Alumno $alumno Modelo del alumno
     * @param Request $request La solicitud HTTP que puede contener:
     *                        - numero: Número del certificado
     *                        - con_equivalencias: Si se deben incluir equivalencias
     *                        - con_dni: Si se debe imprimir el DNI
     * @return \Illuminate\Http\Response PDF del certificado
     */
    public function imprimirDigital(Alumno $alumno, Request $request)
    {
        $numero = $request->get('numero');
        $con_dni = $request->get('con_dni') == 'true';

        $procedimiento = 'kw_certificado_show';

        if ($request->has('con_equivalencias') && $request->get('con_equivalencias') == 'true') {
            $procedimiento = 'kw_certificado_show_equivalencias';
        }

        $cursos_all = DB::connection('sqlsrv')->select('EXEC sga.' . $procedimiento . ' ?,?', [$alumno->alumno, $alumno->escuela->id]);
        $cursos_all = $this->convierteConsultaAObjeto($cursos_all)->values();

        $cursos_all->map(function ($c, $i) {
            if ($i < 37) {
                return $c->mitad = true;
            }
            return $c->mitad = false;
        });
        $cursos = [
            'primera_mitad' => $cursos_all->where('mitad', true),
            'segunda_mitad' => $cursos_all->where('mitad', false)
        ];

        $certificado = new Certificado();
        $certificado->alumno_id = $alumno->id;
        $certificado->uuid = $alumno->id . '_' . Carbon::now()->timestamp . '_' . $numero;
        $certificado->numero = $numero;
        $certificado->tipo = 'pregrado_2026';
        $certificado->nivel = 'pregrado';
        $certificado->anio = config('settings.anio');
        $certificado->cursos = count($cursos);
        $certificado->save();

        $pdf = PDF::loadView('certificados::app.pregrado.print_digital', compact('alumno', 'cursos', 'numero', 'certificado', 'cursos_all', 'con_dni'))
            ->setOption('margin-bottom', '5')->setPaper('A4');

        $pdf->save('res/certificados/' . $certificado->uuid . '.pdf', true);

        return $pdf->stream();
    }

    /**
     * Elimina un certificado del sistema
     * 
     * @param Certificado $certificado Modelo del certificado a eliminar
     * @return void
     */
    public function destroy(Certificado $certificado)
    {
        $certificado->delete();
    }

    /**
     * Redirige a la vista del certificado PDF
     * 
     * @param Certificado $certificado Modelo del certificado a visualizar
     * @return \Illuminate\Http\RedirectResponse Redirección al archivo PDF
     */
    public function view(Certificado $certificado)
    {
        return redirect('/res/certificados/' . $certificado->uuid . '.pdf');
    }

    /**
     * Verifica y descarga un certificado mediante su UUID
     * 
     * @param string $uuid Identificador único del certificado
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse Descarga del archivo PDF
     */
    public function verificar($uuid)
    {
        $certificado = Certificado::where('uuid', $uuid)->firstOrFail();
        $archivo = public_path('res/certificados/' . $certificado->uuid . '.pdf');
        return response()->stream(function () use ($archivo) {
            echo file_get_contents($archivo);
        }, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $certificado->uuid . '.pdf"',
        ]);
    }

    /**
     * Obtiene todos los certificados de pregrado ordenados por número
     * 
     * @return \Illuminate\View\View Vista con la lista de certificados
     */
    public function getAll()
    {
        $certificados = Certificado::where('tipo', 'pregrado_2026')->orderBy('numero', 'desc')->get();
        return view('certificados::app.pregrado.all', compact('certificados'));
    }

    /**
     * Obtiene los años disponibles para filtrar certificados
     * 
     * @return array Array con los años disponibles y el año actual
     */
    public function getAnios()
    {
        $anios = Certificado::where('nivel', 'pregrado')->select('anio')->distinct('anio')->orderBy('anio')->get()->pluck('anio');
        $anio = config('settings.anio');
        return compact('anios', 'anio');
    }

    /**
     * Obtiene los certificados filtrados por año
     * 
     * @param Request $request La solicitud HTTP que debe contener:
     *                        - anio: Año para filtrar los certificados
     * @return array Array con los certificados del año especificado
     */
    public function getCertificados(Request $request)
    {
        $certificados = Certificado::select('certificados.certificados.*', 'Alumno.NombreCompleto as nombre_completo', 'Alumno.Alumno as codigo')
            ->join('Alumno', 'Alumno.id', '=', 'certificados.certificados.alumno_id')
            ->where('nivel', 'pregrado')->where('anio', $request->get('anio'))
            ->orderBy('numero', 'desc')->get();
        return compact('certificados');
    }
}
