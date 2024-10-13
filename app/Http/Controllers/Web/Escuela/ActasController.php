<?php

namespace App\Http\Controllers\Web\Escuela;

use DB;
use PDF;
use Cezpdf;
use App\Acta;
use App\Escuela;
use Carbon\Carbon;
use App\Configuracion;
use Helpers\NumerosEnLetras;
use App\Models\Maestros\Semestre;
use App\Http\Controllers\Controller;

class ActasController extends Controller
{
    public function index()
    {
        return view('certificaciones.actas.index');
    }
    public function datos()
    {

        $semestres = Semestre::select('Semestre as value', 'Semestre as label')->orderBy('Semestre', 'DESC')->get();
        $semestre = $this->inicializarSemestre();

        $escuelas = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_index ?', [$semestre]);
        $escuelas = $this->convierteConsultaAObjeto($escuelas);

        $escuela = $escuelas->first() ? $escuelas->first()->value : 0;
        return compact('escuelas', 'semestres', 'semestre', 'escuela');
    }
    public function escuelas()
    {
        $semestre = $this->inicializarSemestre();

        $escuelas = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_index ?', [$semestre]);
        $escuelas = $this->convierteConsultaAObjeto($escuelas);

        $escuela = $escuelas->first() ? $escuelas->first()->value : 0;
        return compact('escuelas', 'semestre', 'escuela');
    }
    public function maestro(Escuela $escuela)
    {
        $semestre = $this->inicializarSemestre();
        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_cursos_con_alumnos ?, ?', [$escuela->id, $semestre]);
        $cursos = $this->convierteConsultaAObjeto($cursos);
        return PDF::loadView('certificaciones.actas.maestro', compact('escuela', 'cursos', 'semestre'))->stream();
    }
    public function cursos(Escuela $escuela)
    {
        $semestre = $this->inicializarSemestre();
        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_cursos_con_alumnos ?, ?', [$escuela->id, $semestre]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $actas = Acta::where('aprobado', true)->whereIn('curso_programado_id', $cursos->pluck('curso_programado_id'))->get();
        $actas = $actas->pluck('curso_programado_id')->unique();

        $cursos->map(function ($curso) use ($actas) {
            $curso->validado = $actas->contains($curso->curso_programado_id);
            return $curso;
        });
        return compact('cursos');
    }

    public function imprimir(Escuela $escuela)
    {
        $semestre = $this->inicializarSemestre();

        $solo_validados = $this->asignarVariable('solo_validados', 0, request());
        $solo_validados = $solo_validados == 1 ? true : false;

        $configuracion = DB::connection('sqlsrv')->table('sga.configuraciones_generales')->where('nombre', 'actas')->first();
        $configuracion = json_decode($configuracion->configuracion);

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_cursos ?, ?', [$escuela->id, $semestre]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_actas_escuela_alumnos ?, ?', [$escuela->id, $semestre]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);

        if ($solo_validados) {
            $actas = Acta::where('aprobado', true)->whereIn('curso_programado_id', $cursos->pluck('curso_programado_id'))->get();
            $actas = $actas->pluck('curso_programado_id')->unique()->toArray();
            $cursos = $cursos->whereInLoose('curso_programado_id', $actas)->values();
            $alumnos = $alumnos->whereInLoose('curso_programado_id', $actas)->values();
        }
        $cursos = collect($cursos)->map(function ($curso) use ($alumnos) {
            $alumnos = $alumnos->where('curso_programado_id', $curso->curso_programado_id)->values();
            $curso->alumnos = $alumnos->chunk(30);
            $curso->matriculados = $alumnos->count();
            $curso->aprobados = $alumnos->where('aprobado', true)->count();
            $curso->desaprobados = $alumnos->where('aprobado', false)->count();
            return $curso;
        });
        /**Datos */
        $font_size = 8;
        $anio = $this->asignarVariable('anio', '2023', request());
        /**End datos */

        $pdf = new Cezpdf('letter');
        // $pdf->ezSetCmMargins(1, 1, 1.5, 1.5);

