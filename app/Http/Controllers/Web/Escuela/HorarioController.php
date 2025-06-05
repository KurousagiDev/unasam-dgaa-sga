<?php

namespace App\Http\Controllers\Web\Escuela;

use App\CargaLectiva;
use App\Ciclo;
use App\Escuela;
use App\Http\Controllers\Controller;
use App\Models\Maestros\Ambiente;
use App\Semestre;
use App\Trabajador;
use App\Traits\AsignaVariables;
use DB;
use PDF;
use Illuminate\Http\Request;

use App\Http\Requests;

class HorarioController extends Controller
{
    use AsignaVariables;

    public function show(Escuela $escuela, $semestre, Request $request)
    {
        abort(403, 'Los horarios están siendo procesados');

        if (guard() == 'alumno') {
            if ($escuela->horario()) {
                if (!$escuela->horario()->validado) {
                    abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
                }
            } else {
                abort(403, 'La matrícula no se encuentra habilitada. Los horarios no fueron validados por su DIRECCIÓN DE ESCUELA.');
            }

            if ($escuela->escuela_id != user()->Escuela) {
                abort(403, 'No puede realizar esta acción, los datos de su sesión quedaron rgistrados con fines de auditoría');
            }
        }

        $ciclos = [];
        $semestre = Semestre::findOrFail($semestre);

        $curricula = $this->asignarVariable('curricula', $escuela->curricula(true)->firstOrFail()->Curricula, $request);
        $ciclo = $request->has('ciclo') ? $request->get('ciclo') : 'All';
        $ciclos_nombres = [$ciclo];
        if ($ciclo == 'All') {
            $ciclos_nombres = Ciclo::where('Ciclo', 'not like', 'E%')->pluck('Ciclo');
        }
        $ciclos = collect([]);
        foreach ($ciclos_nombres as $ciclo) {
            $secciones = DB::connection('sqlsrv')->select('EXEC kw_horario_listar_secciones ?,?,?,?,?', [
                '01', $semestre->Semestre, $escuela->getId(), $curricula, $ciclo
            ]);

            $horarios = collect([]);

            foreach ($secciones as $seccion) {
                $binds = [
                    '01', $semestre->Semestre, $escuela->getId(), $ciclo, $seccion->seccion, $curricula
                ];
                $cabecera = DB::connection('sqlsrv')->select('EXEC kw_horario_ciclo_cabecera ?,?,?,?,?,?', $binds);

                $cuerpo = DB::connection('sqlsrv')->select('EXEC kw_horario_ciclo_cuerpo ?,?,?,?,?,?', $binds);
                $horarios->push([
                    'cabecera' => $cabecera,
                    'cuerpo' => $cuerpo,
                    'seccion' => $seccion->seccion
                ]);
            }
            $ciclos->push([
                'horarios' => $horarios,
                'ciclo' => $ciclo,
            ]);
        }
        // return view('app.horario.show', compact('semestre', 'secciones', 'escuela', 'ciclos', 'curricula'));
        return PDF::loadView('app.horario.show', compact('semestre', 'secciones', 'escuela', 'ciclos', 'curricula'))
            ->setOption('footer-center', 'P-[page]')->stream('Horario - ' . $escuela->abreviatura . ' - ' . $ciclo . '.pdf');
    }

    public function index(Escuela $escuela)
    {
        if (!user()->esDirectorEscuela() && !user()->administrador() && !user()->esCoordinadorNivelacion()) {
            abort(403);
        }
        $ciclos = Ciclo::whereBetween('Valor', [1, 12])->orderBy('Valor')->get();
        $ciclos->map(function ($ciclo) {
            $ciclo->Tipo = 'O';
            if (in_array(trim($ciclo->Ciclo), ['E', 'ES', 'EC'])) {
                $ciclo->Tipo = 'E';
            }
            return $ciclo;
        });

        $semestres = Semestre::orderBy('Semestre', 'Desc')->get();
        $semestre = config('settings')->semestre;
        $escuelas = user()->escuelas;
        $ambientes = Ambiente::select('Ambiente')->get();
        $curriculas = CargaLectiva::where('Semestre', $semestre)->where('Escuela', $escuela->escuela_id)
            ->select('Curricula')->distinct('Curricula')->pluck('Curricula');

        $trabajadores = CargaLectiva::where('Semestre', $semestre)->where('Escuela', $escuela->escuela_id)
            ->select('Trabajador')->pluck('Trabajador');
        $docentes = Trabajador::whereIn('Trabajador', $trabajadores)->select('Trabajador', 'NombreCompleto')->get();

        return view('app.horario.index', compact('escuela', 'curriculas', 'ciclos', 'semestres', 'escuelas', 'semestre', 'ambientes', 'docentes'));
    }

