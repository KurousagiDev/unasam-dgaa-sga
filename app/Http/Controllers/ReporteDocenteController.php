<?php

namespace App\Http\Controllers;

use DB;
use PDF;
use App\Curso;
use App\Accion;
use App\Efecto;
use App\Formula;
use App\NotaAudit;
use App\Preguntao;
use App\Trabajador;
use App\Http\Requests;
use Illuminate\Http\Request;

use App\Traits\AsignaVariables;
use App\Models\Maestros\Semestre;
use App\Models\Audit\IngresoHorario;

class ReporteDocenteController extends Controller
{
    use AsignaVariables;

    public function horario(Trabajador $trabajador, Semestre $semestre)
    {

        if ($trabajador->Trabajador == 'MLJ246' || $trabajador->Trabajador == 'MLJ247') {
            return redirect()->route('reporte.prueba.carga.horario.semanal.menacho', $semestre);
        }
        if ($trabajador->Trabajador == 'NPR289' || $trabajador->Trabajador == 'NPR289') {
            return redirect()->route('reporte.prueba.carga.horario.semanal.norabuena', $semestre);
        }
        if ($trabajador->Trabajador == 'BCRE01' || $trabajador->Trabajador == 'BCRE01') {
            return redirect()->route('reporte.prueba.carga.horario.semanal.bobadilla', $semestre);
        }
        if ($trabajador->Trabajador == 'PVM453' || $trabajador->Trabajador == 'PVM454') {
            return redirect()->route('reporte.prueba.carga.horario.semanal.pajuelo', $semestre);
        }
        if ($trabajador->Trabajador == 'DLCDL2' || $trabajador->Trabajador == 'DLCDL3') {
            return redirect()->route('reporte.prueba.carga.horario.semanal.delacruz', $semestre);
        }

        IngresoHorario::create([
            'perfil_id' => $trabajador->getId(),
            'perfil_type' => get_class($trabajador),
            'ingresante_id' => user()->getId(),
            'ingresante_type' => get_class(user()),
            'correcto' => 1
        ]);

        if (guard() == 'docente') {

        }
        $cabecera = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetCabecera ?,?", array($trabajador->Trabajador, $semestre->Semestre));
        $horarios = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetNuevo ?,?", array($trabajador->Trabajador, $semestre->Semestre));

        //    return View('pages.trabajador.horario.show', compact('trabajador', 'cabecera', 'horarios', 'semestre'));


        return PDF::loadView('pages.trabajador.horario.show', compact('trabajador', 'cabecera', 'horarios', 'semestre'))->stream('Horario - ' . $semestre->Semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');
    }

    public function horarioSemanal(Trabajador $trabajador, Semestre $semestre)
    {
        IngresoHorario::create([
            'perfil_id' => $trabajador->getId(),
            'perfil_type' => get_class($trabajador),
            'ingresante_id' => user()->getId(),
            'ingresante_type' => get_class(user()),
            'correcto' => 1
        ]);

        $cabecera = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetCabecera ?,?", array($trabajador->Trabajador, $semestre->Semestre));
        $horarios = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetNuevo ?,?", array($trabajador->Trabajador, $semestre->Semestre));

        // Organizar horarios por semana (4 semanas)
        // Por ahora, todas las semanas muestran los mismos horarios
        // En el futuro se puede filtrar por fecha real de cada semana
        $semanas = [];
        for ($semana = 1; $semana <= 4; $semana++) {
            $semanas[$semana] = $horarios; // Mismo horario para todas las semanas por ahora
        }

        return PDF::loadView('pages.trabajador.horario.show_semanal', compact('trabajador', 'cabecera', 'horarios', 'semestre', 'semanas'))
            ->stream('Horario Semanal - ' . $semestre->Semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');
    }

    public function cargaHorarioSemanal(Semestre $semestre)
    {
        // USAR SOLO DATOS DE PRUEBA - NO CONSULTAR BASE DE DATOS
        
        // Cargar datos de carga de prueba desde JSON
        $cargaPrueba = $this->cargarDatosCargaPrueba();
        $cargas = $this->convertirCargaPruebaAFormato($cargaPrueba);
        
        // Cargar datos semanales desde el archivo CSV
        $datosSemanales = $this->cargarDatosSemanales();
        
        // No consultar BD - usar datos vacíos para horarios y cabecera
        $horarios = [];
        $cabecera = collect();
        
        // Usar datos del docente desde el JSON de prueba
        $docenteNombre = $cargaPrueba['docente_nombre'] ?? 'Docente de Prueba';
        $docenteId = $cargaPrueba['docente_id'] ?? '01';
        $departamento = $cargaPrueba['departamento'] ?? '';

        return PDF::loadView('pages.trabajador.carga_horario_semanal.show', compact('cargas', 'semestre', 'horarios', 'cabecera', 'datosSemanales', 'docenteNombre', 'docenteId', 'departamento'))
            ->stream('Carga y Horario Semanal - ' . $semestre->Semestre . ' - ' . $docenteNombre . '.pdf');
    }

    public function cargaHorarioSemanalMenacho(Semestre $semestre)
    {
        // USAR SOLO DATOS DE PRUEBA - NO CONSULTAR BASE DE DATOS
        // Reporte específico para Dr. Menacho con vista dedicada
        
        return PDF::loadView('pages.trabajador.carga_horario_semanal.show_menacho', compact('semestre'))
            ->stream('Carga y Horario Semanal - ' . $semestre->Semestre . ' - Dr. Menacho.pdf');
    }

    public function cargaHorarioSemanalNorabuena(Semestre $semestre)
    {
        // USAR SOLO DATOS DE PRUEBA - NO CONSULTAR BASE DE DATOS
        // Reporte específico para Dr. Norabuena con vista dedicada
        
        return PDF::loadView('pages.trabajador.carga_horario_semanal.show_norabuena', compact('semestre'))
            ->stream('Carga y Horario Semanal - ' . $semestre->Semestre . ' - Dr. Norabuena.pdf');
    }

    public function cargaHorarioSemanalBobadilla(Semestre $semestre)
    {
        // USAR SOLO DATOS DE PRUEBA - NO CONSULTAR BASE DE DATOS
        // Reporte específico para Dr. Bobadilla con vista dedicada
        
        return PDF::loadView('pages.trabajador.carga_horario_semanal.show_bobadilla', compact('semestre'))
            ->stream('Carga y Horario Semanal - ' . $semestre->Semestre . ' - Dr. Bobadilla.pdf');
    }

    public function cargaHorarioSemanalPajuelo(Semestre $semestre)
    {
        // USAR SOLO DATOS DE PRUEBA - NO CONSULTAR BASE DE DATOS
        // Reporte específico para Dra. Pajuelo con vista dedicada
        
        return PDF::loadView('pages.trabajador.carga_horario_semanal.show_pajuelo', compact('semestre'))
            ->stream('Carga y Horario Semanal - ' . $semestre->Semestre . ' - Dra. Pajuelo.pdf');
    }

    public function cargaHorarioSemanalDeLaCruz(Semestre $semestre)
    {
        // USAR SOLO DATOS DE PRUEBA - NO CONSULTAR BASE DE DATOS
        // Reporte específico para Dra. De la Cruz con vista dedicada
        
        return PDF::loadView('pages.trabajador.carga_horario_semanal.show_delacruz', compact('semestre'))
            ->stream('Carga y Horario Semanal - ' . $semestre->Semestre . ' - Dra. De la Cruz.pdf');
    }

    /**
     * Carga los datos de prueba de la carga del docente desde JSON
     */
    private function cargarDatosCargaPrueba($archivoNombre = 'datos_carga_prueba.json')
    {
        $archivo = resource_path('views/pages/trabajador/carga_horario_semanal/' . $archivoNombre);
        
        if (file_exists($archivo)) {
            $contenido = file_get_contents($archivo);
            return json_decode($contenido, true);
        }
        
        return null;
    }

    /**
     * Convierte los datos de prueba al formato esperado por la vista
     */
    private function convertirCargaPruebaAFormato($cargaPrueba)
    {
        if (!$cargaPrueba || !isset($cargaPrueba['carga'])) {
            return collect();
        }
        
        // Colores específicos proporcionados
        $colores = [
            '#FFFF99',
            '#CCFFFF',
            '#0099FF',
            '#CC99FF',
            '#FF99FF',
            '#66CC99',
            '#FF3366',
            '#9966FF',
            '#00CCFF',
            '#33CC99',
            '#FF6699'
        ];
        
        $cargas = collect();
        $colorIndex = 0;
        
        foreach ($cargaPrueba['carga'] as $cursoData) {
            $cursos = collect();
            
            foreach ($cursoData['grupos'] as $grupoData) {
                $ht = ($grupoData['ht'] !== '' && $grupoData['ht'] !== null) ? (int)$grupoData['ht'] : null;
                $hp = ($grupoData['hp'] !== '' && $grupoData['hp'] !== null) ? (int)$grupoData['hp'] : null;
                $total = ($grupoData['total'] !== '' && $grupoData['total'] !== null) ? (int)$grupoData['total'] : 0;
                
                $curso = (object) [
                    'curso' => $cursoData['numero'],
                    'nombre' => $cursoData['curso'],
                    'numerocreditos' => $cursoData['creditos'],
                    'ciclo' => $cursoData['ciclo'],
                    'escuelita' => $cursoData['escuela'],
                    'seccion' => $cursoData['seccion'],
                    'grupo' => ($grupoData['grupo'] && $grupoData['grupo'] !== '') ? $grupoData['grupo'] : '--',
                    'horasteoria' => $ht,
                    'horaspractica' => $hp,
                    'horasreales' => $hp, // HP se usa como horas reales
                ];
                $cursos->push($curso);
            }
            
            $codigoColor = isset($colores[$colorIndex]) ? $colores[$colorIndex] : '#FFFFFF';
            
            $cargas->push((object) [
                'cursos' => $cursos,
                'color' => $colorIndex + 1,
                'codigo_color' => $codigoColor
            ]);
            
            $colorIndex++;
        }
        
        return $cargas;
    }
    
    /**
     * Obtiene el color de un curso por su nombre
     */
    private function obtenerColorPorCurso($nombreCurso, $cargas)
    {
        // Mapeo de cursos a colores usando los mismos colores de la carga
        $coloresCursos = [
            'Embriología y Genética' => '#FFFF99',
            'Fisiopatología Humana' => '#CCFFFF',
            'HISTOLOGÍA HUMANA' => '#0099FF',
            'Anatomía Humana' => '#CC99FF',
            'Histología Humana' => '#FF99FF',
            'Integración Básica' => '#66CC99',
            'Inglés Médico II' => '#FF3366',
        ];
        
        // Primero intentar buscar por nombre exacto
        foreach ($coloresCursos as $curso => $color) {
            if (stripos($nombreCurso, $curso) !== false) {
                return $color;
            }
        }
        
        // Si no se encuentra, buscar en las cargas para usar el mismo color
        foreach ($cargas as $carga) {
            foreach ($carga->cursos as $curso) {
                if (stripos($nombreCurso, $curso->nombre) !== false) {
                    return $carga->codigo_color;
                }
            }
        }
        
        return '#FFFFFF'; // Blanco por defecto
    }

    /**
     * Carga los datos semanales desde el archivo CSV
     */
    private function cargarDatosSemanales($archivoNombre = 'datos_semanales.csv')
    {
        // Si el archivo está en la carpeta de carga_horario_semanal, usarlo, sino en horario
        $archivo1 = resource_path('views/pages/trabajador/carga_horario_semanal/' . $archivoNombre);
        $archivo2 = resource_path('views/pages/trabajador/horario/' . $archivoNombre);
        
        $archivo = file_exists($archivo1) ? $archivo1 : $archivo2;
        $datos = [];
        
        if (file_exists($archivo)) {
            $handle = fopen($archivo, 'r');
            if ($handle !== false) {
                $header = fgetcsv($handle); // Leer encabezados
                
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) >= 6) {
                        $datos[] = [
                            'semana' => trim($row[0]),
                            'dia' => trim($row[1]),
                            'hora' => trim($row[2]),
                            'curso' => trim($row[3]),
                            'aula' => trim($row[4]),
                            'docente' => trim($row[5])
                        ];
                    }
                }
                fclose($handle);
            }
        }
        
