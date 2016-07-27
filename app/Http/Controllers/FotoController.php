<?php

namespace App\Http\Controllers;

use App\Foto;
use Fenos\Notifynder\Facades\Notifynder;
use Illuminate\Http\Request;

use App\Http\Requests;

class FotoController extends Controller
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
     * @param Foto $foto
     * @return \Illuminate\Http\Response
     */
    public function edit(Foto $foto)
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Foto $foto
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Foto $foto)
    {
        if ($request->get('foto')['alumno_id'] != $foto->alumno_id) {
            return;
        }

        $foto->update($request->get('foto'));
        $tipo = $foto->foto_correcta ? 'success' : 'danger';
        if ($foto->notificar) {
            Notifynder::category('carnet.update')->from('App\User', user()->id)->to('App\Alumno', $foto->alumno_id)
                ->extra([
                    'message' => $foto->mensaje, 'title' => 'Importante', 'type' => $tipo
                ])->send();
        }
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