        foreach ($cursos->sortBy('curso.nombre')->values() as $indice => $curso) {
            foreach ($curso->alumnos as $key => $chunk) {
                $new_page = $key == 0 && $indice == 0 ? false : true;
                /* $pdf->addText(50, 770, $font_size, 'Key: ' . $key);
                $pdf->addText(100, 770, $font_size, 'Indice: ' . $indice);*/
                $this->preparaDatos($pdf, $curso, $key, $new_page, $chunk, $configuracion);
            }
        }


        return response($pdf->ezOutput())->header('Content-type', 'application/pdf');

        $pdf->ezStream();
        // return PDF::loadView('certificaciones.actas.print', compact('escuela', 'cursos', 'semestre'))->stream();
    }
    public function imprimirIndividual($carga)
    {
        $configuracion = DB::connection('sqlsrv')->table('sga.configuraciones_generales')->where('nombre', 'actas')->first();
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
        // $pdf->ezSetCmMargins(1, 1, 1.5, 1.5);

        foreach ($cursos->sortBy('curso.nombre')->values() as $indice => $curso) {
            foreach ($curso->alumnos as $key => $chunk) {
                $new_page = $key == 0 && $indice == 0 ? false : true;
                $this->preparaDatos($pdf, $curso, $key, $new_page, $chunk, $configuracion);
            }
        }

        return response($pdf->ezOutput())->header('Content-type', 'application/pdf');
    }


    /** Configuración */
    public function configuracion()
    {
        return view('certificaciones.actas.configuracion');
    }
    public function configuracionDatos()
    {
        $configuracion = DB::connection('sqlsrv')->table('sga.configuraciones_generales')->where('nombre', 'actas')->first();
        $configuracion = json_decode($configuracion->configuracion);
        return json_encode($configuracion);
    }
    public function configuracionDatosStore()
    {
        $datos = request()->all();
        DB::connection('sqlsrv')->table('sga.configuraciones_generales')->where('nombre', 'actas')->update(['configuracion' => json_encode($datos)]);
        dd($datos);
    }

    /**Datos */
    public function preparaDatos($pdf, $curso, $key, $new_page, $chunk, $c)
    {

        /**Datos */
        $font_size = $c->fuente;
        //$semestre = $this->inicializarSemestre();
        $semestre = $curso->semestre;
        $anio = $this->asignarVariable('anio', substr($semestre, 0, 4), request());

        /**End datos */

        if ($new_page) {
            $pdf->ezNewPage();
        }

        $pdf->addText($c->escuela->x, $c->escuela->y, $font_size, $curso->escuela->nombre); //150 700
        $pdf->addText($c->curso->codigo->x, $c->curso->codigo->y, $font_size, $curso->curso->codigo); //150 675
        $pdf->addText($c->curso->nombre->x, $c->curso->nombre->y, $font_size, $curso->curso->nombre); //186 675
        $pdf->addText($c->docente->x, $c->docente->y, $font_size, $curso->docente_actas); //150 650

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


        $fecha_acta = Configuracion::where('semestre', $semestre)->first()->fecha_acta;

        if ($fecha_acta) {
            $fecha_acta = Carbon::parse($fecha_acta);
        } else {
            $fecha_acta = Carbon::now();
        }

        $pdf->addText($c->fecha->dia->x, $c->fecha->dia->y, $font_size, '<b>' . sprintf('%02d', $fecha_acta->day) . '</b>');
        $pdf->addText($c->fecha->mes->x, $c->fecha->mes->y, $font_size, '<b>' . strtoupper($fecha_acta->formatLocalized('%B')) . '</b>');
        $pdf->addText($c->fecha->anio->x, $c->fecha->anio->y, $font_size, '<b>' . $fecha_acta->year . '</b>');

        /* $pdf->addText($c->fecha->dia->x, $c->fecha->dia->y, $font_size, '<b>' . Carbon::now()->day16 . '</b>');
        $pdf->addText($c->fecha->mes->x, $c->fecha->mes->y, $font_size, '<b>' . 'ENERO' . '</b>');
      //  $pdf->addText($c->fecha->mes->x, $c->fecha->mes->y, $font_size, '<b>' . strtoupper(Carbon::now()->formatLocalized('%B')) . '</b>');
        $pdf->addText($c->fecha->anio->x, $c->fecha->anio->y, $font_size, '<b>' . 2024 . '</b>');*/
    }
}
