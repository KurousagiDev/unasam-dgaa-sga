<?php

namespace App\Http\Controllers;

use App\Docente;
use App\Http\Requests\StoreDocenteRequest;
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
        $docentes = Docente::where('trabajador', $trabajador->Trabajador)->orderBy('semestre','DESC')->get();
        return view('pages.trabajador.docente.index')->withFichas($docentes)->withTrabajador($trabajador);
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
        if (count($request->get('grados')) > 0) {
            foreach ($request->get('grados') as $grado) {
                $docente->titulos()->create($grado);
            }
        }
        if (count($request->get('idiomas')) > 0) {
            foreach ($request->get('idiomas') as $idioma) {
                $docente->idiomas()->create($idioma);
            }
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
        // Load all relationships for the PDF
        $docente->load([
            'grados', 
            'idiomas', 
            'experienciasDocente', 
            'experienciasNoDocente', 
            'afiliaciones', 
            'honores', 
            'responsabilidadesSociales', 
            'publicaciones', 
            'desarrollosProfesionales'
        ]);
        
        $pdf = App::make('snappy.pdf.wrapper');
        $pdf->loadView('pages.trabajador.docente.show', ['docente' => $docente])->setPaper('a4');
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
    public function edit(Trabajador $trabajador, Docente $docente, StoreDocenteRequest $request)
    {
        abort(403, 'No disponible');
       // $trabajador->FechaNacimiento = Carbon::parse($trabajador->FechaNacimiento);
        return view('pages.trabajador.docente.edit')->withDocente($docente->load('grados'))
            ->withTrabajador($trabajador);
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
        abort(403, 'No disponible');
        //  $docente->delete();
        
        $docente->update($request->get('docente'));

        $docente->titulos()->delete();
        $docente->idiomas()->delete();
        $docente->experienciasDocente()->delete();
        $docente->experienciasNoDocente()->delete();
        $docente->afiliaciones()->delete();
        $docente->honores()->delete();
        $docente->responsabilidadesSociales()->delete();
        $docente->publicaciones()->delete();
        $docente->desarrollosProfesionales()->delete();

        foreach ($request->get('grados') as $grado) {
            $docente->titulos()->create($grado);
        }
        foreach ($request->get('idiomas') as $idioma) {
            $docente->idiomas()->create($idioma);
        }

        // Actualizar experiencias docente
        if ($request->has('experienciasDocente') && count($request->get('experienciasDocente')) > 0) {
            foreach ($request->get('experienciasDocente') as $experiencia) {
                $docente->experienciasDocente()->create($experiencia);
            }
        }

        // Actualizar experiencias no docente
        if ($request->has('experienciasNoDocente') && count($request->get('experienciasNoDocente')) > 0) {
            foreach ($request->get('experienciasNoDocente') as $experiencia) {
                $docente->experienciasNoDocente()->create($experiencia);
            }
        }

        // Actualizar afiliaciones
        if ($request->has('afiliaciones') && count($request->get('afiliaciones')) > 0) {
            foreach ($request->get('afiliaciones') as $afiliacion) {
                $docente->afiliaciones()->create($afiliacion);
            }
        }

        // Actualizar honores
        if ($request->has('honores') && count($request->get('honores')) > 0) {
            foreach ($request->get('honores') as $honor) {
                $docente->honores()->create($honor);
            }
        }

        // Actualizar responsabilidades sociales
        if ($request->has('responsabilidadesSociales') && count($request->get('responsabilidadesSociales')) > 0) {
            foreach ($request->get('responsabilidadesSociales') as $responsabilidad) {
                $docente->responsabilidadesSociales()->create($responsabilidad);
            }
        }

        // Actualizar publicaciones
        if ($request->has('publicaciones') && count($request->get('publicaciones')) > 0) {
            foreach ($request->get('publicaciones') as $publicacion) {
                $docente->publicaciones()->create($publicacion);
            }
        }

        // Actualizar desarrollos profesionales
        if ($request->has('desarrollosProfesionales') && count($request->get('desarrollosProfesionales')) > 0) {
            foreach ($request->get('desarrollosProfesionales') as $desarrollo) {
                $docente->desarrollosProfesionales()->create($desarrollo);
            }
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
    public function destroy(Trabajador $trabajador, Docente $docente)
    {
        if ($docente->semestre != config('settings')->semestre) {
            Session::flash('message', 'No se puede eliminar una ficha de otro semestre');
            Session::flash('type', 'danger');
            return redirect(route('docente.index'))->with(['message', 'type']);
        }
        $docente->grados()->delete();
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
}
