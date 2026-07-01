<?php

namespace App\Http\Controllers;

use App\Models\Sga\Inscripcion;
use App\Semestre;
use App\Silabo;
use App\Trabajador;
use App\Traits\AsignaVariables;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\TrabajadorRequest as Request;
use App\DocenteConfirmacionCorreo;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests;

class TrabajadorController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $this->validate($request, [
            'q' => 'min:4'
        ]);
        $semestre = $this->inicializarSemestre($request);

        $criterio = $request->has('q') ? decode($request->get('q')) : '';
        $incluir_todos = $request->has('a') ? $request->get('a') : false;


        if ($request->has('q')) {
            DB::enableQueryLog();
            $resultados = Trabajador::distinct()->select('Trabajador.Dni', 'Trabajador.NombreCompleto', 'Trabajador.Trabajador', 'Trabajador.DepartamentoAcademico')
                ->where('Trabajador.Dni', 'LIKE', '%' . $criterio . '%')
                ->orWhere('Trabajador.NombreCompleto', 'LIKE', '%' . $criterio . '%')
                ->orWhere('Trabajador.Trabajador', 'LIKE', '%' . $criterio . '%')
                ->whereIn('Trabajador.DepartamentoAcademico', user()->departamentos()->pluck('id')->toArray());
            //  ->get();

            if ($incluir_todos) {
                $resultados->conCarga($semestre);
            }
            $resultados = $resultados->get();

            $time = array_get(DB::getQueryLog(), '0.time');
            DB::disableQueryLog();
            $time = number_format(($time / 1000), 2);

            $resultados->map(function ($resultado) {
                return $resultado->nombre = $resultado->NombreCompleto;
            });
        } else {
            DB::enableQueryLog();
            $resultados = Trabajador::select('Dni', 'NombreCompleto', 'Trabajador', 'DepartamentoAcademico')
                ->whereIn('DepartamentoAcademico', user()->departamentos()->pluck('id')->toArray())->get()->take(5);
            $resultados->map(function ($resultado) {
                return $resultado->nombre = $resultado->NombreCompleto;
            });

            $time = array_get(DB::getQueryLog(), '0.time');
            DB::disableQueryLog();
            $time = number_format(($time / 1000), 2);
        }

        return view('pages.trabajador.index', compact('criterio', 'resultados', 'time', 'semestre'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (guard() != 'admin') {
            abort(403);
        }
        if (user()->esConsultas()) {
            abort(403);
        }
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $departamento = request()->has('departamento') ? request()->get('departamento') : $departamentos->first()->id;
        return view('app.trabajador.create', compact('departamentos', 'departamento'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (guard() != 'admin') {
            abort(403);
        }
        if (user()->esConsultas()) {
            abort(403);
        }
        $datos = $request->all();

        $datos['NombreCompleto'] = $request->get('ApellidoPaterno') . ' ' . $request->get('ApellidoMaterno') . ' ' . $request->get('Nombre');
        $datos['Observaciones'] = 'Creado por dir. departamento - ' . user()->getName();
        $datos['Activo'] = 0;

        $repetidos = Trabajador::where('Trabajador', $datos['Trabajador'])->get();

        if ($repetidos->count() > 0) {
            abort(403, 'YA EXISTE UN DOCENTE CON ESTE CODIGO');
        }
        Trabajador::create($datos);

        return back()->withSuccess('Completado');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Trabajador $trabajador)
    {
        if (!config('settings.ver_cargas')) {
            abort(403, 'Suspendido temporalmente.');
        }
        if (guard() != 'admin') {
            if (!$trabajador->email_verificado) {
                return redirect()->route('trabajador.confirmar.correo', $trabajador)->withError('No tiene acceso a este sistema');
            }
        }
        $semestres = $this->listarSemestres();
        $semestre = $request->get('semestre') ?: $this->inicializarSemestre($request);

        $cursos = collect(DB::connection('sqlsrv')->select(
            'spIT_CAReporteCarga ?,?,?,?,?,?',
            array(
                '01',
                $trabajador->DepartamentoAcademico,
                $semestre,
                'C',
                $trabajador->Trabajador,
                'N'
            )
        ))->groupBy('curso');

        $cursos = $this->asignarColores($cursos);

        $actividad_semestre = collect([]);

        if ($trabajador->actividad_semestral($semestre)->first()) {
            $actividad_semestre = $trabajador->actividad_semestral($semestre)->first()->contenido;
            $actividad_semestre = collect(json_decode($actividad_semestre));

            $actividad_semestre = $actividad_semestre['actividad']->horas;
            $actividad_semestre = collect([
                ['value' => $actividad_semestre->horas_carga, 'name' => 'Carga'],
                ['value' => $actividad_semestre->horas_preparacion, 'name' => 'Preparación de clases'],
                ['value' => $actividad_semestre->horas_tutoria, 'name' => 'Tutoría y consejería'],
                ['value' => $actividad_semestre->horas_investigacion, 'name' => 'Investigación'],
                ['value' => $actividad_semestre->horas_proyeccion, 'name' => 'Proyección Social'],
                ['value' => $actividad_semestre->horas_cargos, 'name' => 'Cargos directivos'],
                ['value' => $actividad_semestre->horas_autoridades, 'name' => 'Autoridades'],
                ['value' => $actividad_semestre->horas_comision_permanente, 'name' => 'Comisiones Permanentes'],
                ['value' => $actividad_semestre->horas_comision_transitorias, 'name' => 'Comisiones Transitorias'],
                ['value' => $actividad_semestre->horas_capacitacion, 'name' => 'Capacitación'],
                ['value' => $actividad_semestre->horas_produccion, 'name' => 'Producción Intelectual'],
                ['value' => $actividad_semestre->horas_registro_digital, 'name' => 'Registro de información digital'],
                ['value' => $actividad_semestre->horas_elaboracion_digital, 'name' => 'Elaboración de material digital']
            ]);
        }

        $titulos = collect([
            'Carga',
            'Preparación de clases',
            'Tutoría y consejería',
            'Investigación',
            'Proyección Social',
            'Cargos directivos',
            'Autoridades',
            'Comisiones Permanentes',
            'Comisiones Transitorias',
            'Producción Intelectual',
            'Capacitación',
            'Registro de información digital',
            'Elaboración de material digital'
        ]);

        $inscrito = $trabajador->inscripcion ? 1 : 0;
        $inscritos = Inscripcion::count();

        $tieneCursosMultiples = DB::connection('sqlsrv')
            ->table('sga.cursos_multiples_semestre_seccion_docentes as sd')
            ->join('sga.cursos_multiples_semestre_secciones as sec', 'sec.id', '=', 'sd.cursos_multiples_semestre_seccion_id')
            ->join('sga.cursos_multiples_semestre as cms', 'cms.id', '=', 'sec.cursos_multiples_semestre_id')
            ->where('sd.docente_id', $trabajador->id)
            ->where('cms.semestre_id', $semestre)
            ->exists();

        if (!$tieneCursosMultiples) {
            $tieneCursosMultiples = DB::connection('sqlsrv')
                ->table('sga.cursos_multiples_semestre_grupo_docentes as gd')
                ->join('sga.cursos_multiples_semestre_grupos as grp', 'grp.id', '=', 'gd.cursos_multiples_semestre_grupo_id')
                ->join('sga.cursos_multiples_semestre_secciones as sec', 'sec.id', '=', 'grp.cursos_multiples_semestre_seccion_id')
                ->join('sga.cursos_multiples_semestre as cms', 'cms.id', '=', 'sec.cursos_multiples_semestre_id')
                ->where('gd.docente_id', $trabajador->id)
                ->where('cms.semestre_id', $semestre)
                ->exists();
        }

        return view('app.trabajador.show', compact('trabajador', 'cursos', 'actividad_semestre', 'titulos', 'inscrito', 'inscritos', 'semestre', 'semestres', 'tieneCursosMultiples'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Trabajador $trabajador
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, Trabajador $trabajador)
    {
        if (user()->esConsultas()) {
            abort(403);
        }
        $trabajador->Direccion = encode($trabajador->Direccion);
        $trabajador->ApellidoPaterno = encode($trabajador->ApellidoPaterno);
        $trabajador->ApellidoMaterno = encode($trabajador->ApellidoMaterno);
        $trabajador->Nombre = encode($trabajador->Nombre);
        $trabajador->NombreCompleto = encode($trabajador->NombreCompleto);
        $trabajador->Observaciones = encode($trabajador->Observaciones);
        $trabajador->Profesion = encode($trabajador->Profesion);

        return view('pages.trabajador.edit')->withTrabajador($trabajador);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Trabajador $trabajador
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Trabajador $trabajador)
    {
        if (user()->esConsultas()) {
            abort(403);
        }
        if ($request->has('password')) {

            $this->validate($request, [
                'password' => 'confirmed|required|min:12',
                'currentPassword' => 'required'
            ]);


            if (!Hash::check($request->get('currentPassword'), $trabajador->getPassword())) {
                return response([
                    'message' => 'El password ingresado no concuerda con su password actual'
                ], 403);
            }

            $trabajador->update([
                'password' => $request->get('password')
            ]);

            return response([
                'message' => 'Password cambiado correctamente'
            ], 200);
        }
        $datos = $request->all();
        $datos['Direccion'] = decode($datos['Direccion']);
        $trabajador->update($datos);
        return back();
        return response([
            'message' => 'Modificado correctamente'
        ], 200);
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
     * @param Trabajador $trabajador
     * @return static
     */
    private function asignarColores($cursos)
    {
        $c = 0;
        foreach ($cursos as $curso) {
            $c++;
            $curso->color = DB::connection('sqlsrv')->table('color')->where('color', $c)->first()->descripcion;
        }
        return $cursos;
    }


    public function carpeta(Trabajador $trabajador, Semestre $semestre)
    {
        $silabos = DB::connection('sqlsrv')->select('EXEC sga.kw_trabajador_silabo_index ?,?', [
            $semestre->Semestre,
            $trabajador->Trabajador
        ]);
        $silabos = $this->convierteConsultaAObjeto($silabos);
        $silabos->map(function ($silabo) use ($semestre) {
            $silabo->silabo = Silabo::where([
                'escuela_id' => $silabo->curso->escuela->id,
                'curricula' => $silabo->curso->curricula,
                'curso' => trim($silabo->curso->codigo),
                'seccion' => $silabo->seccion,
                'semestre' => $semestre->Semestre
            ])->select('slug', 'id')->first();
            return $silabo->tiene_silabo = !!$silabo->silabo;
        });
        return view('app.trabajador.carpeta', compact('trabajador', 'semestre', 'silabos'));
    }

    public function passwordInseguro(Trabajador $trabajador)
    {


        return view('pages.trabajador.password_inseguro', compact('trabajador'));
    }


    public function confirmarCorreo(Trabajador $trabajador)
    {

        if ($trabajador->email_verificado) {
            return redirect()->route('trabajador.show', $trabajador)->withSuccess('Correo confirmado correctamente');
        }

        return view('pages.trabajador.confirmar_correo', compact('trabajador'));
    }

    public function confirmarCorreoPost(Request $request, Trabajador $trabajador)
    {
        $this->validate($request, [
            'email' => 'required|email|confirmed',
        ]);
        $trabajador->update([
            'email' => $request->get('email')
        ]);

        $codigo = Str::random(6);

        $docenteConfirmacionCorreo = DocenteConfirmacionCorreo::create([
            'docente_id' => $trabajador->Trabajador,
            'email' => $request->get('email'),
            'codigo' => Hash::make($codigo),
            'valido_hasta' => Carbon::now()->addMinutes(20)
        ]);

        $docente = $docenteConfirmacionCorreo->docente;
        $nombre = $docente ? $docente->NombreCompleto : 'Docente';
        $minutos = $docenteConfirmacionCorreo->valido_hasta
            ? Carbon::now()->diffInMinutes($docenteConfirmacionCorreo->valido_hasta, false)
            : 20;

        Mail::send('mail.docentes.confirmar_correo', [
            'nombre' => $nombre,
            'codigo' => $codigo,
            'minutos' => max($minutos, 0),
            'logo_url' => url('/images/logo_frase.png'),
        ], function ($message) use ($request) {
            $message->from(env('MAIL_FROM_ADDRESS'), 'Oficina General de Estudios UNASAM');
            $message->to($request->get('email'))->subject('Código de confirmación');
        });

        return redirect()->route('trabajador.confirmar.correo.codigo', $trabajador)->withSuccess('Correo de confirmación enviado correctamente, verifique su correo para continuar con el ingreso al sistema');
    }

    /** Muestra la vista para ingresar el código de confirmación */
    public function confirmarCorreoCodigo(Request $request, Trabajador $trabajador)
    {
        if ($trabajador->email_verificado) {
            return redirect()->route('trabajador.show', $trabajador)->withSuccess('Correo confirmado correctamente');
        }
        return view('pages.trabajador.confirmar_correo_codigo', compact('trabajador'));
    }
    public function confirmarCorreoCodigoPost(Request $request, Trabajador $trabajador)
    {

        $this->validate($request, [
            'codigo' => 'required|string|min:6',
        ]);

        if ($trabajador->email_verificado) {
            return redirect()->route('trabajador.show', $trabajador)->withSuccess('Correo confirmado correctamente');
        }

        $codigo = $request->get('codigo');

        $docenteConfirmacionCorreo = DocenteConfirmacionCorreo::where('docente_id', $trabajador->Trabajador)
            ->where('valido_hasta', '>', Carbon::now())
            ->where('confirmado', false)
            ->orderBy('created_at', 'desc')
            ->first();
        if (!Hash::check($codigo, $docenteConfirmacionCorreo->codigo)) {
        //    return back()->withError('Código de confirmación inválido');
        }

        $trabajador->update([
            'email_verificado' => $docenteConfirmacionCorreo->email
        ]);
        $docenteConfirmacionCorreo->update([
            'confirmado' => true
        ]);

        return redirect()->route('trabajador.show', $trabajador)->withSuccess('Correo confirmado correctamente');
    }
}
