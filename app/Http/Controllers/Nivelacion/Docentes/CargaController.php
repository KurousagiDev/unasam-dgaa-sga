<?php

namespace App\Http\Controllers\Nivelacion\Docentes;

use App\Curso;
use App\Escuela;
use App\PropuestaPreCarga;
use DB;
use App\Models\Maestros\Semestre;
use App\Trabajador;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class CargaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('app.nivelacion.docentes.carga.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Trabajador $trabajador
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function create(Trabajador $trabajador, Request $request)
    {
        if (user()->Condicion == '02') {
            if (user()->contratado_ro != 1) {
                return redirect('/');
            }
        }
        if(!user()->administrador()){
            return back();
        }
        $this->validate($request, [
            'semestre' => 'required'
        ]);
        if (!$trabajador->propuestasPrecarga()->where('semestre', '2017-1')->get()->isEmpty()) {
            return redirect(route('trabajador.precarga.show', [$trabajador, '2017-1']));
        }
        $semestre = Semestre::findOrFail($request->get('semestre'));
        $semestre_equivalente = config('settings')->semestre_equivalente ?: '2016-1';

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_cursos_precarga_docente ?,?,?', [$trabajador->Trabajador, '2013-1', '2016-1']));
        $cursos->map(function ($curso) {
            $curso->nombre_curso = utf8_encode($curso->nombre_curso);
            $curso->teoria_activo = $curso->teoria_activo == 1;
            $curso->practica_activo = $curso->practica_activo == 1;
            $curso->nombre_escuela = utf8_encode($curso->nombre_escuela);
            return $curso;
        });

        $departamentoAcademico = $trabajador->DepartamentoAcademico;
       // if ($departamentoAcademico == '57') {
            $departamentoAcademico = '38';
       // }
        $cursos_alternativos = Curso::activos()->select('Curso.DepartamentoAcademico', 'Curso.Nombre as nombre_curso', 'Curso.Curso as curso',
            'Curso.Ciclo as ciclo', 'Curso.Escuela','Curso.Curricula as curricula',
            'Curso.HorasTeoria as horas_teoria', 'Curso.HorasPractica as horas_practica', 'Curso.NumeroCreditos as numero_creditos')
            ->where('antiguo', 0)->where('Curso.Ciclo','!=','II')
            ->where('DepartamentoAcademico', $departamentoAcademico)->get();

        $cursos_alternativos->map(function ($curso) {
            $curso->nombre_escuela = utf8_encode($curso->escuela->abreviatura);
            $curso->nombre_curso = utf8_encode($curso->nombre_curso);
            $curso->teoria_activo = false;
            $curso->practica_activo = false;
            $curso->semestre = null;
            return $curso;
        });

        return view('app.nivelacion.docentes.carga.create', compact('cursos', 'semestre', 'semestre_equivalente', 'cursos_alternativos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Trabajador $trabajador
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Trabajador $trabajador, Request $request)
    {
        $this->validate($request, [
            'cursos' => 'required',
            'cursos.*.curso' => 'required',
            'cursos.*.curricula' => 'required',
            'cursos.*.escuela' => 'required',
            'cursos.*.teoria_activo' => 'required',
            'cursos.*.practica_activo' => 'required'
        ]);
        if (!$trabajador->propuestasPrecarga()->where('semestre', '2017-1')->get()->isEmpty()) {
            return redirect(route('trabajador.precarga.show', [$trabajador, '2017-1']));
        }
        $trabajador->propuestasPrecarga()->where('semestre', '2017-1')->delete();
        foreach ($request->get('cursos') as $curso) {
            if ($curso['teoria_activo'] || $curso['practica_activo']) {
                PropuestaPreCarga::create([
                    'semestre' => '2017-1',
                    'trabajador_id' => $trabajador['Trabajador'],
                    'escuela_id' => is_array($curso['escuela'])?$curso['escuela']['id']:$curso['escuela'],
                    'curso' => $curso['curso'],
                    'curricula' => $curso['curricula'],
                    'teoria' => $curso['teoria_activo'],
                    'practica' => $curso['practica_activo']
                ]);
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param Trabajador $trabajador
     * @param $semestre
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function show(Trabajador $trabajador, $semestre)
    {
        if ($trabajador->propuestasPrecarga()->where('semestre', '2017-1')->get()->isEmpty()) {
            return redirect(route('trabajador.precarga.create', [$trabajador, 'semestre' => '2017-1']));
        }

        $cursos = $trabajador->propuestasPrecarga()->where('semestre', $semestre)->get();
        $cursos->map(function ($propuesta) {
            $propuesta->curso = Curso::where('Curso', $propuesta->curso)
                ->where('Curricula', sprintf('%02d', $propuesta->curricula))
                ->where('Escuela', sprintf('%02d', $propuesta->escuela_id))->first();
            $propuesta->escuela = Escuela::where('id', $propuesta->escuela_id)->first();

            $propuesta->horas_teoria = $propuesta->teoria ? $propuesta->curso->HorasTeoria : '--';
            $propuesta->horas_practica = $propuesta->practica ? $propuesta->curso->HorasPractica : '--';
            return $propuesta;
        });
        return view('app.nivelacion.docentes.carga.show', compact('cursos', 'semestre', 'trabajador'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Trabajador $trabajador, $semestre)
    {
        $semestre = Semestre::findOrFail($semestre);
        $semestre_equivalente = config('settings')->semestre_equivalente ?: '2016-1';

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC kw_cursos_precarga_docente ?,?,?', ['AJC076', '2013-1', '2016-1']));
        $cursos->map(function ($curso) {
            $curso->nombre_curso = utf8_encode($curso->nombre_curso);
            $curso->teoria_activo = $curso->teoria_activo == 1;
            $curso->practica_activo = $curso->practica_activo == 1;
            $curso->nombre_escuela = utf8_encode($curso->nombre_escuela);
            return $curso;
        });
        return view('app.nivelacion.docentes.carga.edit', compact('cursos', 'semestre', 'semestre_equivalente'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Trabajador $trabajador
     * @param $semestre
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function destroy(Trabajador $trabajador, $semestre)
    {
        $trabajador->propuestasPrecarga()->where('semestre', $semestre)->delete();
    }
}
