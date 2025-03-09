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
        if ($request->has('tema')) {
            $this->validate($request, [
                'tema' => 'required'
            ]);

            if ($request->get('tema') == $clase->tema) {
                return $clase->tema;
            }
            
            $clase->tema = $request->get('tema');
            $clase->validado = true;
            $clase->estado = 'COMPLETADO';
            $clase->validador_id = user()->getId();
            $clase->validador_type = get_class(user());
            $clase->save();

            dd($clase);
            return $clase->tema;
        } else {
            $this->validate($request, [
                'contra' => 'required',
                'validado' => 'required',
                'delegado' => 'required'
            ]);
            $alumno = Alumno::findOrFail($request->get('delegado'));
            $contrabd = $alumno->password;
            $password = $request->get('contra');
            if (Hash::check($password, $alumno->getPassword())) {

                $clase->update([
                    'validado' => 1,
                    'estado' => 'COMPLETADO',
                    'validador_id' => user()->getId(),
                    'validador_type' => get_class(user()),
                    'fecha_ingreso' => $date,
                    'alumno' => $request->get('delegado')
                ]);
            
                return response(['message' => 'Asistencia validada correctamente', 200]);
            } else {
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
        }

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
