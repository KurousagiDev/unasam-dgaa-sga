<?php

namespace App\Http\Controllers\Web\Evaluacion;

use App\Models\Evaluacion\TecnologiaDigital;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class TecnologiasDigitalesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       // abort(403);
        $tecnologia = TecnologiaDigital::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->first();
        if(!$tecnologia){
            $tecnologia = new TecnologiaDigital();
        }
        return view('evaluaciones.tecnologias_20202', compact('tecnologia'));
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
        $data = $request->all();
        $data['usuario_id'] = user()->getId();
        $data['discapacidad'] = utf8_decode($data['discapacidad']);
        $data['usuario_type'] = get_class(user());
        TecnologiaDigital::where('usuario_id', user()->getId())->where('usuario_type', get_class(user()))->delete();
        TecnologiaDigital::create($data);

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
