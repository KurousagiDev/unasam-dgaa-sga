<?php

namespace App\Http\Controllers;

use App\Silabo;
use Illuminate\Http\Request;

use App\Http\Requests;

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
    public function index()
    {
        return view('pages.silabo.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.silabo.create');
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
