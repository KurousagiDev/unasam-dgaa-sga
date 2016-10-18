<?php

namespace App\Http\Controllers;

use App\Facultad;
use Illuminate\Http\Request;
use PDF;

use App\Http\Requests;

class PadronController extends Controller
{
    public function general(Request $request)
    {
        $this->validate($request, [
            'facultad' => 'required'
        ]);

        $nombre = 'Todos las facultades';

        $facultades = Facultad::all();
        if ($request->get('facultad') != 'all') {
            $facultad = Facultad::findOrFail($request->get('facultad'));
            $nombre = $facultad->nombre;
            $facultades = collect([$facultad]);
        }

        return PDF::loadView('report.padron.general', compact('nombre', 'facultades'))->stream('Padrón electoral - ' . $nombre);
    }

    public function especifico()
    {

    }
}
