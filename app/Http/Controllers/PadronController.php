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
        list($nombre, $facultades) = $this->prepareFacultades($request);

        return PDF::loadView('report.padron.general', compact('nombre', 'facultades'))->stream('Padrón general - ' . $nombre);
    }

    public function especifico(Request $request)
    {
        list($nombre, $facultades) = $this->prepareFacultades($request);
        return PDF::loadView('report.padron.especifico', compact('nombre', 'facultades'))
            ->stream('Padrón electoral - ' . $nombre);
    }

    /**
     * @param Request $request
     * @return array
     */
    private function prepareFacultades(Request $request)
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
            return array($nombre, $facultades);
        }
        return array($nombre, $facultades);
    }
}
