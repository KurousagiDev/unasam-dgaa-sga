<?php

namespace App\Http\Controllers\Api\Escuela;

use App\CargaLectiva;
use App\CargaLectivaEliminada;
use App\Ciclo;
use App\Curso;
use App\HorarioAlt;
use App\Escuela;
use App\Horario;
use App\Semestre;
use App\Trabajador;
use Carbon\Carbon;
use DB;
use App\Traits\AsignaVariables;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Horario2Controller extends Controller
{

    public function __construct()
    {
        $this->middleware('horario_habilitado', ['only' => ['store', 'update', 'destroy', 'edit']]);
    }

    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            
        }
        $semestre = $this->inicializarSemestreAdelantado($request);
        $sede = $this->inicializarSede($request);

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_escuela_horario_lista_cursos ?,?,?', [
            $sede, $escuela->escuela_id, $semestre
        ]));

        if (user()->esJefeLaboratorio() ) {
            $laboratorio = $this->asignarVariable('laboratorio', user()->laboratorios()->first() ? user()->laboratorios()->first()->id : 0, $request);
            $cursos = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_horario_lista_cursos_laboratorio ?,?,?,?', [
                $sede, $escuela->escuela_id, $semestre, $laboratorio
            ]));
        }

        $cursos->map(function ($curso) {
            $curso->nombre = encode($curso->nombre);
            $curso->seleccionado = $curso->seleccionado == 0 ? false : true;
            return $curso;
        });

        return response(compact('cursos'), 200);
    }

    public function secciones($curso, Request $request)
    {
        list($semestre, $sede) = $this->recolectarParametros($request);

        $curso = Curso::select('Curso as codigo', 'Nombre as nombre', 'Ciclo as ciclo', 'TipoCurso as tipo', 'Escuela as escuela_id',
            'Curricula as curricula', 'HorasTeoria as horas_teoria', 'HorasPractica as horas_practica', 'HorasReales as horas_reales')
            ->where('Escuela', $request->get('escuela'))->where('Curricula', $request->get('curricula'))
            ->where('Curso', $curso)->firstOrFail();

        $curso->nombre;

        $secciones = collect(DB::connection('sqlsrv')->select('EXEC kw_escuela_horario_secciones_curso ?,?,?,?,?', [
            $sede, $curso->escuela_id, $curso->curricula, $curso->codigo, $semestre
        ]));

        $secciones->map(function ($seccion) {
            return $seccion->docente = encode($seccion->docente);
        });


        $curso->secciones = $secciones;
        return response(compact('curso'), 200);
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
    public function store(Escuela $escuela, Request $request)
    {


        $sede = $this->inicializarSede($request);
        $curso = (object)$request->get('seccion');
        $horario = (object)$request->get('horario');
        $ambiente = $request->get('ambiente');
        $sin_errores = true;
        $ciclo = Curso::where('Escuela', $curso->escuela_id)->where('Curricula', $curso->curricula)
            ->where('Curso', $curso->codigo)->firstOrFail();

        $turno = HorarioAlt::where('Horario', $horario->hora)->select('Turno', 'Dia')->firstOrFail();
        $ciclo = Ciclo::where('Ciclo', $ciclo->Ciclo)->firstOrFail()->Valor;
        $seccion = $curso->seccion;
        $grupo = $curso->grupo == 0 ? 1 : $curso->grupo;

        $docente = Trabajador::where('Trabajador', $curso->docente_id)->firstOrFail();

        if (!user()->administrador() && !user()->esJefeLaboratorio()) {
            $horas_por_dia = CargaLectiva::join('HorarioAlt', 'CargaLectivaZet.Horario', '=', 'HorarioAlt.Horario')
                ->join('CursoProgramado', function ($join) {
                    $join->on('CursoProgramado.Sede', '=', 'CargaLectivaZet.Sede');
                    $join->on('CursoProgramado.Semestre', '=', 'CargaLectivaZet.Semestre');
                    $join->on('CursoProgramado.Escuela', '=', 'CargaLectivaZet.Escuela');
                    $join->on('CursoProgramado.Curricula', '=', 'CargaLectivaZet.Curricula');
                    $join->on('CursoProgramado.Curso', '=', 'CargaLectivaZet.Curso');
                    $join->on('CursoProgramado.Seccion', '=', 'CargaLectivaZet.Seccion');
                })
                ->where('CargaLectivaZet.Semestre', $curso->semestre)->where('CargaLectivaZet.Trabajador', $curso->docente_id)
                ->where('HorarioAlt.Dia', $turno->Dia)
                ->where('CursoProgramado.tipo', '!=', 'H')
                ->select('CargaLectivaZet.Horario')
                ->distinct('CargaLectivaZet.Horario')
                ->get()
                ->count();
          
            if ($horas_por_dia + 1 > $docente->horas_maximas) {
                $sin_errores = false;
                $mensaje = 'No se pueden asignar más de ' . $docente->horas_maximas . ' horas a un docente por día.';
            }
            
        }

        if ($sin_errores) {

            $semestre = Semestre::find(config('settings.semestre'));
            $es_nivelacion = $semestre->tipo_id == 2;
            $procedure = $es_nivelacion ? 'sga.kw_escuela_horario_store_nivelacion' : 'sga.kw_escuela_horario_store';
            
            try {
                $resultado = DB::connection('sqlsrv')->select("EXEC $procedure ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [
                    $sede, $escuela->escuela_id, $curso->curricula, $curso->codigo, $curso->semestre, $curso->seccion
                    , $curso->grupo == 0 ? 1 : $curso->grupo, $horario->hora, $ambiente, $curso->tipo, $curso->docente_id,
                    0, user()->getId(), get_class(user()), user()->administrador()?1:0]);
                if ($resultado != Null) {
                    $mensaje = encode($resultado[0]->mensaje);
                } else {
                    $mensaje = "Error...";
                }
            } catch (Exception $e) {
                echo $e;
                // exit();
                $mensaje = "Error al procesar la petición a la base de datos";
            }
        }

        $horarios = $this->prepararHorarios($sede, $curso, $ambiente);
        $horarios = $horarios->groupBy('hora');
        //   $horario = $horarios_finales->where('hora', $horario->hora)->first();
        return response(compact('mensaje', 'horarios'), 200);
    }

    /**
     * Display the specified resource.
     *
     * @param Escuela $escuela
     * @param Semestre $semestre
     * @param Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function obtenerHorarios(Escuela $escuela, Semestre $semestre, Request $request)
    {
        $sede = $this->inicializarSede($request);
        $curso = (object)$request->get('seccion');
        $ambiente = (object)$request->get('ambiente');

        $horarios_finales = $this->prepararHorarios($sede, $curso, $ambiente->codigo);

        $horario_programado = collect(DB::connection('sqlsrv')
            ->select("sga.usako_mostrar_horario_curso ?,?,?,?,?,?,?,?", array($sede, $escuela->escuela_id,
                $curso->curricula, $curso->codigo, $curso->semestre, $curso->seccion,
                $curso->tipo == 'T' ? '0' : '1', $curso->grupo)));
        $horario_programado->map(function ($hora) {
            $hora->nombrecompleto = encode($hora->nombrecompleto);
            return $hora;
        });

        $horas = HorarioAlt::select('Horario as id', 'HoraIni as hora_inicio', 'HoraFin as hora_fin', 'Turno as turno')->where('Dia', 'LU')->where('programable', 1)->get();
        $horas->map(function ($hora) {
            $hora->id = (int)$hora->id;
            $hora->hora_inicio = \Carbon\Carbon::parse($hora->hora_inicio)->format('g:i');
            $hora->hora_inicio_alt = \Carbon\Carbon::parse($hora->hora_inicio)->format('H:i');
            $hora->hora_fin = \Carbon\Carbon::parse($hora->hora_fin)->format('g:ia');
            $hora->hora_fin_alt = \Carbon\Carbon::parse($hora->hora_fin)->format('H:i');
            return $hora;
        });
        return response([
            'horarios' => $horarios_finales->groupBy('hora'),
            'horario_programado' => $horario_programado,
            'horas' => $horas
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function obtenHorasProgramadas(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {

        }

        $sede = $this->inicializarSede($request);
        $curso = (object)$request->get('seccion');
        // spIT_CAMostrarHorarioCursoZet Del 2026-0 para atrás
        $horario_programado = collect(DB::connection('sqlsrv')
            ->select("sga.usako_mostrar_horario_curso ?,?,?,?,?,?,?,?", array($sede, $escuela->escuela_id,
                $curso->curricula, $curso->codigo, $curso->semestre, $curso->seccion,
                $curso->tipo == 'T' ? '0' : '1', $curso->grupo)));
        $horario_programado->map(function ($hora) {
            $hora->nombrecompleto = encode($hora->nombrecompleto);

            return $hora;
        });
        return response([
            'horarios' => $horario_programado
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Request $request)
    {

        $sede = $this->inicializarSede($request);
        $curso = (object)$request->get('seccion');
        $ambiente = $request->get('ambiente');
        $horario = (object)$request->get('horario');
        $cargas = $request->get('cargas');
        //  dd(collect($cargas)->flatten());
        //  DB::connection('sqlsrv')->statement("EXEC spIT_CACargaLectivaEliminar ?,?,?,?", array($sede, $curso->semestre, $horario->hora, $ambiente));
        $escuelas_usuario = user()->escuelas()->pluck('escuelas.escuela_id');

        if (user()->id == 66) {
          //  $escuelas_usuario = Escuela::get()->pluck('escuela_id');
        }

        $cargas_a_eliminar = json_encode(CargaLectiva::whereIn('CargaLectiva', collect($cargas)->flatten()->toArray())->get());

        /*
                foreach(collect($cargas)->flatten()->toArray() as $carga){
                    $carga_lectiva = CargaLectiva::find($carga);
                    if($carga_lectiva){
                    CargaLectiva::where('Sede', $carga_lectiva->Sede)->where('Semestre', $carga_lectiva->Semestre)
                        ->where('Horario', $carga_lectiva->Horario)->where('Ambiente', $carga_lectiva->Ambiente)->delete();
                    $carga_lectiva->delete();}
                }
        */


        $cargas_no_modificables = CargaLectiva::whereIn('CargaLectiva', collect($cargas)->flatten()->toArray())->whereIn('Escuela', $escuelas_usuario)
            ->where('modificable', 0)->count();

        if (user()->administrador()) {
            $cargas = CargaLectiva::whereIn('CargaLectiva', collect($cargas)->flatten()->toArray())
                ->whereIn('Escuela', $escuelas_usuario);
        } elseif (user()->esJefeLaboratorio()) {
            $cargas = CargaLectiva::whereIn('CargaLectiva', collect($cargas)->flatten()->toArray())->whereIn('Escuela', $escuelas_usuario)
                ->whereIn('Ambiente', user()->laboratorios()->first()->ambientes()->pluck('ambiente_id'));
        } else {
            $cargas = CargaLectiva::whereIn('CargaLectiva', collect($cargas)->flatten()->toArray())->whereIn('Escuela', $escuelas_usuario)
                ->where('modificable', 1);
        }
        foreach ($cargas->get() as $carga) {

            CargaLectivaEliminada::persist($carga);
        }

        $cargas = $cargas->delete();

        DB::table('auditoria_carga')->insert([
            'accion' => 'Eliminar',
            'descripcion' => $cargas_a_eliminar,
            'usuario' => user()->getName(),
            'created_at' => Carbon::now()->toDateTimeString(),
            //  'cargas' => $cargas
        ]);

        $mensaje = 'Se eliminaron ' . $cargas . ' horarios. ' . $cargas_no_modificables . ' eran no modificables';
        $horarios = $this->prepararHorarios($sede, $curso, $ambiente);
        $horarios = $horarios->groupBy('hora');

        // $horario = $horarios_finales->where('hora', $horario->hora)->first();

        return response(compact('mensaje', 'resultado', 'horarios'), 200);
    }

    /**
     * @param $sede
     * @param $curso
     * @param $ambiente
     * @return \Illuminate\Support\Collection
     */
    private function prepararHorarios($sede, $curso, $ambiente)
    {
        $horarios = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_horario_edit ?,?,?,?,?,?,?,?', [
            $sede, $curso->escuela_id, $curso->curricula, $curso->codigo, $curso->semestre, $ambiente, $curso->docente_id, $curso->seccion
        ]);
        $horarios_finales = collect([]);
        foreach ($horarios as $key => $campo) {
            $array = [];
            foreach ($campo as $key => $value) {
                if (substr($key, -7) == 'ocupado' || $key == 'programable' || $key == 'disponible') {
                    $valor = $value == '1' ? true : false;
                    array_set($array, $key, $valor);
                    continue;
                }
                $valor = encode($value);
                array_set($array, $key, $valor);
                array_set($array, 'habilitado', true);
            }
            $horarios_finales->push($array);
        }
        return $horarios_finales;
    }
    /**
     * Señores directores de escuela, se les recuerda que la programación de horarios del semestre 2018-1 culmina a las 11:59 del 10/04/2018. Es imprescindible que antes de este límite se deba llevar a cabo el proceso de Validar Horarios en el SGA. Decisión que aprueba la elaboración de horarios y permite su publicacición en el SGA. Caso contrario no se llevará a cabo la publicación.
     */
}
