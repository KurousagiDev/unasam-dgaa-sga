<?php

namespace Certificados\Http\Controllers;

use App\Alumno;
use App\Certificado as CertificadoHistorico;
use App\Http\Controllers\Controller;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Carbon\Carbon;
use Certificados\Models\Certificado as CertificadoEmitido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Reimpresión de certificados históricos (dbo.Certificado).
 */
class HistoricosController extends Controller
{
    /**
     * Búsqueda de certificados históricos agrupados por Numero + Alumno.
     *
     * @param  Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $this->validate($request, [
            'q' => 'min:3',
        ]);

        $criterio = $request->has('q') ? trim($request->get('q')) : '';
        $resultados = collect();

        if ($criterio !== '') {
            $like = '%' . $criterio . '%';
            $likeNombre = '%' . decode($criterio) . '%';

            $rows = DB::connection('sqlsrv')->select("
                SELECT TOP 100
                    LTRIM(RTRIM(c.Numero)) AS numero,
                    c.Alumno AS alumno,
                    MAX(c.Escuela) AS escuela,
                    (
                        SELECT TOP 1 c2.Curricula
                        FROM Certificado c2
                        WHERE LTRIM(RTRIM(c2.Numero)) = LTRIM(RTRIM(c.Numero))
                          AND c2.Alumno = c.Alumno
                        GROUP BY c2.Curricula
                        ORDER BY COUNT(*) DESC
                    ) AS curricula,
                    MAX(c.TipoCertificado) AS tipo_certificado,
                    MIN(c.FechaEmision) AS fecha_emision,
                    COUNT(*) AS cursos,
                    MAX(a.NombreCompleto) AS nombre_completo,
                    MAX(a.Dni) AS dni,
                    MAX(e.Descripcion) AS escuela_nombre
                FROM Certificado c
                INNER JOIN Alumno a ON a.Alumno = c.Alumno
                LEFT JOIN Escuela e ON e.Escuela = c.Escuela
                WHERE
                    LTRIM(RTRIM(c.Numero)) LIKE ?
                    OR c.Alumno LIKE ?
                    OR a.NombreCompleto LIKE ?
                    OR a.Dni LIKE ?
                GROUP BY
                    LTRIM(RTRIM(c.Numero)),
                    c.Alumno
                ORDER BY MIN(c.FechaEmision) DESC
            ", [$like, $like, $likeNombre, $likeNombre]);

            $resultados = $this->convierteConsultaAObjeto($rows);
        }

        return view('certificados::app.historicos.index', compact('criterio', 'resultados'));
    }

    /**
     * Listado de certificados históricos emitidos (filtro por semestre de emisión).
     *
     * @return \Illuminate\View\View
     */
    public function emitidos()
    {
        return view('certificados::app.historicos.emitidos');
    }