    public function edit(Escuela $escuela, $semestre, Request $request)
    {
        if (!user()->administrador()) {
            if (!user()->esJefeLaboratorio() /*&& !user()->escuelas->contains('id', '25')*/) {
                 return view('aviso', [
                     'mensaje' => 'En estos momentos se están realizando los horarios de los laboratorios de ciencias básicas. <br> La programación de horarios estará habilitada a partir del día <strong>28/08/2018 11:00:00 AM</strong>'
                 ]);
             }

        }
        return view('aviso', [
            'mensaje' => 'En estos momentos se están realizando los horarios de los laboratorios de ciencias básicas. <br> La programación de horarios estará habilitada a partir del día <strong>28/08/2018 11:00:00 AM</strong>'
        ]);
        $sede = $this->inicializarSede($request);
        $semestre = Semestre::findOrFail($semestre);

        return view('app.escuela.horario.edit', compact('semestre', 'escuela'));
    }

    public function store(Escuela $escuela, Request $request)
    {
        if (!user()->esDirectorEscuela() && !user()->administrador() && !user()->esCoordinadorNivelacion()) {
            abort(403);
        }

        $sede = $this->asignarVariable('sede', '01', $request);
        $curso = (object)$request->get('curso');
        $grupo = '1';
        $tipoHora = 'T';
        $trabajador = $curso->seccion['TrabajadorTeoria'];

        if ($request->get('seleccion') != 'T') {
            $grupo = substr($request->get('seleccion'), -1);
            $tipoHora = 'P';
            $trabajador = collect($curso->seccion['grupos'])->where('Grupo', $grupo)->first()['Trabajador'];
        }

        $datos = [
            $sede, $escuela->escuela_id, $curso->Curricula, $curso->Curso, $request->get('semestre'), $request->get('seccion')
            , $grupo, $request->get('hora'), $request->get('ambiente'), $tipoHora, $trabajador
        ];

        $dato = DB::connection('sqlsrv')->insert("exec spIT_CACargaLectivaNuevo ?,?,?,?,?,?,?,?,?,?,?", $datos);

        dd($datos);
    }


    public function generarHorario(Escuela $escuela, $semestre)
    {
        return view('app.horario.generar', compact('escuela', 'semsetre'));
    }

    public function guardarHorarioGenerado(Escuela $escuela, $semestre, Request $request)
    {
        DB::connection('sqlsrv')->insert('EXEC sga.kw_generar_horarios ?', [$escuela->escuela_id]);
        return redirect(route('escuela.horario.show', [$escuela, $semestre, 'ciclo' => 'All']));
    }


    public function showAll(Escuela $escuela, Request $request)
    {
        if (!user()->administrador()) {
            abort(403);
        }
        $semestre =  $this->inicializarSemestre($request);
        $semestre = Semestre::findOrFail($semestre);
        $escuelas = Escuela::where('activo', 1)->get();
  
        foreach ($escuelas as $escuela) {
            $escuela->curriculas = collect();
            $curriculas = CargaLectiva::where('Semestre', $semestre->Semestre)->where('Escuela', $escuela->escuela_id)->pluck('Curricula')->unique()->values();
            foreach ($curriculas as $curricula) {
                $ciclo = $request->has('ciclo') ? $request->get('ciclo') : 'All';
                $escuela->ciclos_nombres = [$ciclo];
                if ($ciclo == 'All') {
                    $escuela->ciclos_nombres = Ciclo::where('Ciclo', 'not like', 'E%')->whereIn('Ciclo', ['I','II','III','IV'])->pluck('Ciclo');
                }
                $escuela->curricula = $curricula;
                $escuela->ciclos_new = collect([]);
                
                foreach ($escuela->ciclos_nombres as $ciclo) {
                    $ciclo = trim($ciclo);
                    $secciones = DB::connection('sqlsrv')->select('EXEC kw_horario_listar_secciones ?,?,?,?,?', [
                        '01', $semestre->Semestre, $escuela->getId(), $curricula, $ciclo
                    ]);
                    $horarios = collect([]);

                    foreach ($secciones as $seccion) {
                        $binds = [
                            '01', $semestre->Semestre, $escuela->getId(), $ciclo, $seccion->seccion, $curricula
                        ];
                        $cabecera = DB::connection('sqlsrv')->select('EXEC kw_horario_ciclo_cabecera ?,?,?,?,?,?', $binds);

                        $cuerpo = DB::connection('sqlsrv')->select('EXEC kw_horario_ciclo_cuerpo ?,?,?,?,?,?', $binds);
                        $horarios->push([
                            'cabecera' => $cabecera,
                            'cuerpo' => $cuerpo,
                            'seccion' => $seccion->seccion
                        ]);
                    }

                    $escuela->ciclos_new->push(
                        [
                        'horarios' => $horarios,
                        'ciclo' => $ciclo,
                        'curricula' => $curricula
                        ]
                    );
                }
            
                $escuela->curriculas->push(
                    [
                    'curricula' => $escuela->curricula,
                    'ciclos_new' => $escuela->ciclos_new
                    ]
                );
            }
        }
        
        // return view('app.horario.show', compact('semestre', 'secciones', 'escuela', 'ciclos', 'curricula'));
        return PDF::loadView('app.horario.show_all', compact('semestre', 'secciones', 'escuelas', 'curricula'))
            ->setOption('footer-center', 'P-[page]')->stream('Horario - Todo.pdf');
    }
}
