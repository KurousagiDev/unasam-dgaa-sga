<?php

namespace Certificados\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Cezpdf;
use App\Acta;
use App\Escuela;
use Carbon\Carbon;
use App\Configuracion;
use Helpers\NumerosEnLetras;
use App\Models\Maestros\Semestre;
use App\Http\Controllers\Controller;

/**
 * Controlador para la gestión de actas académicas
 * Maneja la generación y visualización de actas de notas para cursos
 */
class ActasController extends Controller
{
    /**
     * Muestra la vista principal de actas
     */
    public function index()
    {
        return view('certificados::app.actas.index');
    }

    /**
     * Obtiene los datos iniciales para el formulario de actas
     * @return array Datos de escuelas y semestres disponibles
     */
    public function datos()
    {
        $semestres = Semestre::select('Semestre as value', 'Semestre as label')->orderBy('Semestre', 'DESC')->get();
        $semestre = $this->inicializarSemestre();

        $escuelas = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_index ?', [$semestre]);
        $escuelas = $this->convierteConsultaAObjeto($escuelas);

        $escuela = $escuelas->first() ? $escuelas->first()->value : 0;
        return compact('escuelas', 'semestres', 'semestre', 'escuela');
    }

    /**
     * Obtiene la lista de escuelas disponibles para el semestre actual
     * @return array Datos de escuelas y semestre
     */
    public function escuelas()
    {
        $semestre = $this->inicializarSemestre();

        $escuelas = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_index ?', [$semestre]);
        $escuelas = $this->convierteConsultaAObjeto($escuelas);

        $escuela = $escuelas->first() ? $escuelas->first()->value : 0;
        return compact('escuelas', 'semestre', 'escuela');
    }

    /**
     * Genera el PDF del listado maestro de actas para una escuela específica
     * @param Escuela $escuela Escuela seleccionada
     * @return PDF Stream del documento generado
     */
    public function maestro(Escuela $escuela)
    {
        $semestre = $this->inicializarSemestre();
        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_cursos_con_alumnos ?, ?', [$escuela->id, $semestre]);
        $cursos = $this->convierteConsultaAObjeto($cursos);
        return PDF::loadView('certificados::app.actas.maestro', compact('escuela', 'cursos', 'semestre'))->stream();
    }

    /**
     * Obtiene la lista de cursos con su estado de validación
     * @param Escuela $escuela Escuela seleccionada
     * @return array Lista de cursos con información de validación
     */
    public function cursos(Escuela $escuela)
    {
        $semestre = $this->inicializarSemestre();
        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_cursos_con_alumnos ?, ?', [$escuela->id, $semestre]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $actas = Acta::where('aprobado', true)
            ->whereIn('curso_programado_id', $cursos->pluck('curso_programado_id'))
            ->get();
        $actas = $actas->pluck('curso_programado_id')->unique();

        $cursos->map(function ($curso) use ($actas) {
            $curso->validado = $actas->contains($curso->curso_programado_id);
            return $curso;
        });
        return compact('cursos');
    }

    /**
     * Genera el PDF de actas para una escuela específica
     * @param Escuela $escuela Escuela seleccionada
     * @return PDF Stream del documento generado
     */
    public function imprimir(Escuela $escuela)
    {
        $semestre = $this->inicializarSemestre();
        $solo_validados = $this->asignarVariable('solo_validados', 0, request()) == 1;

        // Obtiene la configuración de actas desde la base de datos
        $configuracion = DB::connection('sqlsrv')
            ->table('sga.configuraciones_generales')
            ->where('nombre', 'actas')
            ->first();
        $configuracion = json_decode($configuracion->configuracion);

        // Obtiene los cursos y alumnos
        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_cursos ?, ?', [$escuela->id, $semestre]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_alumnos ?, ?', [$escuela->id, $semestre]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);

        // Filtra solo los cursos validados si es necesario
        if ($solo_validados) {
            $actas = Acta::where('aprobado', true)
                ->whereIn('curso_programado_id', $cursos->pluck('curso_programado_id'))
                ->get();
            $actas = $actas->pluck('curso_programado_id')->unique()->toArray();
            $cursos = $cursos->whereInLoose('curso_programado_id', $actas)->values();
            $alumnos = $alumnos->whereInLoose('curso_programado_id', $actas)->values();
        }

        // Procesa los datos de los cursos y alumnos
        $cursos = collect($cursos)->map(function ($curso) use ($alumnos) {
            $alumnos = $alumnos->where('curso_programado_id', $curso->curso_programado_id)->values();
            $curso->alumnos = $alumnos->chunk(30);
            $curso->matriculados = $alumnos->count();
            $curso->aprobados = $alumnos->where('aprobado', true)->count();
            $curso->desaprobados = $alumnos->where('aprobado', false)->count();
            return $curso;
        });

