<?php

namespace App\Http\Controllers\Inasistencia;

use App\Alumno;
use App\Models\Asistencia\Clases;
use App\Models\Asistencia\ValidacionAsistencias;
use App\Trabajador;
use App\Http\Requests\TrabajadorRequest as Request;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Faker\Provider\DateTime;
use Illuminate\Support\Facades\Hash;

class ClaseController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param Trabajador $trabajador
     * @param Clases $clase
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Trabajador $trabajador, $clase_id, Request $request)
    {
        //REGISTRAR LAS INASISTENCIAS
        $tipo = $request->get('tipo');
        $curso_programado_id = $request->get('curso_programado_id');
        $curso_programado_type = $request->get('curso_programado_type');
        if ($curso_programado_type == 'AppCursoProgramado') {
            $curso_programado_type = 'App\CursoProgramado';
        }
        if ($curso_programado_type == 'AppCursoProgramadoGrupo') {
            $curso_programado_type = 'App\CursoProgramadoGrupo';
        }

        $alumnos = DB::connection('sqlsrv')->select(
            "exec asistencia.kv_Listar_alumnos_ahora ?,?,?,?",
            [$curso_programado_id, $curso_programado_type, $clase_id, $tipo]
        );
        $alumnos = collect($alumnos);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);
        $clase = Clases::findOrFail($clase_id);
        $clase->tema = encode($clase->tema);
        $clase->tema_programado = encode($clase->tema_programado);
        return compact('alumnos', 'clase');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Trabajador $trabajador
     * @param Clases $clase
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function edit(Trabajador $trabajador, $curso_programado_id, Request $request)
    {
        $tipo = $request->get('tipo');
        $clase_id = $request->get('clase_id');
        $curso_programado_type = $request->get('curso_programado_type');
        $cursos = DB::connection('sqlsrv')->select(
            "exec asistencia.kv_Listar_alumnos_ahora ?,?,?,?",
            [$curso_programado_id, $curso_programado_type, $clase_id, $tipo]
        );

        $cursos = collect($cursos);

        return view('asistencia.docente.curso.edit', [
            'docente' => $trabajador,
            'cursos' => $cursos,
            'clase_id' => $clase_id,
            'curso_programado_type' => $curso_programado_type,
            'curso_programado_id' => $curso_programado_id,
            'tipo' => $tipo
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param Clases $clase
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function update(Request $request, Trabajador $trabajador, Clases $clase)
    {
        $date = Carbon::now();

        if ($request->has('validar')) {
            $clase->update(['validado' => true, 'estado' => 'COMPLETADO', 'validador_id' => user()->getId(), 'validador_type' => get_class(user())]);
        }
        if ($request->has('observacion') && user()->administrador()) {
            $clase->update([
                'observacion' => $request->get('observacion')
            ]);
            return $clase->observacion;
        }
        if ($request->has('justificacion')) {
            if ($request->get('justificacion') == $clase->justificacion) {
               // return $clase->justificacion;
            }
            $clase->update([
                'justificacion' => $request->get('justificacion'),
                'fecha_regularizacion' => $date,
                'regularizado' => 1,
                'num_regularizacion' => 2
            ]);
            return $clase->justificacion;
        }

        // Doble validación (inicio|fin): guarda tema + registra si fue dentro/fuera de ventana
        if ($request->has('tipo_validacion')) {
            return $this->registrarValidacion($request, $clase, $date);
        }

        // Persistencia de tema suelta (p.ej. regularización): ya no cierra ni valida la clase
        if ($request->has('tema')) {
            $this->validate($request, [
                'tema' => 'required'
            ]);

            if ($request->get('tema') == $clase->tema) {
                return $clase->tema;
            }

            $clase->tema = $request->get('tema');
            $clase->save();

            return $clase->tema;
        }

        // Compatibilidad: validación única previa (sin tipo_validacion)
        $this->validate($request, [
            'contra' => 'required',
            'validado' => 'required',
            'delegado' => 'required'
        ]);
        $alumno = Alumno::findOrFail($request->get('delegado'));
        $contrabd = $alumno->password;
        $password = $request->get('contra');
        if (!Hash::check($password, $alumno->getPassword())) {
            $clase->update([
                'validado' => 1,
                'estado' => 'COMPLETADO',
                'validador_id' => user()->getId(),
                'validador_type' => get_class(user()),
                'fecha_ingreso' => $date,
                'alumno' => $request->get('delegado')
            ]);

            return response(['message' => 'Asistencia validada correctamente', 200]);
        }

        ValidacionAsistencias::create([
            'clase_id' => $clase->id,
            'Alumno' => $request->get('delegado'),
            'password_ingresado' => $password,
            'password_actual' => $contrabd,
            'fecha_registro' => $date,
            'usuario' => user()->getId()
        ]);
        return response(['message' => 'No se pudo validar'], 401);
    }

    /**
     * Valida inicio o fin de clase, guarda el tema y marca si ocurrió dentro de la ventana (±10 min).
     */
    protected function registrarValidacion(Request $request, Clases $clase, Carbon $date)
    {
        $this->validate($request, [
            'tipo_validacion' => 'required|in:inicio,fin',
            'tema' => 'required',
            'contra' => 'required',
            'delegado' => 'required',
        ]);

        $tipo = $request->get('tipo_validacion');
        $delegado = $request->get('delegado');

        if ($tipo === 'inicio' && $clase->validacion_inicio_at) {
            return response(['message' => 'La validación de inicio ya fue registrada'], 422);
        }
        if ($tipo === 'fin' && $clase->validacion_fin_at) {
            return response(['message' => 'La validación de fin ya fue registrada'], 422);
        }

        // Mismo delegado en ambas validaciones
        if ($clase->alumno && $clase->alumno != $delegado) {
            return response(['message' => 'Debe validar con el mismo delegado'], 422);
        }

        $alumno = Alumno::findOrFail($delegado);
        $contrabd = $alumno->password;
        $password = $request->get('contra');

        if (!Hash::check($password, $alumno->getPassword())) {
            ValidacionAsistencias::create([
                'clase_id' => $clase->id,
                'Alumno' => $delegado,
                'password_ingresado' => $password,
                'password_actual' => $contrabd,
                'fecha_registro' => $date,
                'usuario' => user()->getId()
            ]);
            return response(['message' => 'No se pudo validar, contraseña incorrecta'], 401);
        }

        $enVentana = $this->estaEnVentanaValidacion($clase, $tipo, $date);

        $data = [
            'tema' => $request->get('tema'),
            'validado' => 1,
            'estado' => 'COMPLETADO',
            'validador_id' => user()->getId(),
            'validador_type' => get_class(user()),
            'fecha_ingreso' => $clase->fecha_ingreso ?: $date,
            'alumno' => $delegado,
        ];

        $usuarioValidadorId = (string) user()->getId();

        if ($tipo === 'inicio') {
            $data['validacion_inicio_at'] = $date;
            $data['validacion_inicio_en_ventana'] = $enVentana;
            $data['usuario_validador_inicio_id'] = $usuarioValidadorId;
            $mensaje = 'Validación de inicio registrada correctamente';
        } else {
            $data['validacion_fin_at'] = $date;
            $data['validacion_fin_en_ventana'] = $enVentana;
            $data['usuario_validador_fin_id'] = $usuarioValidadorId;
            $mensaje = 'Validación de fin registrada correctamente';
        }

        $clase->update($data);

        return response([
            'message' => $mensaje,
            'clase' => $clase->fresh(),
            'en_ventana' => $enVentana,
        ], 200);
    }

    /**
     * Ventana de ±10 minutos respecto a fecha_inicio (inicio) o fecha_fin (fin).
     */
    protected function estaEnVentanaValidacion(Clases $clase, $tipo, Carbon $now)
    {
        $holguraMinutos = 10;
        $referencia = $tipo === 'inicio'
            ? Carbon::parse($clase->fecha_inicio)
            : Carbon::parse($clase->fecha_fin);

        return $now->between(
            $referencia->copy()->subMinutes($holguraMinutos),
            $referencia->copy()->addMinutes($holguraMinutos)
        );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Lista intentos de validación (audit.validacion_asistencias) de una clase.
     */
    public function validaciones(Trabajador $trabajador, $clase)
    {
        $claseModel = Clases::findOrFail($clase);
        $validaciones = ValidacionAsistencias::where('clase_id', $clase)
            ->orderBy('fecha_registro', 'desc')
            ->get();

        return view('asistencia.docente.curso.validaciones', [
            'docente' => $trabajador,
            'clase' => $claseModel,
            'validaciones' => $validaciones,
        ]);
    }

    public function regularizar(Trabajador $trabajador, $curso_programado_id, Request $request)
    {
        if (!user()->administrador()) {
            if (!config('settings.asistencias_regularizar')) {
                abort(403, 'No tiene permisos para regularizar asistencias');
            }
        }

        $tipo = $request->get('tipo');
        $clase_id = $request->get('clase_id');
        $curso_programado_type = $request->get('curso_programado_type');
        $clase = Clases::findOrFail($clase_id);

        if ($clase->tema && Carbon::parse($clase->fecha_inicio)->isPast() && $clase->estado == 'pendiente') {
            $clase->update(
                ['estado' => 'COMPLETADO']
            );
        }

        return view('asistencia.docente.curso.regularizar', [
            'docente' => $trabajador,
            'clase_id' => $clase_id,
            'curso_programado_type' => $curso_programado_type,
            'curso_programado_id' => $curso_programado_id,
            'tipo' => $tipo,
            'clase' => $clase
        ]);
    }
}
