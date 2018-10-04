<?php

namespace App\Http\Controllers\Alumno;

use App\Alumno;
use App\Models\Audit\Alumno\Horario;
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
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Alumno $alumno, $id, Request $request)
    {
        //abort(403, 'Los horarios están siendo procesados según acuerdo de asamble universtiaria.');
        if (guard() == 'alumno') {
            if ($alumno->escuela->horario()) {
                if (!$alumno->escuela->horario()->validado) {
                    abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
                }
            } else {
                abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
            }
        }
        if ((guard() == 'alumno' && ($alumno->getId() != user()->getId()))) {
            Horario::create([
                'alumno_id' => $alumno->getId(),
                'ingresante_id' => user()->getId(),
                'ingresante_type' => get_class(user())
            ]);
            return abort(403, 'Se ha encontrado actividad inusual en su cuenta de usuario, los datos de su sesión fueron guardados para su auditoría.');
        }
        if(guard()=='admin'){
            Horario::create([
                'alumno_id' => $alumno->getId(),
                'ingresante_id' => user()->getId(),
                'ingresante_type' => get_class(user())
            ]);
        }

        $semestre = Semestre::findOrFail($id);
        $horario = DB::connection('sqlsrv')->selectOne("exec spIT_CAReporteHorarioAlumnoZet ?,?,?",
            ['01', $semestre->Semestre, $alumno->getId()]);

        $horario = collect(DB::connection('sqlsrv')->select("exec kw_alumno_horario_personalizado ?,?",
            [$alumno->getId(), $semestre->Semestre]));
        $titulos = $horario->groupBy('Numero');
        $horario = $horario->groupBy('Horario');

        if ($request->has('pdf')) {
            return PDF::loadView('app.alumno.horario.print', compact('horario', 'semestre', 'alumno', 'titulos'))
                //->setOrientation('landscape')
                ->stream('Horario personalizado - ' . $alumno->getName() . '.pdf');
        }
        return view('app.alumno.horario.show', compact('horario', 'semestre', 'alumno', 'titulos'));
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
