<?php

namespace App\Http\Controllers\Api;

use App\Alumno;
use App\Curricula;
use App\Http\Controllers\Controller;
use App\Models\Sga\AlumnoConvalidacion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlumnoConvalidacionesController extends Controller
{
    public function historial(Request $request)
    {
        $this->validate($request, [
            'alumno' => 'required|string',
        ]);

        $historial = AlumnoConvalidacion::query()
            ->from('sga.alumno_convalidaciones as ac')
            ->leftJoin('Rendimiento as r', 'r.Rendimiento', '=', 'ac.rendimiento_id')
            ->leftJoin('Curso as ch', function ($join) {
                $join->on('ch.Escuela', '=', 'ac.escuela_hasta');
                $join->on('ch.Curricula', '=', 'ac.curricula_hasta');
                $join->on('ch.Curso', '=', 'ac.curso_hasta');
            })
            ->leftJoin('Curso as cd1', function ($join) {
                $join->on('cd1.Escuela', '=', 'ac.escuela_desde_1');
                $join->on('cd1.Curricula', '=', 'ac.curricula_desde_1');
                $join->on('cd1.Curso', '=', 'ac.curso_desde_1');
            })
            ->leftJoin('Curso as cd2', function ($join) {
                $join->on('cd2.Escuela', '=', 'ac.escuela_desde_2');
                $join->on('cd2.Curricula', '=', 'ac.curricula_desde_2');
                $join->on('cd2.Curso', '=', 'ac.curso_desde_2');
            })
            ->select([
                'ac.id',
                'ac.alumno',
                'ac.semestre',
                'ac.tipo_equivalencia',
                'ac.tipo_resolucion',
                'ac.resolucion',
                'ac.escuela_hasta',
                'ac.curricula_hasta',
                'ac.curso_hasta',
                'ac.escuela_desde_1',
                'ac.curricula_desde_1',
                'ac.curso_desde_1',
                'ac.escuela_desde_2',
                'ac.curricula_desde_2',
                'ac.curso_desde_2',
                'ac.observaciones',
                'ac.usuario_registro',
                'ac.fecha_registro',
                DB::raw('ISNULL(ac.promedio, r.Promedio) as promedio'),
                DB::raw('ch.Nombre as curso_hasta_nombre'),
                DB::raw('cd1.Nombre as curso_desde_1_nombre'),
                DB::raw('cd2.Nombre as curso_desde_2_nombre'),
            ])
            ->where('ac.alumno', $request->input('alumno'))
            ->orderBy('ac.fecha_registro', 'desc')
            ->orderBy('ac.id', 'desc')
            ->get();

        $historial = $historial->map(function ($item) {
            $item->fecha_registro = Carbon::parse($item->fecha_registro)->format('d/m/Y H:i a');
            return $item;
        });

        return response()->json($historial);
    }

    public function curriculas(Request $request)
    {
        $this->validate($request, [
            'escuela' => 'required|string',
        ]);

        $escuela = (string) $request->input('escuela');

        $curriculas = Curricula::query()
            ->select(['Curricula', 'Vigente', 'Activo'])
            ->where('Escuela', $escuela)
            ->orderBy('Curricula', 'desc')
            ->get();

        return response()->json($curriculas);
    }

    public function cursos(Request $request)
    {
        $this->validate($request, [
            'escuela' => 'required|string',
            'curricula' => 'required|string',
        ]);

        $escuela = (string) $request->input('escuela');
        $curricula = (string) $request->input('curricula');

        $cursos = DB::connection('sqlsrv')->select(
            'EXEC plan_curricular.kw_escuela_equivalencias_listar_cursos ?,?',
            [$escuela, $curricula]
        );

        return response()->json(collect($cursos)->values());
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'alumno' => 'required|string',
            'semestre' => 'required|string|max:10',
            'tipo_equivalencia' => 'required|in:I,X',
            'resolucion' => 'required|string|max:100',
            'tipo_resolucion' => 'required|in:TI,TX,CX',
            'promedio' => 'required|numeric|min:0|max:20',
            'observaciones' => 'nullable|string|max:500',

            'hasta.curso' => 'required|string|max:20',

            'desde' => 'array',
            'desde.*.escuela' => 'required_with:desde|string|max:10',
            'desde.*.curricula' => 'required_with:desde|string|max:10',
            'desde.*.curso' => 'required_with:desde|string|max:20',
        ]);

        $tipo = (string) $request->input('tipo_equivalencia');
        $desde = collect($request->input('desde', []))->values();

        if ($tipo === 'I' && ($desde->count() < 1 || $desde->count() > 2)) {
            return response()->json([
                'message' => 'La convalidacion interna requiere seleccionar 1 o 2 cursos de origen.',
            ], 422);
        }
        if ($tipo === 'X' && $desde->count() > 0) {
            return response()->json([
                'message' => 'La convalidacion externa no debe incluir cursos de origen.',
            ], 422);
        }

        $alumno = Alumno::query()
            ->where('alumno', $request->input('alumno'))
            ->first();

        if (!$alumno) {
            return response()->json(['message' => 'Alumno no encontrado.'], 404);
        }

        $hasta = [
            'escuela' => $alumno->Escuela,
            'curricula' => $alumno->Curricula,
            'curso' => data_get($request->input('hasta', []), 'curso'),
        ];
        $desde1 = $desde->get(0);
        $desde2 = $desde->get(1);
        $resolucion = (string) $request->input('resolucion');

        $duplicado = AlumnoConvalidacion::query()
            ->where('alumno', $alumno->alumno)
            ->where('semestre', $request->input('semestre'))
            ->where('tipo_equivalencia', $tipo)
            ->where('escuela_hasta', $hasta['escuela'])
            ->where('curricula_hasta', $hasta['curricula'])
            ->where('curso_hasta', $hasta['curso'])
            ->where('escuela_desde_1', isset($desde1['escuela']) ? $desde1['escuela'] : null)
            ->where('curricula_desde_1', isset($desde1['curricula']) ? $desde1['curricula'] : null)
            ->where('curso_desde_1', isset($desde1['curso']) ? $desde1['curso'] : null)
            ->where('escuela_desde_2', isset($desde2['escuela']) ? $desde2['escuela'] : null)
            ->where('curricula_desde_2', isset($desde2['curricula']) ? $desde2['curricula'] : null)
            ->where('curso_desde_2', isset($desde2['curso']) ? $desde2['curso'] : null)
            ->where('resolucion', $resolucion)
            ->exists();

        if ($duplicado) {
            return response()->json([
                'message' => 'La convalidacion ya existe con los mismos datos.',
            ], 422);
        }

        $usuarioRegistro = method_exists(user(), 'getUsername') ? user()->getUsername() : user()->getId();
        $estacionRegistro = request()->ip() ?: '127.0.0.1';
        $fechaRegistro = Carbon::now();

        $resultado = DB::connection('sqlsrv')->transaction(function () use (
            $request,
            $alumno,
            $hasta,
            $tipo,
            $desde1,
            $desde2,
            $usuarioRegistro,
            $estacionRegistro,
            $fechaRegistro
        ) {
            $payloadRendimiento = [
                    'Sede' => '01',
                    'Escuela' => $hasta['escuela'],
                    'Curricula' => $hasta['curricula'],
                    'Curso' => $hasta['curso'],
                    'Semestre' => $request->input('semestre'),
                    'Seccion' => 1,
                    'Alumno' => $alumno->alumno,
                    'TipoAprobado' => 'Q',
                    'Grupo' => 1,
                    'Trabajador' => '',
                    'Promedio' => $request->input('promedio'),
                    'PromedioIngresado' => $request->input('promedio'),
                    'Digitado' => 0,
                    'Inconsistencia' => 0,
                    'Corregido' => 0,
                    'Aplazado' => 'NP',
                    'EsAplazado' => 0,
                    'PromedioAntes' => 0,
                    'Inhabilitado' => 0,
                    'TipoEquivalencia' => $tipo,
                    'Escuela1' => isset($desde1['escuela']) ? $desde1['escuela'] : null,
                    'Curricula1' => isset($desde1['curricula']) ? $desde1['curricula'] : null,
                    'Curso1' => isset($desde1['curso']) ? $desde1['curso'] : null,
                    'Escuela2' => isset($desde2['escuela']) ? $desde2['escuela'] : null,
                    'Curricula2' => isset($desde2['curricula']) ? $desde2['curricula'] : null,
                    'Curso2' => isset($desde2['curso']) ? $desde2['curso'] : null,
                    'Resolucion' => $request->input('resolucion'),
                    'TipoResolucion' => $request->input('tipo_resolucion'),
                    'FichaMatricula' => 2,
                    'Vez' => 1,
                    'FechaRegistro' => $fechaRegistro,
                    'EstacionRegistro' => $estacionRegistro,
                    'UsuarioRegistro' => $usuarioRegistro,
                    'Observaciones' => $request->input('observaciones'),
            ];

            DB::connection('sqlsrv')
                ->table('Rendimiento')
                ->insert($payloadRendimiento);

            // Se consulta el ID real en Rendimiento para evitar conflictos con triggers.
            $rendimientoId = DB::connection('sqlsrv')
                ->table('Rendimiento')
                ->where('Sede', $payloadRendimiento['Sede'])
                ->where('Escuela', $payloadRendimiento['Escuela'])
                ->where('Curricula', $payloadRendimiento['Curricula'])
                ->where('Curso', $payloadRendimiento['Curso'])
                ->where('Semestre', $payloadRendimiento['Semestre'])
                ->where('Seccion', $payloadRendimiento['Seccion'])
                ->where('Alumno', $payloadRendimiento['Alumno'])
                ->where('TipoAprobado', $payloadRendimiento['TipoAprobado'])
                ->where('Grupo', $payloadRendimiento['Grupo'])
                ->orderBy('Rendimiento', 'desc')
                ->value('Rendimiento');

            if (!$rendimientoId) {
                throw new \RuntimeException('No se pudo obtener el ID de Rendimiento insertado.');
            }

            $convalidacion = AlumnoConvalidacion::create([
                'alumno' => $alumno->alumno,
                'semestre' => $request->input('semestre'),
                'tipo_equivalencia' => $tipo,
                'escuela_hasta' => $hasta['escuela'],
                'curricula_hasta' => $hasta['curricula'],
                'curso_hasta' => $hasta['curso'],
                'escuela_desde_1' => isset($desde1['escuela']) ? $desde1['escuela'] : null,
                'curricula_desde_1' => isset($desde1['curricula']) ? $desde1['curricula'] : null,
                'curso_desde_1' => isset($desde1['curso']) ? $desde1['curso'] : null,
                'escuela_desde_2' => isset($desde2['escuela']) ? $desde2['escuela'] : null,
                'curricula_desde_2' => isset($desde2['curricula']) ? $desde2['curricula'] : null,
                'curso_desde_2' => isset($desde2['curso']) ? $desde2['curso'] : null,
                'resolucion' => $request->input('resolucion'),
                'tipo_resolucion' => $request->input('tipo_resolucion'),
                'promedio' => $request->input('promedio'),
                'observaciones' => $request->input('observaciones'),
                'usuario_registro' => $usuarioRegistro,
                'estacion_registro' => $estacionRegistro,
                'fecha_registro' => $fechaRegistro,
                'rendimiento_id' => $rendimientoId,
            ]);

            return $convalidacion;
        });

        return response()->json([
            'message' => 'Convalidacion registrada correctamente.',
            'data' => $resultado,
        ], 201);
    }

    public function destroy($id)
    {
        $convalidacion = AlumnoConvalidacion::find($id);
        if (!$convalidacion) {
            return response()->json(['message' => 'Convalidacion no encontrada.'], 404);
        }

        DB::connection('sqlsrv')->transaction(function () use ($convalidacion) {
            if ($convalidacion->rendimiento_id) {
                DB::connection('sqlsrv')
                    ->table('Rendimiento')
                    ->where('Rendimiento', $convalidacion->rendimiento_id)
                    ->delete();
            }

            $convalidacion->delete();
        });

        return response()->json([
            'message' => 'Convalidacion eliminada correctamente.',
        ], 200);
    }

    public function updatePromedio(Request $request, $id)
    {
        $this->validate($request, [
            'semestre' => 'required|string|max:20',
            'promedio' => 'required|numeric|min:0|max:20',
            'resolucion' => 'required|string|max:100',
        ]);

        $convalidacion = AlumnoConvalidacion::find($id);
        if (!$convalidacion) {
            return response()->json(['message' => 'Convalidacion no encontrada.'], 404);
        }

        $semestre = $request->input('semestre');
        $promedio = $request->input('promedio');
        $resolucion = $request->input('resolucion');

        DB::connection('sqlsrv')->transaction(function () use ($convalidacion, $semestre, $promedio, $resolucion) {
            $convalidacion->semestre = $semestre;
            $convalidacion->promedio = $promedio;
            $convalidacion->resolucion = $resolucion;
            $convalidacion->save();

            if ($convalidacion->rendimiento_id) {
                DB::connection('sqlsrv')
                    ->table('Rendimiento')
                    ->where('Rendimiento', $convalidacion->rendimiento_id)
                    ->update([
                        'Semestre' => $semestre,
                        'Promedio' => $promedio,
                        'PromedioIngresado' => $promedio,
                        'Resolucion' => $resolucion,
                    ]);
            }
        });

        return response()->json([
            'message' => 'Promedio, resolucion y semestre actualizados correctamente.',
        ], 200);
    }
}
