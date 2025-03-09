<?php

namespace App\Http\Controllers\Web\Trabajador;

use App\CursoProgramado;
use App\Trabajador;
use App\Traits\AsignaVariables;
use App\Http\Requests\TrabajadorRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class SilaboController extends Controller
{
    use AsignaVariables;


    public function __construct()
    {
      
     //   abort('403', 'El módulo está temporalmente fuera de servicio debido a labores de mantenimiento. Agradecemos su comprensión y ofrecemos disculpas por los inconvenientes ocasionados.');	
    }

    /**
     * Display a listing of the resource.
     *
     * @param Trabajador $trabajador
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $trabajador->NombreCompleto = encode($trabajador->NombreCompleto);
        $semestres = $trabajador->cursoprogramado()->distinct('Semestre')->select('Semestre')->orderBy('Semestre', 'Desc')->get();
        
        return view('app.trabajador.silabo.index', compact('semestre', 'trabajador', 'semestres'));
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
        $this->validate($request, [
            'file' => 'required|mimes:pdf',
            'curso_programado' => 'required'
        ]);

        $curso_programado = CursoProgramado::findOrFail($request->get('curso_programado'));

        $nombre = str_slug($curso_programado->datoscurso->NombreCompleto);
        if ($curso_programado->silabo) {
            $curso_programado->silabo()->where('seccion', $curso_programado->Seccion)->delete();
        }
        $silabo = [
            'semestre' => $curso_programado->Semestre,
            'curso' => $curso_programado->Curso,
            'seccion' => $curso_programado->Seccion,
            'curricula' => $curso_programado->Curricula,
            'escuela_id' => $curso_programado->Escuela,
            'docente' => $curso_programado->TrabajadorTeoria,
            'slug' => $nombre
        ];


        $slug = str_slug(implode('-', $silabo));

        $silabo['slug'] = $slug;
        $silabo['nombre'] = $slug;

        $curso_programado->silabo()->create($silabo);
        Storage::disk('silabos')->put($slug . '.pdf', File::get($request->file('file')));

        return response('Completado', 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
