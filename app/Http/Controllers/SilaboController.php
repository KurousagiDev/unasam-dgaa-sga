<?php

namespace App\Http\Controllers;

use App\Escuela;
use App\Silabo;
use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Support\Facades\DB;

class SilaboController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:docente,admin');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return response([
                'escuela' => Escuela::find($request->get('Escuela')),
                'silabo' => Silabo::where([
                    'escuela_id' => $request->get('Escuela'),
                    'curricula' => $request->get('Curricula'),
                    'curso' => trim($request->get('Curso')),
                    'semestre' => config('settings')->semestre
                ])->first()
            ], 200);
        }
        return view('pages.silabo.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $cursos = user()->cursoprogramado(config('settings')->semestre)->get();
        return view('pages.silabo.create', compact('cursos'));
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
     * @param  Silabo $silabo
     * @return \Illuminate\Http\Response
     */
    public function show(Silabo $silabo)
    {
        dd($silabo);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Silabo $silabo
     * @return \Illuminate\Http\Response
     */
    public function edit(Silabo $silabo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Silabo $silabo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Silabo $silabo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Silabo $silabo
     * @return \Illuminate\Http\Response
     */
    public function destroy(Silabo $silabo)
    {
        //
    }
}
