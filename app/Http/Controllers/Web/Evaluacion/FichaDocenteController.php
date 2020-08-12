<?php

namespace App\Http\Controllers\Web\Evaluacion;

use App\Departamento;
use App\Models\Evaluacion\FichaDocente;
use App\Models\Evaluacion\TecnologiaDigital;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class FichaDocenteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $departamentos = Departamento::with('provincias.distritos')->get();
       // abort(403);
        $ficha = FichaDocente::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->first();
        if(!$ficha){
            $ficha = new FichaDocente();
        }
        if(!!$ficha){
            $this->convierteModeloAObjeto($ficha);
        }
        return view('evaluaciones.ficha_docente', compact('ficha','departamentos'));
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
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->get('ficha');
        $data['usuario_id'] = user()->getId();
        $data['usuario_type'] = get_class(user());
        $items = [];
        foreach ($data as $key => $campo) {
            $valor = utf8_decode($campo);
            array_set($items, $key, $valor);
        }


        FichaDocente::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->delete();
        FichaDocente::create($items);

        if(guard() != 'admin'){
            $data_user = $request->get('user');
            user()->update([
                'Dni' => $data_user['Dni'],
                'sexo' => $data_user['sexo'],
                'correo_institucional' => utf8_decode($data_user['correo_institucional']),
                'Celular' => utf8_decode($data_user['Celular']),
                'Direccion' => utf8_decode($data_user['Direccion']),
                'Grado' => $data_user['Grado']
            ]);
        }

        return redirect('/');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
