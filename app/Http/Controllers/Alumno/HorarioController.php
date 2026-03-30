<?php

namespace App\Http\Controllers\Alumno;

use App\Alumno;
use App\Ciclo;
use App\HorarioAlt;
use App\Models\Audit\Alumno\Horario;
use App\Models\Audit\IngresoHorario;
use DB;
use PDF;
use App\Models\Maestros\Semestre;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class HorarioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Alumno $alumno)
    {
        $this->authorizeForUser(user(), 'manage', $alumno);

        $semestres = $alumno->rendimientosSinCurricula()->where('TipoAprobado', 'M')->select('Semestre', 'Escuela')->distinct()->lists('Semestre');
        $ciclos = Ciclo::whereBetween('Valor', [1, 12])->orderBy('Numero')->get();
        return view('app.alumno.horario.index', compact('semestres', 'alumno', 'ciclos'));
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
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Alumno $alumno, $id, Request $request)
    {

        $this->authorizeForUser(user(), 'ver_reportes_generales', $alumno);


        if (guard() == 'alumno') {
           // abort(403, 'El proceso de ingreso de horarios aun no ha terminado');


            if ($alumno->escuela->horario()) {
                if (!$alumno->escuela->horario()->validado) {
                    abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
                }
            } else {
                abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
            }

            if($alumno->getId() != user()->getId()){
                IngresoHorario::create([
                    'perfil_id' => $alumno->getId(),
                    'perfil_type' => get_class($alumno),
                    'ingresante_id' => user()->getId(),
                    'ingresante_type' => get_class(user()),
                    'correcto' => 0
                ]);
                return abort(403, 'Se ha encontrado actividad inusual en su cuenta de usuario, los datos de su sesión fueron guardados para su auditoría.');
            }
            IngresoHorario::create([
                'perfil_id' => $alumno->getId(),
                'perfil_type' => get_class($alumno),
                'ingresante_id' => user()->getId(),
                'ingresante_type' => get_class(user()),
                'correcto' => 1
            ]);
        }
        if(guard()=='admin'){
            IngresoHorario::create([
                'perfil_id' => $alumno->getId(),
                'perfil_type' => get_class($alumno),
                'ingresante_id' => user()->getId(),
                'ingresante_type' => get_class(user()),
                'correcto' => 0
            ]);
        }

        $semestre = Semestre::findOrFail($id);
       /* $horario = DB::connection('sqlsrv')->selectOne("exec spIT_CAReporteHorarioAlumnoZet ?,?,?",
            ['01', $semestre->Semestre, $alumno->getId()]);
*/
        $horario = collect(DB::connection('sqlsrv')->select("exec kw_alumno_horario_personalizado ?,?",
            [$alumno->getId(), $semestre->Semestre]));
        $titulos = $horario->groupBy('Numero');
        $horario = $horario->groupBy('Horario');
        $horas = HorarioAlt::select('Horario as id', 'HoraIni as hora_inicio', 'HoraFin as hora_fin', 'Turno as turno')->where('Dia', 'LU')->where('programable', 1)->get();
        $horas->map(function ($hora) {
            $hora->id = (int)$hora->id;
            $hora->hora_inicio = \Carbon\Carbon::parse($hora->hora_inicio)->format('g:i');
            $hora->hora_inicio_alt = \Carbon\Carbon::parse($hora->hora_inicio)->format('H:i');
            $hora->hora_fin = \Carbon\Carbon::parse($hora->hora_fin)->format('g:ia');
            $hora->hora_fin_alt = \Carbon\Carbon::parse($hora->hora_fin)->format('H:i');
            return $hora;
        });

        if ($request->has('pdf')) {
            return PDF::loadView('app.alumno.horario.print', compact('horario', 'semestre', 'alumno', 'titulos', 'horas'))
                //->setOrientation('landscape')
                ->setPaper('B4', 'portrait')
                ->stream('Horario personalizado - ' . $alumno->getName() . '.pdf');
        }
        return view('app.alumno.horario.show', compact('horario', 'semestre', 'alumno', 'titulos', 'horas'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
    public function destroy($id)
    {
        //
    }
}
