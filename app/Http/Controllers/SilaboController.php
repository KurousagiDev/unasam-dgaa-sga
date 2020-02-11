<?php

namespace App\Http\Controllers;

use App\Curso;
use App\Traits\AsignaVariables;
use Chumper\Zipper\Facades\Zipper;
use App\Escuela;
use App\Semestre;
use App\Silabo;
use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use League\Flysystem\Exception;

class SilaboController extends Controller
{
    use AsignaVariables;

    public function __construct()
    {
        //$this->middleware('auth:alumno, docente,admin');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $alumno = user();

        if ($request->ajax()) {

            $semestre = $request->get('semestre');
            $cursos = user()->cursoprogramado($request->get('semestre'))->get();

            $cursos->map(function ($curso) use ($semestre) {
                return [
                    $curso->escuela_id = $curso->Escuela,
                    $curso->nombre_docente = $curso->Nombredocente,
                    $curso->nombre_escuela = $curso->escuela->nombre,
                    $curso->nombre_curso = $curso->datoscurso->Nombre,
                    $curso->curricula = $curso->Curricula,
                    $curso->curso = trim($curso->Curso),
                    $curso->datoscurso->Nombre = utf8_encode($curso->datoscurso->Nombre),
                    $curso->datoscurso->nombre_equipo_especializado = utf8_encode($curso->datoscurso->nombre_equipo_especializado),
                    $curso->curso_programado_id = $curso->CursoProgramado,

                    $curso->datoscurso->Mascara = utf8_encode($curso->datoscurso->Mascara),
                    $curso->docente = $curso->Trabajador,
                    $curso->seccion = $curso->Seccion,
                    $curso->silabo = Silabo::where([
                        'escuela_id' => $curso->Escuela,
                        'curricula' => $curso->Curricula,
                        'curso' => trim($curso->Curso),
                        'seccion' => $curso->Seccion,
                        'semestre' => $semestre
                    ])->first()
                ];
            });
            return $cursos;
        }

        return view('pages.silabo.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // return;

        $cursos = user()->cursoprogramado(config('settings')->semestre)->get();
        $semestres = user()->cursoprogramado()->select('Semestre')->orderBy('Semestre', 'desc')->distinct()->get()->lists('Semestre');
        $cursos->map(function ($curso, $key) {
            return [
                $curso->escuela_id = $curso->Escuela,
                $curso->nombre_docente = utf8_encode($curso->Nombredocente),
                $curso->nombre_escuela = $curso->escuela->nombre,
                $curso->nombre_curso = $curso->datoscurso->Nombre,
                $curso->curricula = $curso->Curricula,
                $curso->curso = trim($curso->Curso),
                $curso->datoscurso->Nombre = utf8_encode($curso->datoscurso->Nombre),
                $curso->datoscurso->Mascara = utf8_encode($curso->datoscurso->Mascara),
                $curso->datoscurso->nombre_equipo_especializado = utf8_encode($curso->datoscurso->nombre_equipo_especializado),

                $curso->docente = $curso->Trabajador,
                $curso->seccion = $curso->Seccion,
                $curso->silabo = Silabo::where([
                    'escuela_id' => $curso->Escuela,
                    'curricula' => $curso->Curricula,
                    'curso' => trim($curso->Curso),
                    'seccion' => $curso->Seccion,
                    'semestre' => config('settings')->semestre
                ])->first()
            ];
        });
        return view('pages.silabo.create', compact('cursos', 'semestres'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //return;
        $this->validate($request, [
            'silabo' => 'required|mimes:pdf',
            'curso' => 'required|json',
            'semestre' => 'required|size:6'
        ]);

        $curso = json_decode($request->get('curso'));
        $semestre = $request->get('semestre');
        $nombre = str_slug($curso->nombre_curso);
        if (isset($curso->silabo->id)) {
            Silabo::find($curso->silabo->id)->delete();
        }
        $silabo = [
            'semestre' => $semestre,
            'curso' => $curso->curso,
            'seccion' => $curso->Seccion,
            'curricula' => $curso->Curricula,
            'escuela_id' => $curso->escuela_id,
            'docente' => $curso->docente,
            'slug' => $nombre
        ];


        /* if (user()->can('create', $silabo)) {
             abort(403);
         }
 */

        $slug = str_slug(implode('-', $silabo));

        $silabo['slug'] = $slug;
        $silabo['nombre'] = $slug;

        Silabo::create($silabo);
        Storage::disk('silabos')->put($slug . '.pdf', File::get($request->file('silabo')));

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  Silabo $silabo
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Silabo $silabo)
    {
        $curso = json_decode($request->get('curso'));

        if ($request->ajax()) {
            return response([
                'escuela' => Escuela::find($request->get('Escuela')),
                'silabo' => Silabo::where([
                    'escuela_id' => $curso->Escuela,
                    'curricula' => $curso->Curricula,
                    'curso' => trim($curso->Curso),
                    'seccion' => $curso->Seccion,
                    'semestre' => $request->get('semestre')
                ])->first()
            ], 200);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Silabo $silabo
     * @return \Illuminate\Http\Response
     */
    public function edit(Silabo $silabo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Silabo $silabo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Silabo $silabo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Silabo $silabo
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Silabo $silabo)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings.semestre');
        $cursos = user()->cursoprogramado($semestre)->get();

        $cursos->each(function ($curso) {
            return Silabo::where([
                'escuela_id' => $curso->Escuela,
                'curricula' => $curso->Curricula,
                'curso' => trim($curso->Curso),
                'seccion' => $curso->Seccion,
                'semestre' => config('settings')->semestre
            ])->delete();
        });
    }

    public function export(Request $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings.semestre');
        $storage = Storage::disk('silabos');

        $archivos = $storage->allFiles('new');

        $storage->delete($archivos);

        $departamentos = user()->departamentos;

        if ($request->has('escuela')) {
            $cursos = Curso::programados($semestre)->where('Curso.Escuela', $request->get('escuela'))->get();
        } else {
            $cursos = Curso::programados($semestre)->whereIn('Curso.DepartamentoAcademico', $departamentos->pluck('id')->toArray())->get();
        }
        $cursos = Curso::programados($semestre)->where('Curso.Escuela', 24)->get();
        foreach ($cursos as $curso) {
            $silabo = Silabo::where([
                'escuela_id' => $curso->escuela,
                'curricula' => $curso->curricula,
                'curso' => trim($curso->curso),
                'seccion' => $curso->seccion,
                'semestre' => $curso->semestre
            ])->first();
            if ($request->has('escuela')) {
                $departamento = $curso->departamento ? trim($curso->ciclo) : 'Sin departamento';
            } else {
                $departamento = $curso->departamento ? $curso->departamento->nombre : 'Sin departamento';
            }
            try {
                if ($silabo) {
                    $storage->copy($silabo->slug . '.pdf', 'new/' . $departamento . '/' . $silabo->slug . ' - ' . utf8_encode($curso->nombre_trabajador) . ' - ' . utf8_encode($curso->nombre) . '.pdf');
                }
            } catch (Exception $e) {

            }
        }

        $files = glob('res/silabos/new/');
        $name = 'res/silabos/new/silabos.zip';
        Zipper::make($name)->add($files)->close();
        sleep(2);
        return redirect($name);

    }

    public function export_index(Request $request)
    {
        $semestres = Semestre::where('Semestre','>=','2016-2')->orderBy('Semestre','Desc')->get();
        return view('app.departamento.silabo', compact('semestres'));
    }
}
