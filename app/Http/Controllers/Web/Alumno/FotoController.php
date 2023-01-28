<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\Foto;
use App\Http\Requests\MatriculaRequest as Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class FotoController extends Controller
{

    public function __construct()
    {
    }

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
    public function create(Alumno $alumno, Request $request)
    {
        return view('app.alumno.foto.create')->withAlumno($alumno);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Alumno $alumno
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Alumno $alumno, Request $request)
    {
        if (guard() == 'admin') {
            if (user()->esConsultas()) {
                abort(403);
            }
        }

        Storage::disk('fotos')->put($alumno->alumno . '.jpg', File::get($request->file('file')));
        Session::put('message', 'Foto subida');
        Foto::updateOrCreate(['alumno_id' => $alumno->alumno, 'semestre' => config('settings')->semestre], [
            'alumno_id' => $alumno->alumno,
            'semestre' => config('settings')->semestre,
            'mensaje' => '',
            'foto_correcta' => false,
            'revisado' => false,
            'notificar' => true
        ]);

        return back();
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