        $pdf = new Cezpdf('letter');

        // Genera las páginas del PDF para cada curso
        foreach ($cursos->sortBy('curso.nombre')->values() as $indice => $curso) {
            foreach ($curso->alumnos as $key => $chunk) {
                $new_page = $key == 0 && $indice == 0 ? false : true;
                $this->preparaDatos($pdf, $curso, $key, $new_page, $chunk, $configuracion);
            }
        }

        return response($pdf->ezOutput())->header('Content-type', 'application/pdf');
    }

    /**
     * Genera el PDF de actas para un curso individual
     * @param int $carga ID del curso programado
     * @return PDF Stream del documento generado
     */
    public function imprimirIndividual($carga)
    {
        $configuracion = DB::connection('sqlsrv')
            ->table('sga.configuraciones_generales')
            ->where('nombre', 'actas')
            ->first();
        $configuracion = json_decode($configuracion->configuracion);

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_cursos_individual ?', [$carga]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_alumnos_individual ?', [$carga]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);

        $cursos = collect($cursos)->map(function ($curso) use ($alumnos, $configuracion) {
            $alumnos = $alumnos->where('curso_programado_id', $curso->curso_programado_id)->values();
            $curso->alumnos = $alumnos->chunk($configuracion->alumnos->cantidad);
            $curso->matriculados = $alumnos->count();
            $curso->aprobados = $alumnos->where('aprobado', true)->count();
            $curso->desaprobados = $alumnos->where('aprobado', false)->count();
            return $curso;
        });

        $pdf = new Cezpdf('letter');

        foreach ($cursos->sortBy('curso.nombre')->values() as $indice => $curso) {
            foreach ($curso->alumnos as $key => $chunk) {
                $new_page = $key == 0 && $indice == 0 ? false : true;
                $this->preparaDatos($pdf, $curso, $key, $new_page, $chunk, $configuracion);
            }
        }

        return response($pdf->ezOutput())->header('Content-type', 'application/pdf');
    }

    /**
     * Muestra la vista de configuración de actas
     */
    public function configuracion()
    {
        return view('certificados::app.actas.configuracion');
    }

    /**
     * Obtiene los datos de configuración de actas
     * @return string JSON con la configuración
     */
    public function configuracionDatos()
    {
        $configuracion = DB::connection('sqlsrv')
            ->table('sga.configuraciones_generales')
            ->where('nombre', 'actas')
            ->first();
        $configuracion = json_decode($configuracion->configuracion);
        return json_encode($configuracion);
    }

    /**
     * Guarda los datos de configuración de actas
     */
    public function configuracionDatosStore()
    {
        $datos = request()->all();
        DB::connection('sqlsrv')
            ->table('sga.configuraciones_generales')
            ->where('nombre', 'actas')
            ->update(['configuracion' => json_encode($datos)]);
       // dd($datos);
    }

    /**
     * Prepara y agrega los datos al PDF de actas
     * @param Cezpdf $pdf Instancia del PDF
     * @param object $curso Datos del curso
     * @param int $key Índice de la página
     * @param bool $new_page Indica si es una nueva página
     * @param Collection $chunk Grupo de alumnos
     * @param object $c Configuración del PDF
     */
    public function preparaDatos($pdf, $curso, $key, $new_page, $chunk, $c)
    {
        $font_size = $c->fuente;
        $semestre = $curso->semestre;
        $anio = $this->asignarVariable('anio', substr($semestre, 0, 4), request());

        if ($new_page) {
            $pdf->ezNewPage();
        }

        // Agrega la información del encabezado
        $pdf->addText($c->escuela->x, $c->escuela->y, $font_size, $curso->escuela->nombre);
        $pdf->addText($c->curso->codigo->x, $c->curso->codigo->y, $font_size, $curso->curso->codigo);
        $pdf->addText($c->curso->nombre->x, $c->curso->nombre->y, $font_size, $curso->curso->nombre);
        $pdf->addText($c->docente->x, $c->docente->y, $font_size, $curso->docente_actas);

        $pdf->addText($c->paginas->actual->x, $c->paginas->actual->y, $font_size, $key + 1); //510 725
        $pdf->addText($c->paginas->total->x, $c->paginas->total->y, $font_size, $curso->alumnos->count()); //545 725
        $pdf->addText($c->anio->x, 700, $font_size, $anio); //500 700
        $pdf->addText($c->semestre->x, 700, $font_size, $semestre); //535 700
        $pdf->addText($c->ciclo->x, $c->ciclo->y, $font_size, $curso->curso->ciclo); //505 675
        $pdf->addText($c->curricula->x, $c->curricula->y, $font_size, $curso->curricula); //540 675
        $pdf->addText($c->creditos->x, $c->creditos->y, $font_size, $curso->curso->creditos); //505 650
        $pdf->addText($c->seccion->x, $c->seccion->y, $font_size, $curso->seccion); //540 650
        $letras = new NumerosEnLetras();
        // Alumnos
        $i = 0;
        foreach ($chunk as $alumno) {
            $pdf->addText($c->alumnos->codigo->x, $c->alumnos->codigo->y + $i, $font_size, $alumno->alumno->codigo); //35 610
            $pdf->addText($c->alumnos->nombre->x, $c->alumnos->nombre->y + $i, $font_size, $alumno->alumno->nombre_completo); //100 610
            $pdf->addText($c->alumnos->nota->x, $c->alumnos->nota->y + $i, $font_size, $letras->convertir($alumno->promedio_anterior));
            $pdf->addText($c->alumnos->nota->x + 60, $c->alumnos->nota->y + $i, $font_size, '(' . sprintf('%02d', $alumno->promedio_anterior) . ')'); //450 610
            $pdf->addText($c->alumnos->aplazado->x, $c->alumnos->aplazado->y + $i, $font_size, $alumno->es_aplazado ? $letras->convertir($alumno->promedio_aplazado) : ''); //525 610
            $pdf->addText($c->alumnos->aplazado->x + 60, $c->alumnos->aplazado->y + $i, $font_size, $alumno->es_aplazado ? ' (' . sprintf('%02d', $alumno->promedio_aplazado) . ')' : '');
            $i = $i - $c->alumnos->espaciado; //17.5
        }
        if ($chunk->count() < $c->alumnos->cantidad) {
            $pdf->addText($c->separador->x, $c->separador->y + $i, $font_size, '_________________________________________________________________________________________________________________________'); //35 610
        }

        $pdf->addText($c->matriculados->cantidad->x, $c->matriculados->cantidad->y, $font_size, '<b>' . $curso->matriculados . '</b>'); //175 72
        $pdf->addText($c->matriculados->porcentaje->x, $c->matriculados->porcentaje->y, $font_size, '<b>' . sprintf('%8.2f', 100) . '</b>'); //237 72
        $pdf->addText($c->aprobados->cantidad->x, $c->aprobados->cantidad->y, $font_size, '<b>' . $curso->aprobados . '</b>'); //175 58
        $pdf->addText($c->aprobados->porcentaje->x, $c->aprobados->porcentaje->y, $font_size, '<b>' . sprintf('%8.2f', $curso->aprobados / $curso->matriculados * 100) . '</b>'); //237 58
        $pdf->addText($c->desaprobados->cantidad->x, $c->desaprobados->cantidad->y, $font_size, '<b>' . $curso->desaprobados . '</b>'); //175 44
        $pdf->addText($c->desaprobados->porcentaje->x, $c->desaprobados->porcentaje->y, $font_size, '<b>' . sprintf('%8.2f', $curso->desaprobados / $curso->matriculados * 100) . '</b>'); //237 44

        // Agrega la fecha del acta
        $fecha_acta = Configuracion::where('semestre', $semestre)->first()->fecha_acta;
        $fecha_acta = $fecha_acta ? Carbon::parse($fecha_acta) : Carbon::now();

        $pdf->addText($c->fecha->dia->x, $c->fecha->dia->y, $font_size, '<b>' . sprintf('%02d', $fecha_acta->day) . '</b>');
        $pdf->addText($c->fecha->mes->x, $c->fecha->mes->y, $font_size, '<b>' . strtoupper($fecha_acta->formatLocalized('%B')) . '</b>');
        $pdf->addText($c->fecha->anio->x, $c->fecha->anio->y, $font_size, '<b>' . $fecha_acta->year . '</b>');

        /* $pdf->addText($c->fecha->dia->x, $c->fecha->dia->y, $font_size, '<b>' . Carbon::now()->day16 . '</b>');
        $pdf->addText($c->fecha->mes->x, $c->fecha->mes->y, $font_size, '<b>' . 'ENERO' . '</b>');
      //  $pdf->addText($c->fecha->mes->x, $c->fecha->mes->y, $font_size, '<b>' . strtoupper(Carbon::now()->formatLocalized('%B')) . '</b>');
        $pdf->addText($c->fecha->anio->x, $c->fecha->anio->y, $font_size, '<b>' . 2024 . '</b>');*/
    }
}
