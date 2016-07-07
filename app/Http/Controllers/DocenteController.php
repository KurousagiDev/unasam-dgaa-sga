<?php

namespace App\Http\Controllers;

use App\Docente;
use App\Http\Requests\StoreDocenteRequest;
use PDF;
use Illuminate\Http\Request;
use App;

use App\Http\Requests;
use Illuminate\Support\Facades\Session;

class DocenteController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:admin,docente');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $docentes = Docente::orderBy('dni', 'Desc');

        if (guard() == 'docente') {
            $docentes = $docentes->where('trabajador', user()->Trabajador);
        }
        if (guard() == 'admin') {
            $docentes = $docentes->where('semestre', config('settings')->semestre);
        }

        $docentes = $docentes->get();

        return view('pages.docente.index')->withFichas($docentes);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //dd(Docente::tieneficha()->get());
        if (!Docente::tieneficha(user())->get()->isEmpty()) {
            Session::flash('message', 'Ya existe una ficha de datos registrada para este semestre');
            Session::flash('type', 'warning');
            return redirect(route('docente.index'))->with(['message', 'type']);
        }
        return view('pages.docente.create')->withDocente(user());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreDocenteRequest|Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDocenteRequest $request)
    {
        //  dd($request->all());
        $docente = $request->get('docente');
        if (guard() == 'docente') {
            $docente['trabajador'] == user()->Trabajador;
            $docente['departamento_academico'] == user()->DepartamentoAcademico;
        }

        $docente['semestre'] = config('settings')->semestre;

        if (!Docente::where('trabajador', $docente['trabajador'])->where('semestre', config('settings')->semestre)->get()->isEmpty()) {
            return response([
                'message' => 'Ya se registró!'
            ], 403);
        }
        $docente = Docente::create($docente);

        foreach ($request->get('grados') as $grado) {
            $docente->titulos()->create($grado);
        }
        foreach ($request->get('idiomas') as $idioma) {
            $docente->idiomas()->create($idioma);
        }

        return response(['message' => 'Guardado correctamente'], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  Docente $docente
     * @param StoreDocenteRequest|Request $request
     * @return \Illuminate\Http\Response
     */
    public function show(Docente $docente,  StoreDocenteRequest $request)
    {
        $pdf = App::make('snappy.pdf.wrapper');
        $pdf->loadView('pages.docente.show', ['docente' => $docente])->setPaper('a4');
        $filename = 'Ficha de datos - ' . $docente->nombre_completo() . ' - ' . $docente->semestre . '.pdf';
        if ($request->get('op') == 'download') {
            return $pdf->download($filename);
        }
        return $pdf->inline($filename);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Docente $docente
     * @param StoreDocenteRequest $request
     * @return \Illuminate\Http\Response
     */
    public function edit(Docente $docente, StoreDocenteRequest $request)
    {
        return view('pages.docente.edit')->withDocente($docente->load('grados'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param StoreDocenteRequest|Request $request
     * @param  Docente $docente
     * @return \Illuminate\Http\Response
     */
    public function update(StoreDocenteRequest $request, Docente $docente)
    {
        //
      //  $docente->delete();

        $docente->update($request->get('docente'));

        $docente->titulos()->delete();
        $docente->idiomas()->delete();

        foreach ($request->get('grados') as $grado) {
            $docente->titulos()->create($grado);
        }
        foreach ($request->get('idiomas') as $idioma) {
            $docente->idiomas()->create($idioma);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Docente $docente
     * @return \Illuminate\Http\Response
     * @throws \Exception
     * @internal param int $id
     */
    public function destroy(Docente $docente)
    {
        if ($docente->semestre != config('settings')->semestre) {
            Session::flash('message', 'No se puede eliminar una ficha de otro semestre');
            Session::flash('type', 'danger');
            return redirect(route('docente.index'))->with(['message', 'type']);
        }
        $docente->delete();
        Session::flash('message', 'Eliminado. Ya puede registrar una nueva ficha de datos');
        Session::flash('type', 'success');
        return redirect(route('docente.index'))->with(['message', 'type']);
    }
}