    /**
     * Semestres de emisión disponibles (derivados de FechaEmision).
     *
     * @return array
     */
    public function getSemestres()
    {
        $expr = $this->expresionSemestreEmision('FechaEmision');

        $rows = DB::connection('sqlsrv')->select("
            SELECT {$expr} AS semestre
            FROM (
                SELECT MIN(FechaEmision) AS FechaEmision
                FROM Certificado
                GROUP BY LTRIM(RTRIM(Numero)), Alumno
            ) x
            GROUP BY {$expr}
            ORDER BY semestre DESC
        ");

        $semestres = collect($rows)->pluck('semestre')->filter()->values();
        $semestre = $semestres->first();

        return compact('semestres', 'semestre');
    }

    /**
     * Certificados históricos agrupados, filtrados por semestre de emisión.
     *
     * @param  Request  $request
     * @return array
     */
    public function getCertificados(Request $request)
    {
        $semestre = trim((string) $request->get('semestre'));
        $rango = $this->rangoFechasSemestre($semestre);

        if ($semestre === '' || !$rango) {
            return ['certificados' => []];
        }

        $expr = $this->expresionSemestreEmision('g.fecha_emision');

        $rows = DB::connection('sqlsrv')->select("
            SELECT
                g.numero,
                g.alumno AS codigo,
                g.escuela,
                g.curricula,
                g.fecha_emision,
                g.cursos,
                a.NombreCompleto AS nombre_completo,
                e.Descripcion AS escuela_nombre
            FROM (
                SELECT
                    LTRIM(RTRIM(c.Numero)) AS numero,
                    c.Alumno AS alumno,
                    MAX(c.Escuela) AS escuela,
                    MAX(c.Curricula) AS curricula,
                    MIN(c.FechaEmision) AS fecha_emision,
                    COUNT(*) AS cursos
                FROM Certificado c
                WHERE c.FechaEmision >= ? AND c.FechaEmision < ?
                GROUP BY LTRIM(RTRIM(c.Numero)), c.Alumno
            ) g
            INNER JOIN Alumno a ON a.Alumno = g.alumno
            LEFT JOIN Escuela e ON e.Escuela = g.escuela
            WHERE {$expr} = ?
            ORDER BY g.numero DESC
        ", [$rango[0], $rango[1], $semestre]);

        $certificados = $this->convierteConsultaAObjeto($rows)->map(function ($row) {
            $row->fecha_emision_fmt = $row->fecha_emision
                ? Carbon::parse($row->fecha_emision)->format('d/m/Y')
                : '';

            return $row;
        });

        return compact('certificados');
    }

    /**
     * Expresión SQL que deriva el semestre académico a partir de una fecha de emisión.
     * 0 = ene-feb, 1 = mar-jul, 2 = ago-dic.
     *
     * @param  string  $columna
     * @return string
     */
    protected function expresionSemestreEmision($columna)
    {
        return "CAST(YEAR({$columna}) AS varchar(4)) + '-' + CASE
            WHEN MONTH({$columna}) IN (1, 2) THEN '0'
            WHEN MONTH({$columna}) BETWEEN 3 AND 7 THEN '1'
            ELSE '2'
        END";
    }

    /**
     * Rango [inicio, fin exclusive) de fechas para un semestre de emisión (YYYY-0|1|2).
     *
     * @param  string  $semestre
     * @return array|null
     */
    protected function rangoFechasSemestre($semestre)
    {
        if (!preg_match('/^(\d{4})-([012])$/', $semestre, $m)) {
            return null;
        }

        $anio = (int) $m[1];
        $periodo = $m[2];

        if ($periodo === '0') {
            return [sprintf('%04d-01-01', $anio), sprintf('%04d-03-01', $anio)];
        }

        if ($periodo === '1') {
            return [sprintf('%04d-03-01', $anio), sprintf('%04d-08-01', $anio)];
        }

        return [sprintf('%04d-08-01', $anio), sprintf('%04d-01-01', $anio + 1)];
    }

    /**
     * Vista previa de cursos de un certificado histórico.
     *
     * @param  string  $numero
     * @param  string  $alumno
     * @return \Illuminate\View\View
     */
    public function show($numero, $alumno)
    {
        $cabecera = $this->obtenerCabecera($numero, $alumno);
        $alumnoModel = $this->obtenerAlumno($alumno);
        $cursos = $this->obtenerCursos($numero, $alumno);
        $numeroNuevo = $this->siguienteNumero();
        $anio = config('settings.anio');

        return view('certificados::app.historicos.show', [
            'numero_historico' => $cabecera->numero,
            'numero' => $numeroNuevo,
            'anio' => $anio,
            'curricula' => $cabecera->curricula,
            'fecha_emision' => $cabecera->fecha_emision,
            'alumno' => $alumnoModel,
            'cursos' => $cursos,
        ]);
    }

    /**
     * Vista previa del PDF sin emitir ni guardar el certificado.
     *
     * @param  string  $numero  Folio histórico (dbo.Certificado.Numero)
     * @param  string  $alumno
     * @return \Illuminate\Http\Response
     */
    public function vistaPrevia(Request $request, $numero, $alumno)
    {
        $pdf = $this->armarPdf($numero, $alumno, false, $request->get('con_dni') == 'true');

        return $pdf->stream('vista-previa-historico-' . trim($numero) . '.pdf');
    }

    /**
     * Genera el PDF de reimpresión con número correlativo nuevo.
     *
     * @param  string  $numero  Folio histórico (dbo.Certificado.Numero)
     * @param  string  $alumno
     * @return \Illuminate\Http\Response
     */
    public function imprimir(Request $request, $numero, $alumno)
    {
        $pdf = $this->armarPdf($numero, $alumno, true, $request->get('con_dni') == 'true');

        return $pdf->stream();
    }

    /**
     * Arma el PDF de reimpresión histórica.
     *
     * @param  string  $numero
     * @param  string  $alumno
     * @param  bool  $emitir  Si true, asigna correlativo, guarda registro y PDF.
     * @param  bool  $conDni  Si true, imprime el DNI del alumno.
     * @return \Barryvdh\Snappy\PdfWrapper
     */
    protected function armarPdf($numero, $alumno, $emitir, $conDni = false)
    {
        $cabecera = $this->obtenerCabecera($numero, $alumno);
        $alumnoModel = $this->obtenerAlumno($alumno);
        $cursos_all = $this->obtenerCursos($numero, $alumno)->values();

        $cursos_all->map(function ($c, $i) {
            if ($i < 39) {
                return $c->mitad = true;
            }

            return $c->mitad = false;
        });

        $cursos = [
            'primera_mitad' => $cursos_all->where('mitad', true),
            'segunda_mitad' => $cursos_all->where('mitad', false),
        ];

        $numeroNuevo = $this->siguienteNumero();
        $anio = config('settings.anio');
        $certificado = null;

        if ($emitir) {
            $certificado = new CertificadoEmitido();
            $certificado->alumno_id = $alumnoModel->id;
            $certificado->uuid = $alumnoModel->id . '_' . Carbon::now()->timestamp . '_' . $numeroNuevo;
            $certificado->numero = $numeroNuevo;
            $certificado->tipo = 'pregrado_2026';
            $certificado->nivel = 'pregrado';
            $certificado->anio = $anio;
            $certificado->cursos = $cursos_all->count();
            $certificado->save();
        }

        $pdf = PDF::loadView('certificados::app.historicos.print', [
            'alumno' => $alumnoModel,
            'cursos' => $cursos,
            'cursos_all' => $cursos_all,
            'numero' => $numeroNuevo,
            'anio' => $anio,
            'curricula' => $cabecera->curricula,
            'fecha' => Carbon::now()->format('d/m/Y'),
            'numero_historico' => $cabecera->numero,
            'certificado' => $certificado,
            'con_dni' => $conDni,
        ])->setOption('margin-bottom', '5')->setPaper('A4');

        if ($emitir && $certificado) {
            $pdf->save('res/certificados/' . $certificado->uuid . '.pdf', true);
        }

        return $pdf;
    }

    /**
     * Siguiente correlativo de certificados nuevos (pregrado_2026).
     *
     * @return int
     */
    protected function siguienteNumero()
    {
        return (int) CertificadoEmitido::where('tipo', 'pregrado_2026')->max('numero') + 1;
    }

    /**
     * Cabecera agregada del certificado (Numero + Alumno).
     *
     * @param  string  $numero
     * @param  string  $alumno
     * @return object
     */
    protected function obtenerCabecera($numero, $alumno)
    {
        $numero = trim($numero);
        $alumno = trim($alumno);

        $existe = CertificadoHistorico::whereRaw('LTRIM(RTRIM(Numero)) = ?', [$numero])
            ->where('Alumno', $alumno)
            ->exists();

        if (!$existe) {
            abort(404, 'Certificado histórico no encontrado');
        }

        $row = DB::connection('sqlsrv')->selectOne("
            SELECT
                LTRIM(RTRIM(c.Numero)) AS numero,
                c.Alumno AS alumno,
                MAX(c.Escuela) AS escuela,
                (
                    SELECT TOP 1 c2.Curricula
                    FROM Certificado c2
                    WHERE LTRIM(RTRIM(c2.Numero)) = ?
                      AND c2.Alumno = ?
                    GROUP BY c2.Curricula
                    ORDER BY COUNT(*) DESC
                ) AS curricula,
                MAX(c.TipoCertificado) AS tipo_certificado,
                MIN(c.FechaEmision) AS fecha_emision,
                COUNT(*) AS cursos
            FROM Certificado c
            WHERE LTRIM(RTRIM(c.Numero)) = ? AND c.Alumno = ?
            GROUP BY
                LTRIM(RTRIM(c.Numero)),
                c.Alumno
        ", [$numero, $alumno, $numero, $alumno]);

        return $this->convierteConsultaAObjeto([$row])->first();
    }

    /**
     * @param  string  $codigo
     * @return Alumno
     */
    protected function obtenerAlumno($codigo)
    {
        $alumno = Alumno::where('Alumno', trim($codigo))->first();

        if (!$alumno) {
            abort(404, 'Alumno no encontrado');
        }

        $alumno->load('escuela.facultad');

        return $alumno;
    }

    /**
     * Líneas de cursos del certificado con joins a CursoOld, Ciclo y notita.
     *
     * @param  string  $numero
     * @param  string  $alumno
     * @return \Illuminate\Support\Collection
     */
    protected function obtenerCursos($numero, $alumno)
    {
        $rows = DB::connection('sqlsrv')->select("
            SELECT
                c.Curso AS curso,
                RTRIM(c.Curricula) AS curricula,
                CASE
                    WHEN CHARINDEX('(', c.Nombre) > 0
                    THEN RTRIM(LEFT(c.Nombre, CHARINDEX('(', c.Nombre) - 1))
                    ELSE c.Nombre
                END AS nombre,
                CASE
                    WHEN CHARINDEX('(', c.Nombre) > 0
                         AND CHARINDEX(')', c.Nombre) > CHARINDEX('(', c.Nombre)
                    THEN SUBSTRING(
                        c.Nombre,
                        CHARINDEX('(', c.Nombre) + 1,
                        CHARINDEX(')', c.Nombre) - CHARINDEX('(', c.Nombre) - 1
                    )
                    ELSE ''
                END AS descripcion,
                c.NumeroCreditos AS numerocreditos,
                c.Semestre AS semestre,
                c.Promedio AS promedio,
                n.Valor AS valor,
                RTRIM(co.Ciclo) AS ciclo,
                c.Resolucion AS observacion,
                c.Promedio * c.NumeroCreditos AS valor_con_peso,
                ci.Numero AS ciclete
            FROM Certificado c
            LEFT JOIN CursoOld co
                ON co.Escuela = c.Escuela
                AND co.Curricula = c.Curricula
                AND co.Curso = c.Curso
            LEFT JOIN Ciclo ci ON ci.Ciclo = co.Ciclo
            LEFT JOIN notita n ON n.Nota = c.Promedio
            WHERE LTRIM(RTRIM(c.Numero)) = ? AND c.Alumno = ?
            ORDER BY ci.Numero, c.Nombre
        ", [trim($numero), trim($alumno)]);

        return $this->convierteConsultaAObjeto($rows);
    }
}
