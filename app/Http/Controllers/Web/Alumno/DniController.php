<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use League\Flysystem\Exception;

class DniController extends Controller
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
     * @param Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }

        if (user()->esConsultas()) {
            abort(403);
        }
        if ($alumno->dnis()->count() >= 2) {
            return response(['Solo se puede subir un máximo de dos imágenes para el DNI'], 404);
        }
        $this->validate($request, [
            'file' => 'mimes:jpeg,bmp,png,pdf'
        ]);


        try {
            $slug = implode('-', [
                $alumno->getId(), 'dni', $alumno->dnis()->count(), Carbon::now()->timestamp
            ]);
            $slug = $slug . '.' . $request->file->getClientOriginalExtension();
            $alumno->dnis()->create([
                'semestre' => config('settings')->semestre,
                'escuela_id' => $alumno->escuela->id,
                'slug' => $slug
            ]);
            $request->file->move('res/dnis', $slug);
            return response(['Subido correctamente'], 200);

        } catch (Exception $e) {
            return response(['Error'], 404);
        }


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
    public function destroy(Alumno $alumno, $id)
    {
        $alumno->dnis()->delete();

        return back();
    }
}
