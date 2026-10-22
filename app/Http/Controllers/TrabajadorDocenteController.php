<?php

namespace App\Http\Controllers;

use App\Docente;
use App\Http\Requests\StoreDocenteRequest;
use App\Titulo;
use App\Trabajador;
use PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Http\Requests;
use Illuminate\Support\Facades\Session;


class TrabajadorDocenteController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador)
    {
        if (!config('settings')->permitir_llenado_docente && !user()->administrador()){
            abort(403, 'No disponible');
        }
        $semestreActual = config('settings')->semestre;
        $fichas = Docente::where('trabajador', $trabajador->Trabajador)
            ->with('departamento')
            ->orderBy('semestre', 'DESC')
            ->get();
        $fichaActual = $fichas->first(function ($key, $ficha) use ($semestreActual) {
            return $ficha->semestre == $semestreActual;
        });
        $historial = $fichas->filter(function ($ficha) use ($semestreActual) {
            return $ficha->semestre != $semestreActual;
        })->values();

        return view('pages.trabajador.docente.index', [
            'trabajador' => $trabajador,
            'semestreActual' => $semestreActual,
            'fichaActual' => $fichaActual,
            'historial' => $historial,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Trabajador $trabajador
     * @return \Illuminate\Http\Response
     */
    public function create(Trabajador $trabajador)
    {
        if (!config('settings')->permitir_llenado_docente && !user()->administrador()){
            abort(403, 'No disponible');
        }
        if (!Docente::tieneficha($trabajador)->get()->isEmpty()) {
            Session::flash('message', 'Ya existe una ficha de datos registrada para este semestre');
            Session::flash('type', 'warning');
            return redirect(route('trabajador.docente.index', $trabajador))->with(['message', 'type']);
        }



        return view('pages.trabajador.docente.create')->withDocente($trabajador);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Trabajador $trabajador
     * @param StoreDocenteRequest|Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Trabajador $trabajador, StoreDocenteRequest $request)
    {
        $docente = $request->get('docente');
        $docente['trabajador'] = $trabajador->Trabajador;
        $docente['departamento_academico'] = $trabajador->DepartamentoAcademico;
        $docente['semestre'] = config('settings')->semestre;

        if (!Docente::where('trabajador', $docente['trabajador'])->where('semestre', config('settings')->semestre)->get()->isEmpty()) {
            return response([
                'message' => 'Ya se registró!'
            ], 403);
        }
        $docente = Docente::create($docente);
        $this->guardarGrados($docente, $request->get('grados'));
        $idiomas = $request->get('idiomas') ?: [];
        foreach ($idiomas as $idioma) {
            $docente->idiomas()->create($idioma);
        }

        // Guardar experiencias docente
        if ($request->has('experienciasDocente') && count($request->get('experienciasDocente')) > 0) {
            foreach ($request->get('experienciasDocente') as $experiencia) {
                $docente->experienciasDocente()->create($experiencia);
            }
        }

        // Guardar experiencias no docente
        if ($request->has('experienciasNoDocente') && count($request->get('experienciasNoDocente')) > 0) {
            foreach ($request->get('experienciasNoDocente') as $experiencia) {
                $docente->experienciasNoDocente()->create($experiencia);
            }
        }

        // Guardar afiliaciones
        if ($request->has('afiliaciones') && count($request->get('afiliaciones')) > 0) {
            foreach ($request->get('afiliaciones') as $afiliacion) {
                $docente->afiliaciones()->create($afiliacion);
            }
        }

        // Guardar honores
        if ($request->has('honores') && count($request->get('honores')) > 0) {
            foreach ($request->get('honores') as $honor) {
                $docente->honores()->create($honor);
            }
        }

        // Guardar responsabilidades sociales
        if ($request->has('responsabilidadesSociales') && count($request->get('responsabilidadesSociales')) > 0) {
            foreach ($request->get('responsabilidadesSociales') as $responsabilidad) {
                $docente->responsabilidadesSociales()->create($responsabilidad);
            }
        }

        // Guardar publicaciones
        if ($request->has('publicaciones') && count($request->get('publicaciones')) > 0) {
            foreach ($request->get('publicaciones') as $publicacion) {
                $docente->publicaciones()->create($publicacion);
            }
        }

        // Guardar desarrollos profesionales
        if ($request->has('desarrollosProfesionales') && count($request->get('desarrollosProfesionales')) > 0) {
            foreach ($request->get('desarrollosProfesionales') as $desarrollo) {
                $docente->desarrollosProfesionales()->create($desarrollo);
            }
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
    public function show(Trabajador $trabajador, Docente $docente, StoreDocenteRequest $request)
    {
        $docente->load([
            'grados',
            'idiomas',
            'experienciasDocente',
            'experienciasNoDocente',
            'afiliaciones',
            'honores',
            'responsabilidadesSociales',
            'publicaciones',
            'desarrollosProfesionales',
            'departamento'
        ]);

        $op = $request->get('op');
        if (in_array($op, ['pdf', 'download'], true)) {
            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->loadView('pages.trabajador.docente.show_pdf', ['docente' => $docente])->setPaper('a4');
            $filename = 'Ficha de datos - ' . $docente->nombre_completo() . ' - ' . $docente->semestre . '.pdf';
            if ($op === 'download') {
                return $pdf->download($filename);
            }
            return $pdf->inline($filename);
        }

        return view('pages.trabajador.docente.show', [
            'trabajador' => $trabajador,
            'docente' => $docente,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Docente $docente
     * @param StoreDocenteRequest $request
     * @return \Illuminate\Http\Response
     */
    public function edit(Trabajador $trabajador, Docente $docente, StoreDocenteRequest $request)
    {
        if (!config('settings')->permitir_llenado_docente && !user()->administrador()) {
            abort(403, 'No disponible');
        }
        if ($docente->semestre != config('settings')->semestre) {
            Session::flash('message', 'Solo se puede editar la ficha del semestre actual');
            Session::flash('type', 'warning');
            return redirect(route('trabajador.docente.index', $trabajador));
        }

        return view('pages.trabajador.docente.edit')->withDocente($docente->load([
            'grados',
            'idiomas',
            'experienciasDocente',
            'experienciasNoDocente',
            'afiliaciones',
            'honores',
            'responsabilidadesSociales',
            'publicaciones',
            'desarrollosProfesionales'
        ]))->withTrabajador($trabajador);
    }
    public function copy(Trabajador $trabajador, Docente $docente, StoreDocenteRequest $request)
    {
      //  abort(403, 'No disponible');
        if (!Docente::tieneficha($trabajador)->get()->isEmpty()) {
            Session::flash('message', 'Ya existe una ficha de datos registrada para este semestre');
            Session::flash('type', 'warning');
            return redirect(route('trabajador.docente.index', $trabajador))->with(['message', 'type']);
        }

       // $trabajador->FechaNacimiento = Carbon::parse($trabajador->FechaNacimiento);
        return view('pages.trabajador.docente.copy')->withDocente($docente->load([
            'grados', 
            'idiomas', 
            'experienciasDocente', 
            'experienciasNoDocente', 
            'afiliaciones', 
            'honores', 
            'responsabilidadesSociales', 
            'publicaciones', 
            'desarrollosProfesionales'
        ]))->withTrabajador($trabajador);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param StoreDocenteRequest|Request $request
     * @param  Docente $docente
     * @return \Illuminate\Http\Response
     */
    public function update(Trabajador $trabajador, Docente $docente, StoreDocenteRequest $request)
    {
        if (!config('settings')->permitir_llenado_docente && !user()->administrador()) {
            return response(['message' => 'No disponible'], 403);
        }
        if ($docente->semestre != config('settings')->semestre) {
            return response(['message' => 'Solo se puede editar la ficha del semestre actual'], 403);
        }

        $datos = $request->get('docente', []);
        unset($datos['semestre'], $datos['trabajador']);
        $docente->update($datos);

        $docente->titulos()->delete();
        $docente->idiomas()->delete();
        $docente->experienciasDocente()->delete();
        $docente->experienciasNoDocente()->delete();
        $docente->afiliaciones()->delete();
        $docente->honores()->delete();
        $docente->responsabilidadesSociales()->delete();
        $docente->publicaciones()->delete();
        $docente->desarrollosProfesionales()->delete();

        $this->guardarGrados($docente, $request->get('grados'));

        $idiomas = $request->get('idiomas') ?: [];
        foreach ($idiomas as $idioma) {
            $docente->idiomas()->create($idioma);
        }

        if ($request->has('experienciasDocente') && count($request->get('experienciasDocente')) > 0) {
            foreach ($request->get('experienciasDocente') as $experiencia) {
                $docente->experienciasDocente()->create($experiencia);
            }
        }

        if ($request->has('experienciasNoDocente') && count($request->get('experienciasNoDocente')) > 0) {
            foreach ($request->get('experienciasNoDocente') as $experiencia) {
                $docente->experienciasNoDocente()->create($experiencia);
            }
        }

        if ($request->has('afiliaciones') && count($request->get('afiliaciones')) > 0) {
            foreach ($request->get('afiliaciones') as $afiliacion) {
                $docente->afiliaciones()->create($afiliacion);
            }
        }

        if ($request->has('honores') && count($request->get('honores')) > 0) {
            foreach ($request->get('honores') as $honor) {
                $docente->honores()->create($honor);
            }
        }

        if ($request->has('responsabilidadesSociales') && count($request->get('responsabilidadesSociales')) > 0) {
            foreach ($request->get('responsabilidadesSociales') as $responsabilidad) {
                $docente->responsabilidadesSociales()->create($responsabilidad);
            }
        }

        if ($request->has('publicaciones') && count($request->get('publicaciones')) > 0) {
            foreach ($request->get('publicaciones') as $publicacion) {
                $docente->publicaciones()->create($publicacion);
            }
        }

        if ($request->has('desarrollosProfesionales') && count($request->get('desarrollosProfesionales')) > 0) {
            foreach ($request->get('desarrollosProfesionales') as $desarrollo) {
                $docente->desarrollosProfesionales()->create($desarrollo);
            }
        }

        return response(['message' => 'Actualizado correctamente'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Docente $docente
     * @return \Illuminate\Http\Response
     * @throws \Exception
     * @internal param int $id
     */
    public function destroy(Trabajador $trabajador, Docente $docente)
    {
        if ($docente->semestre != config('settings')->semestre) {
            Session::flash('message', 'No se puede eliminar una ficha de otro semestre');
            Session::flash('type', 'danger');
            return redirect(route('docente.index'))->with(['message', 'type']);
        }
        $docente->titulos()->delete();
        $docente->idiomas()->delete();
        $docente->experienciasDocente()->delete();
        $docente->experienciasNoDocente()->delete();
        $docente->afiliaciones()->delete();
        $docente->honores()->delete();
        $docente->responsabilidadesSociales()->delete();
        $docente->publicaciones()->delete();
        $docente->desarrollosProfesionales()->delete();
        $docente->delete();
        Session::flash('message', 'Eliminado. Ya puede registrar una nueva ficha de datos');
        Session::flash('type', 'success');
        return redirect(route('trabajador.docente.index', $trabajador))->with(['message', 'type']);
    }

    /**
     * Persiste estudios adicionales (docente_titulos) desde el payload nifty3.
     */
    protected function guardarGrados(Docente $docente, $grados)
    {
        $grados = is_array($grados) ? $grados : [];
        foreach ($grados as $grado) {
            if (!is_array($grado) || Titulo::esFilaVacia($grado)) {
                continue;
            }
            $docente->titulos()->create(Titulo::atributosDesdeFormulario($grado));
        }
    }
}
