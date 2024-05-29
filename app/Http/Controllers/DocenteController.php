<?php

namespace App\Http\Controllers;

use App\DepartamentoAcademico;
use App\Docente;
use App\Http\Requests\StoreDocenteRequest;
use App\Semestre;
use Chumper\Zipper\Facades\Zipper;
use PDF;
use Illuminate\Http\Request;
use App;

use App\Http\Requests;
use Illuminate\Support\Facades\Session;

class DocenteController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $semestre = $request->has('semestre') ? $request->get('semestre') : config('settings')->semestre;
        $semestres = Docente::select('semestre')->distinct()->orderBy('semestre', 'desc')->get();
        $fichas = Docente::where('semestre', $semestre)->whereIn('departamento_academico', user()->departamentos()->pluck('id')->toArray())->get();
        $departamentos = user()->departamentos;

        if($request->has('nifty')){
            return view('pages.docente.index-nifty', compact('semestre', 'semestres', 'fichas', 'departamentos'));
        }
        return view('pages.docente.index', compact('semestre', 'semestres', 'fichas', 'departamentos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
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
    public function show(Docente $docente, StoreDocenteRequest $request)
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
     * Downloads as Batch
     *
     * @param DepartamentoAcademico $departamentoAcademico
     * @param Semestre $semestre
     * @return mixed
     * @internal param StoreDocenteRequest $request
     * @internal param Docente $docente
     */
    public function export(DepartamentoAcademico $departamentoAcademico, Semestre $semestre)
    {
        $docentes = Docente::where('departamento_academico', $departamentoAcademico->id)->where('Semestre', $semestre->Semestre)->get();

        $filename = 'Fichas de datos - ' . $departamentoAcademico->nombre . '.pdf';

        $pdf = PDF::loadView('pages.docente.show', compact('docentes'));
        if (request()->get('op') == 'download') {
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
