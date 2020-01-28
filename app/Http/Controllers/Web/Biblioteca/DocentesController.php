<?php

namespace App\Http\Controllers\Web\Biblioteca;

use App\Escuela;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use DB;

class DocentesController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function escuela(Request $request)
    {
        $this->authorizeForUser(user(), 'viewAll', Escuela::class);

        $escuelas = user()->departamentos()->orderBy('nombre', 'Asc')->get();
        $escuela = false;
        $alumnos = collect([]);
        $total = 1;
        if ($request->has('escuela_id')) {
     //       $escuela = user()->escuelas()->findOrFail($request->get('escuela_id'));
            $alumnos = collect(DB::connection('biblioteca')->select('CALL kw_alumnos (?)', [$request->get('escuela_id')]));
            $total = $escuela->alumnos()->count();
            $total = $total == 0 ? 1 : $total;
        }

        return view('biblioteca.escuelas.index', compact('escuelas', 'escuela', 'alumnos', 'total'));
    }

    public function escuelaAll(Request $request)
    {
        $this->authorizeForUser(user(), 'viewAll', Escuela::class);

        $alumnos = collect(DB::connection('biblioteca')->select('CALL kw_alumnos_todos'));
        $alumnos = collect();
        return view('biblioteca.escuelas.todos', compact('alumnos'));
    }
    public function libros(Request $request)
    {
        $this->authorizeForUser(user(), 'viewAll', Escuela::class);

        $escuelas = user()->escuelas()->orderBy('nombre', 'Asc')->get();
        $escuela = false;
        $libros = collect([]);
        $total = 1;
        if ($request->has('escuela_id')) {
            $escuela = user()->escuelas()->findOrFail($request->get('escuela_id'));
            $libros = collect(DB::connection('biblioteca')->select('CALL kw_libros (?)', [$escuela->id]));
            $total = $escuela->alumnos()->count();
            $total = $total == 0 ? 1 : $total;
        }

        return view('biblioteca.libros.index', compact('escuelas', 'escuela', 'libros', 'total'));
    }

    public function librosAll(Request $request)
    {
        $this->authorizeForUser(user(), 'viewAll', Escuela::class);

        $libros = collect(DB::connection('biblioteca')->select('CALL kw_libros_todos'));
        return view('biblioteca.libros.todos', compact('libros'));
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
