<?php

namespace App\Http\Controllers;

use App\CursoProgramado;
use App\Escuela;
use App\Silabo;
use App\Trabajador;
use App\Http\Requests\TrabajadorRequest as Request;

use App\Http\Requests;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class TrabajadorSilaboController extends Controller
{

    public function __construct()
    {
        //$this->middleware('auth:alumno, docente,admin');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador, Request $request)
    {
        $alumno = user();

        if ($request->ajax()) {

            $semestre = $request->get('semestre');
            $cursos = $trabajador->cursoprogramado($request->get('semestre'))->get();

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
                    $curso->seccion = $curso->Seccion,

                    $curso->docente = $curso->Trabajador,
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
    public function create(Request $request, Trabajador $trabajador)
    {

        //return;

        $cursos = $trabajador->cursoprogramado(config('settings')->semestre)->get();
        $semestres = $trabajador->cursoprogramado()->select('Semestre')->orderBy('Semestre', 'desc')->distinct()->get()->lists('Semestre');
        $cursos->map(function ($curso, $key) {
            return [
                $curso->escuela_id = $curso->Escuela,
                $curso->nombre_docente = utf8_encode($curso->Nombredocente),
                $curso->nombre_escuela = $curso->escuela->nombre,
                $curso->nombre_curso = $curso->datoscurso->Nombre,
                $curso->curricula = $curso->Curricula,
                $curso->curso = trim($curso->Curso),
                $curso->datoscurso->Nombre =  utf8_encode($curso->datoscurso->Nombre),
                $curso->datoscurso->Mascara =  utf8_encode($curso->datoscurso->Mascara),
                $curso->datoscurso->nombre_equipo_especializado =  utf8_encode($curso->datoscurso->nombre_equipo_especializado),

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
        return view('app.trabajador.silabo.create', compact('cursos', 'semestres','trabajador'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Trabajador $trabajador, Request $request)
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
            'seccion' => $curso->seccion,
            'curricula' => $curso->curricula,
            'escuela_id' => $curso->escuela_id,
            'docente' => $curso->docente,
            'slug' => $nombre
        ];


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
    public function destroy(Request $request, Trabajador $trabajador, $silabo)
    {

        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings.semestre');
        $cursos = $trabajador->cursoprogramado($semestre)->get();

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
}