        // Organizar por semana
        $semanas = [];
        foreach ($datos as $dato) {
            $semana = (int)$dato['semana'];
            if (!isset($semanas[$semana])) {
                $semanas[$semana] = [];
            }
            $semanas[$semana][] = $dato;
        }
        
        return $semanas;
    }

    public function horarioRango(Trabajador $trabajador, Semestre $semestre, Semestre $semestre_fin)
    {

        IngresoHorario::create([
            'perfil_id' => $trabajador->getId(),
            'perfil_type' => get_class($trabajador),
            'ingresante_id' => user()->getId(),
            'ingresante_type' => get_class(user()),
            'correcto' => 1
        ]);

        $semestres = Semestre::where('Semestre', '>=', $semestre->Semestre)->where('Semestre', '<=', $semestre_fin->Semestre)->get();

        $semestres->map(function ($s) use ($trabajador) {
            $s->cabecera = collect(
                DB::connection('sqlsrv')->select(
                    "kw_departamento_horario_cabecera ?,?",
                    array($trabajador->Trabajador, $s->Semestre)
                )
            );

            $cargas = collect(DB::connection('sqlsrv')->select(
                'kw_reporte_carga_siga ?,?,?,?,?,?,?',
                array(
                    '01',
                    $trabajador->DepartamentoAcademico,
                    $s->Semestre,
                    'C',
                    $trabajador->Trabajador,
                    'NO',
                    4
                )
            ))->groupBy('codigo_agrupacion');

            $cargas_codificadas = collect();
            $cargas->each(function ($carga, $key) use ($s, $cargas_codificadas) {
                $color = $s->cabecera->whereLoose('codigo_agrupacion', $key)->first();
                $cargas_codificadas->push((object) [
                    'cursos' => $carga,
                    'color' => $color ? $color->color : '0',
                    'codigo_color' => $color ? $color->codigo : '#FFFFFF'
                ]);
            });
            $s->cargas = $cargas_codificadas;

            $s->horarios = DB::connection('sqlsrv')->select("spIT_CAReporteHorarioDocenteZetNuevo ?,?", array($trabajador->Trabajador, $s->Semestre));
            return $s;
        });

        if (guard() == 'docente') {

        }
        return PDF::loadView('pages.trabajador.horario.rango_show', compact('trabajador', 'cabecera', 'horarios', 'semestre', 'semestre_fin', 'semestres'))
            ->stream('Horario - ' . $trabajador->NombreCompleto . ' - Desde ' . $semestre->Semestre . ' a ' . $semestre_fin->Semestre . '.pdf');
    }

    public function carga(Trabajador $trabajador, Semestre $semestre)
    {
        if (!config('settings.ver_cargas')) {
            abort(403, 'Suspendido temporalmente.');
        }

        if ($trabajador->Trabajador == 'MLJ246' || $trabajador->Trabajador == 'MLJ247') {
            return redirect()->route('reporte.prueba.carga.horario.semanal.menacho', $semestre);
        }
        if ($trabajador->Trabajador == 'NPR289' || $trabajador->Trabajador == 'NPR289') {
            return redirect()->route('reporte.prueba.carga.horario.semanal.norabuena', $semestre);
        }
        if ($trabajador->Trabajador == 'BCRE01' || $trabajador->Trabajador == 'BCRE01') {
            return redirect()->route('reporte.prueba.carga.horario.semanal.bobadilla', $semestre);
        }
        if ($trabajador->Trabajador == 'PVM453' || $trabajador->Trabajador == 'PVM454') {
            return redirect()->route('reporte.prueba.carga.horario.semanal.pajuelo', $semestre);
        }
        if ($trabajador->Trabajador == 'DLCDL2' || $trabajador->Trabajador == 'DLCDL3') {
            return redirect()->route('reporte.prueba.carga.horario.semanal.delacruz', $semestre);
        }

        //$carga = DB::connection('sqlsrv')->select('spIT_CAReporteCarga ?,?,?,?,?,?', array('01', $trabajador->DepartamentoAcademico, $semestre->Semestre, 'C', $trabajador->Trabajador, 'N'));
        $cargas = collect(
            DB::connection('sqlsrv')->select(
                'kw_reporte_carga_siga ?,?,?,?,?,?,?',
                array(
                    '01',
                    $trabajador->DepartamentoAcademico,
                    $semestre->Semestre,
                    'C',
                    $trabajador->Trabajador,
                    'NO',
                    4
                )
            )
        )->groupBy('codigo_agrupacion');
        $cabecera = collect(DB::connection('sqlsrv')->select("kw_departamento_horario_cabecera ?,?", array($trabajador->Trabajador, $semestre->Semestre)));

        $cargas_codificadas = collect();
        $cargas->each(function ($carga, $key) use ($cabecera, $cargas_codificadas) {
            $color = $cabecera->whereLoose('codigo_agrupacion', $key)->first();
            $cargas_codificadas->push((object) [
                'cursos' => $carga,
                'color' => $color ? $color->color : '0',
                'codigo_color' => $color ? $color->codigo : '#FFFFFF'
            ]);
        });

        $cargas = $cargas_codificadas;
        if (request()->has('download')) {
            return PDF::loadView('pages.trabajador.carga.show', compact('trabajador', 'cargas', 'semestre'))->download('Carga académica - ' . $semestre->Semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');

        }
        return PDF::loadView('pages.trabajador.carga.show', compact('trabajador', 'cargas', 'semestre'))->stream('Carga académica - ' . $semestre->Semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');

    }

    public function cargaAll(Trabajador $trabajador)
    {
        if (!config('settings.ver_cargas')) {
            abort(403, 'Suspendido temporalmente.');
        }

        $semestres = Semestre::where('Semestre', '>=', '2021-1')->orderBy('Semestre')->get();
        foreach ($semestres as $semestre) {
            $semestre->carga = DB::connection('sqlsrv')->select('spIT_CAReporteCarga ?,?,?,?,?,?', array('01', $trabajador->DepartamentoAcademico, $semestre->Semestre, 'C', $trabajador->Trabajador, 'N'));
        }

        return PDF::loadView('pages.trabajador.carga.show_all', compact('trabajador', 'semestres'))->stream('Carga académica desde 2005-1 - ' . $trabajador->NombreCompleto . '.pdf');
    }

    public function reportes(Trabajador $trabajador)
    {
        return view('pages.trabajador.reportes_index', compact('trabajador'));
    }

    private function obtenerDatosEncuesta(Trabajador $trabajador, Semestre $semestre)
    {

        $resumen = DB::connection('sqlsrv')->select('EXEC sga.kw_docente_encuesta ?,?', [$semestre->Semestre, $trabajador->Trabajador]);
        $resumen = $this->convierteConsultaAObjeto($resumen);

        if (!$resumen->count()) {
            abort(404, 'No se encontraron resultados para el docente seleccionado.');
            return redirect()->back()->with('error', 'No se encontraron resultados para el docente seleccionado.');

        }

        $resumen = $resumen->first();

        $encuestas = DB::connection('sqlsrv')->select('EXEC sga.kw_docente_encuesta_detalle ?,?', [$semestre->Semestre, $trabajador->Trabajador]);
        $cursos = collect([]);
        foreach ($encuestas as $key => $campo) {
            $array = [];
            foreach ($campo as $key => $value) {
                $valor = encode($value);
                array_set($array, $key, $valor);
            }
            $cursos->push($array);
        }

        $criterios = collect([]);
        if ($cursos->count() > 0) {
            foreach ($cursos->first() as $key => $item) {
                if ($key != 'datos') {
                    $criterios->push($key);
                }
            }
        }

        $cursos->transform(function ($docente) {

            $docente['datos']['label'] = $this->calificacionEncuesta($docente['datos']['promedio'])->label;

            $docente['datos']['calificacion'] = $this->calificacionEncuesta($docente['datos']['promedio'])->calificacion;

            return $docente;
        });

        $resumen->label = $this->calificacionEncuesta($resumen->datos->promedio)->label;
        $resumen->calificacion = $this->calificacionEncuesta($resumen->datos->promedio)->calificacion;


        return [$cursos, $resumen, $criterios];
    }

    public function encuestaIndex(Trabajador $trabajador, Semestre $semestre)
    {
        list($cursos, $resumen, $criterios) = $this->obtenerDatosEncuesta($trabajador, $semestre);
        
        return view('pages.trabajador.encuesta.index', compact('cursos', 'semestre', 'trabajador', 'resumen', 'criterios'));
    }

    public function encuestaPrint(Trabajador $trabajador, Semestre $semestre)
    {
        list($cursos, $resumen, $criterios) = $this->obtenerDatosEncuesta($trabajador, $semestre);

        return PDF::loadView('app.trabajador.encuesta.index_print', compact('cursos', 'semestre', 'trabajador', 'resumen', 'criterios'))
            ->stream('Resultados encuesta - ' . $semestre->Semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');
    }


    public function encuestaShow(Trabajador $trabajador, Request $request)
    {
        $curso = json_decode($request->get('curso'));

        $resultados = DB::connection('sqlsrv')->select('spIT_CAEncuestaReporte ?,?,?,?,?,?,?,?,?,?,?,?,?', [
            $curso->semestre,
            $curso->sede,
            $curso->escuela,
            $curso->curricula,
            $curso->curso,
            $curso->seccion,
            $trabajador->Trabajador,
            '',
            '',
            '',
            '',
            'F',
            'C'
        ]);

        $datos_curso = Curso::where('Curso', $curso->curso)->where('Curricula', $curso->curricula)->where('Escuela', $curso->escuela)->firstOrFail();

        if ($request->has('pdf')) {
            return PDF::loadView('app.trabajador.encuesta.print', compact('resultados', 'curso', 'trabajador', 'datos_curso'))
                ->stream('Resultados encuesta - ' . $curso->semestre . ' - ' . $datos_curso->Nombre . '.pdf');
        }
        return view('app.trabajador.encuesta.show', compact('resultados', 'curso', 'trabajador', 'datos_curso'));
    }

    private function analisis($esccuela1, $curricula1, $curso1, $seccion1)
    {
        $preguntas = Preguntao::get();
        $escuela = $esccuela1;
        $curricula = $curricula1;
        $curso = $curso1;
        $seccion = $seccion1;

        //INCIDENCIA
        foreach ($preguntas as $pregunta) {
            //incidencia
            if ($pregunta->estado == 1) {
                $pregunta->incidencia = $this->incidencia($pregunta->id, $escuela, $curricula, $curso, $seccion);
            } else {
                $pregunta->incidencia = 1;
            }

            //LLENAR MATRICES 'M' 'A' 'B'
            if ($pregunta->tipo1 == 'A') {
                if ($pregunta->tipo2 == 'A') {
                    $b[$pregunta->id1 - 1][$pregunta->id2 - 1] = $pregunta->incidencia;
                } else {
                    $m[$pregunta->id1 - 1][$pregunta->id2 - 1] = $pregunta->incidencia;
                }
            } else {
                $a[$pregunta->id1 - 1][$pregunta->id2 - 1] = $pregunta->incidencia;
            }
        }

        //EFECTOS OLVIDADOS
        $z = $this->efectosOlvidados($m, $b);

        $z = $this->transponer($z);
        $a = $this->transponer($a);

        $m1 = $this->efectosOlvidados($z, $a);

        //$z = $this->transponer($z);
        //$a = $this->transponer($a);
        $m1 = $this->transponer($m1);

        $max = 0;

        for ($i = 0; $i < count($m); $i++) {
            for ($j = 0; $j < count($m[$i]); $j++) {
                $resta[$i][$j] = $m1[$i][$j] - $m[$i][$j];
                if ($max < $resta[$i][$j]) {
                    $max = $resta[$i][$j];
                    $x = $i;
                    $y = $j;
                }
            }
        }

        if ($a[1][0] <= 0) {
            $mensaje = 'No hay respuesta';
        } else {
            $mensaje = $this->interpretacion($a, $m, $x, $y);
        }
        return $mensaje;

    }

    private function incidencia($pregunta, $escuela, $curricula, $curso, $seccion)
    {
        $semestre = $this->inicializarSemestre(request());
        $serieNormalizada = collect(DB::connection('sqlsrv')->select('Exec [objetividad].[obj_serie_normalizada] ?,?,?,?,?,?', [$pregunta, $semestre, $escuela, $curricula, $curso, $seccion]));
        $totalFrecuencia = 1;
        $sumaAcumulacion = 0;

        foreach ($serieNormalizada as $item) {
            //$item->acumulacion = $totalFrecuencia;
            $sumaAcumulacion += $totalFrecuencia;
            $totalFrecuencia -= $item->normalizacion;
        }
        $sumaAcumulacion /= 10;

        return $sumaAcumulacion;
    }

    private function efectosOlvidados($primera, $segunda)
    {
        for ($i = 0; $i < count($primera); $i++) {
            for ($j = 0; $j < count($primera[$i]); $j++) {
                $mayor = 0;
                for ($k = 0; $k < count($primera); $k++) {

                    //Encontrar el menor del par
                    if ($primera[$k][$j] > $segunda[$i][$k]) {
                        $menor = $segunda[$i][$k];
                    } else {
                        $menor = $primera[$k][$j];
                    }

                    //Encontrar el mayor de los menores
                    if ($mayor < $menor) {
                        $mayor = $menor;
                    }

                }

                $respuesta[$i][$j] = $mayor;

            }
        }
        return $respuesta;
    }

    private function transponer($array)
    {
        return array_map(null, ...$array);
    }

    //$b = $acciones
    private function interpretacion($a, $m, $x, $y)
    {
        $accion = Accion::where('id', $x + 1)->first();
        $efecto = Efecto::where('id', $y + 1)->first();

        $y1 = array_search(max($m[$x]), $m[$x]);

        $efecto2 = Efecto::where('id', $y1 + 1)->first();

        $mensaje = $accion->accion . " incide sobre " . $efecto2->efecto . " a través de " . $efecto->efecto;

        return $mensaje;
    }

    /** Reporte de cumplimiento */

    public function cumplimiento(Trabajador $trabajador)
    {
        $semestre = $this->inicializarSemestre();

        $cursos = DB::connection('sqlsrv')->select('sga.kw_trabajador_cumplimiento ?,?', [
            $semestre,
            $trabajador->Trabajador
        ]);

        $cursos = $this->convierteConsultaAObjeto($cursos);

        $legajo = $trabajador->docentes()->where('semestre', $semestre)->first();

        $cargas = $cursos->pluck('curso_programado_id')->toArray();

        $trabajador->formulas = Formula::distinct('curso_programado_id')->whereIn('curso_programado_id', $cargas)->where('variable_id', '0')->get();
        $trabajador->notas = Formula::distinct('curso_programado_id')->whereIn('curso_programado_id', $cargas)->where('modificado', 1)->get();

        $cursos->map(function ($c) use ($trabajador) {
            $c->formulas = $trabajador->formulas->whereLoose('curso_programado_id', $c->curso_programado_id);
            $notas = NotaAudit::select('sga.notas.*', 'Alumno.NombreCompleto as nombre_completo', DB::raw('DENSE_RANK() OVER (PARTITION BY sga.notas.batch ORDER BY Alumno.NombreCompleto) AS rn'))
                ->join('Alumno', 'Alumno.Alumno', '=', 'sga.notas.alumno_id')
                ->where('curso_programado_id', $c->curso_programado_id)->withTrashed()
                ->orderBy('nombre_completo')->get();

            $batches = $notas->pluck('created_at', 'batch')->sort();
            $notas_agrupadas = $notas->groupBy('batch');
            foreach ($notas_agrupadas as $batch => $n) {
                $usuarios = DB::connection('sqlsrv')->table('sga.usuarios_todos')->select(DB::raw("CONCAT(id, ': ', nombre, ' - ', tipo) as nombre"))->whereIn('id', $n->pluck('usuario_id')->unique()->toArray())->get();
                $usuarios = collect($usuarios)->pluck('nombre')->implode('nombre');
                $new_notas[$batch] = [
                    'batch' => $batch,
                    'fecha_min' => $n->min('created_at'),
                    'fecha_max' => $n->max('created_at'),
                    'usuarios' => $usuarios,
                    'estacion' => $n->first()->database_user,
                    'variables' => $n->sortBy('id')->pluck('variable', 'formula_id')->unique(),
                    'datos' => $n->groupBy('alumno_id')->map(function ($n) {
                        $new_array = [
                            'n' => $n->first()->rn,
                            'codigo' => $n->first()->alumno_id,
                            'nombre_completo' => $n->first()->nombre_completo,
                        ];
                        foreach ($n as $nota) {
                            $new_array[$nota->variable] = round($nota->valor, 2);
                        }
                        return collect($new_array);
                    })
                ];
            }
            $c->notas = $new_notas;

            return $c;
        });

        return PDF::loadView('app.trabajador.reportes.cumplimiento', compact('cursos', 'semestre', 'trabajador', 'legajo'))
            ->stream('Reporte de cumplimiento - ' . $semestre . ' - ' . $trabajador->NombreCompleto . '.pdf');
    }

    private function calificacionEncuesta($promedio)
    {
        switch ($promedio) {
            case $promedio >= 90:
                $calificacion = ['label' => 'success', 'calificacion' => 'Sobresaliente'];
                break;
            case $promedio >= 80:
                $calificacion = ['label' => 'mint', 'calificacion' => 'Muy bueno'];
                break;
            case $promedio >= 65:
                $calificacion = ['label' => 'info', 'calificacion' => 'Bueno'];
                break;
            case $promedio >= 50:
                $calificacion = ['label' => 'warning', 'calificacion' => 'Regular'];
                break;
            case $promedio >= 25:
                $calificacion = ['label' => 'danger', 'calificacion' => 'Malo'];
                break;
            default:
                $calificacion = ['label' => 'dark', 'calificacion' => 'Muy Malo'];
                break;
        }
        return (object) $calificacion;
    }
}
