<?php

namespace App\Http\Controllers;

use App\CursoProgramado;
use App\Trabajador;
use DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;

class TrabajadorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $this->validate($request, [
            'q' => 'min:4'
        ]);

        $criterio = $request->has('q') ? $request->get('q') : '';
        $incluir_todos = $request->has('a') ? $request->get('a') : false;


        if ($request->has('q')) {
            DB::enableQueryLog();
            $resultados = Trabajador::select('Dni', 'NombreCompleto', 'Trabajador', 'DepartamentoAcademico')
                ->where('Dni', 'LIKE', '%' . $criterio . '%')
                ->orWhere('NombreCompleto', 'LIKE', '%' . $criterio . '%')
                ->orWhere('Trabajador', 'LIKE', '%' . $criterio . '%')
                ->get()
                ->whereInLoose('DepartamentoAcademico', user()->departamentos()->pluck('id')->toArray());

            if ($incluir_todos) {
                $cursos_programados = CursoProgramado::where('Semestre', config('settings')->semestre)->pluck('TrabajadorTeoria');
                $resultados = $resultados->whereInLoose('Trabajador', $cursos_programados->toArray());
            }

            //  dd($resultados);
            $time = array_get(DB::getQueryLog(), '0.time');
            DB::disableQueryLog();
            $time = number_format(($time / 1000), 2);

            $resultados->map(function ($resultado) {
                return $resultado->nombre = $resultado->NombreCompleto;
            });
        }
        return view('pages.trabajador.index', compact('criterio', 'resultados', 'time'));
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
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Trabajador $trabajador
     * @return \Illuminate\Http\Response
     */
    public function edit(Trabajador $trabajador)
    {
        $trabajador->Direccion = utf8_encode($trabajador->Direccion);
        $trabajador->ApellidoPaterno = utf8_encode($trabajador->ApellidoPaterno);
        $trabajador->ApellidoMaterno = utf8_encode($trabajador->ApellidoMaterno);
        $trabajador->Nombre = utf8_encode($trabajador->Nombre);
        $trabajador->NombreCompleto = utf8_encode($trabajador->NombreCompleto);
        $trabajador->Observaciones = utf8_encode($trabajador->Observaciones);
        $trabajador->Profesion = utf8_encode($trabajador->Profesion);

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
        if ($request->has('password')) {

            $this->validate($request, [
                'password' => 'confirmed|required',
                'currentPassword' => 'required'
            ]);


            if (trim($trabajador->password) != $request->get('currentPassword')) {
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

//dd($request->all());
        $trabajador->update($request->all());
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
    public
    function destroy($id)
    {
        //
    }
}
