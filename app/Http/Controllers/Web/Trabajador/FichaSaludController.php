<?php

namespace App\Http\Controllers\Web\Trabajador;

use App\Models\Sga\FichaSalud;
use App\Trabajador;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class FichaSaludController extends Controller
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
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function create(Trabajador $trabajador, Request $request)
    {
        $this->authorizeForUser(user(), 'create', [FichaSalud::class, $trabajador]);
        $ficha = $trabajador->fichas_salud()->where('semestre', $this->inicializarSemestre($request))->first();
        if(!$ficha){
            $ficha = new FichaSalud();
        }
        return view('app.trabajador.ficha_salud.create', compact('trabajador','ficha'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Trabajador $trabajador
     * @param \Illuminate\Http\Request $request
     * @return void
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(Trabajador $trabajador, Request $request)
    {
        $this->authorizeForUser(user(), 'create', [FichaSalud::class, $trabajador]);
        $this->validate($request, [
            'dni' => 'required|digits:8',
            'email' => 'required|email',
            'celular' => 'required',
            'direccion' => 'required'
        ]);

        $trabajador->Dni = $request->get('dni');
        $trabajador->Email = utf8_decode($request->get('email'));
        $trabajador->Direccion = utf8_decode($request->get('direccion'));
        $trabajador->Celular = $request->get('celular');
        $trabajador->FechaNacimiento = $request->get('fecha_nacimiento');
        $trabajador->save();

        $ficha = $request->get('ficha');
        $ficha['semestre'] = $this->inicializarSemestre($request);
        $ficha['enfermedad_inmunologica'] = utf8_decode($ficha['enfermedad_inmunologica']);
        $ficha['otros'] = utf8_decode($ficha['otros']);
        $ficha['user_id'] = user()->getId();
        $ficha['user_type'] = get_class(user());
        $trabajador->fichas_salud()->delete();
        $trabajador->fichas_salud()->create($ficha);
        return back()->with('status','Cambios guardados');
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
