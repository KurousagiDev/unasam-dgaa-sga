<?php

namespace App\Http\Controllers;

use App\Acta;
use App\Formula;
use App\CursoProgramado;
use App\Nota;
use App\Models\Sga\Silabo;
use App\Rendimiento;
use App\Trabajador;
use Carbon\Carbon;
use App\Http\Requests\TrabajadorRequest as Request;

use App\Http\Requests;

class TrabajadorFormulaController extends Controller
{
    const MENSAJE_SILABO_VALIDO = 'No se puede modificar la fórmula porque el curso ya tiene un sílabo validado';

    /**
     * Indica si el curso programado tiene un sílabo válido, lo que bloquea la edición de la fórmula.
     * Los administradores pueden modificar siempre.
     *
     * @param int $cursoProgramadoId
     * @return bool
     */
    protected function tieneSilaboValido($cursoProgramadoId)
    {
        if (user()->administrador()) {
            return false;
        }

        return Silabo::where('CursoProgramado', $cursoProgramadoId)->where('valido', 1)->exists();
    }

    /**
     * Display a listing of the resource.
     *
     * @param Trabajador $trabajador
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Trabajador $trabajador, Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {
            $cursos = $trabajador->cursoprogramado($request->get('semestre'))->select(
                'CursoProgramado', 'Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria',
                'Nombredocente', 'tipo', 'Capacidad', 'modificable', 'programador_id'
            )->get();
            $cursos->map(function ($curso, $key) {
                $curso->escuela_id = $curso->Escuela;
                $curso->nombre_docente = encode($curso->Nombredocente);
                $curso->datoscurso = $curso->datoscurso()->select(
                    'Nombre', 'Mascara', 'Escuela', 'Curricula', 'Curso', 'NumeroCreditos', 'HorasPractica', 'HorasTeoria', 'Tipo'
                )->first();

                $curso->nombre_escuela = $curso->escuela->nombre;
                $curso->nombre_curso = $curso->datoscurso->Nombre;
                $curso->curricula = $curso->Curricula;
                $curso->datoscurso->Nombre = encode($curso->datoscurso->Nombre);
                $curso->datoscurso->Mascara = encode($curso->datoscurso->Mascara);
                $curso->curso = trim($curso->Curso);
                $curso->docente = $curso->Trabajador;
                $curso->seccion = $curso->Seccion;
                $curso->curso_programado_id = $curso->CursoProgramado;
                $curso->variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', 0)->get();
                $curso->variables->map(function ($variable) {
                    $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get();
                    $variable->visible = 0;
                });
                $curso->nuevo = $curso->variables->isEmpty();
                return $curso;
            });
            return $cursos;
        }

        return view('pages.trabajador.formula.index', compact('trabajador'));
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
        if (user()->esConsultas()) {
            abort(403);
        }

        if ($request->ajax() || $request->wantsJson()) {
            $cursos = $trabajador->cursoprogramado($request->get('semestre'))->select(
                'CursoProgramado', 'Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria',
                'Nombredocente', 'tipo', 'Capacidad', 'modificable', 'programador_id'
            )->get();
            $cursos->map(function ($curso, $key) {
                $curso->escuela_id = $curso->Escuela;
                $curso->nombre_docente = encode($curso->Nombredocente);
                $curso->nombre_escuela = $curso->escuela->nombre;
                $curso->datoscurso = $curso->datoscurso()->select(
                    'Nombre', 'Mascara', 'Escuela', 'Curricula', 'Curso', 'NumeroCreditos', 'HorasPractica', 'HorasTeoria', 'Tipo'
                )->first();
                $curso->nombre_curso = $curso->datoscurso->Nombre;
                $curso->curricula = $curso->Curricula;
                $curso->curso = trim($curso->Curso);
                $curso->datoscurso->Nombre = encode($curso->datoscurso->Nombre);
                $curso->datoscurso->Mascara = encode($curso->datoscurso->Mascara);
                $curso->docente = $curso->Trabajador;
                $curso->seccion = $curso->Seccion;
                $curso->curso_programado_id = $curso->CursoProgramado;
                $curso->variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', 0)->get();
                $curso->variables->map(function ($variable) {
                    $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get();
                    $variable->visible = 0;
                });
                $curso->nuevo = $curso->variables->isEmpty();
                return $curso;
            });
            return $cursos;
        }

        $cursos = $trabajador->cursoprogramado(config('settings')->semestre)->select(
            'CursoProgramado', 'Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria',
            'Nombredocente', 'tipo', 'Capacidad', 'modificable', 'programador_id'
        )->get();
        $semestres = $trabajador->cursoprogramado()->select('Semestre')->orderBy('Semestre', 'desc')->distinct()->get()->lists('Semestre');
        $cursos->map(function ($curso, $key) {
            $curso->escuela_id = $curso->Escuela;
            $curso->nombre_docente = encode($curso->Nombredocente);
            $curso->datoscurso = $curso->datoscurso()->select(
                'Nombre', 'Mascara', 'Escuela', 'Curricula', 'Curso', 'NumeroCreditos', 'HorasPractica', 'HorasTeoria', 'Tipo'
            )->first();

            $curso->nombre_escuela = $curso->escuela->nombre;
            $curso->nombre_curso = $curso->datoscurso->Nombre;
            $curso->curricula = $curso->Curricula;
            $curso->curso = trim($curso->Curso);
            $curso->docente = $curso->Trabajador;
            $curso->datoscurso->Nombre = encode($curso->datoscurso->Nombre);
            $curso->datoscurso->Mascara = encode($curso->datoscurso->Mascara);
            $curso->seccion = $curso->Seccion;
            $curso->curso_programado_id = $curso->CursoProgramado;
            $curso->variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', 0)->get();
            $curso->variables->map(function ($variable) {
                $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get();
                $variable->visible = 0;
            });
            $curso->nuevo = $curso->variables->isEmpty();
            return $curso;
        });
        return view('pages.trabajador.formula.create', compact('cursos', 'semestres', 'trabajador'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Trabajador $trabajador
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Trabajador $trabajador, Request $request)
    {
        if (user()->esConsultas()) {
            abort(403);
        }

        $tiene_acta = Acta::where('curso_programado_id', $request->get('curso_programado_id'))->where('aprobado', 1)->first();
        if ($tiene_acta) {
            return response(['message' => 'No se puede modificar la fórmula porque ya tiene una acta aprobada'], 403);
        }

        if ($this->tieneSilaboValido($request->get('curso_programado_id'))) {
            return response(['message' => self::MENSAJE_SILABO_VALIDO], 403);
        }

        $curso = CursoProgramado::findOrFail($request->get('curso_programado_id'));
        if (guard() == 'docente' && $curso->TrabajadorTeoria != user()->getId()) {
            return response(['message' => 'No puede acceder'], 403);
        }

        $this->validate($request, [
            'variables.*.peso' => 'required',
            'variables.*.variable' => 'required',
            'variables.*.descripcion' => 'required'
        ]);

        Formula::where('curso_programado_id', $request->get('curso_programado_id'))->delete();

        foreach ($request->get('variables') as $variable) {
            $formula = Formula::create([
                'curso_programado_id' => $request->get('curso_programado_id'),
                'variable' => $variable['variable'],
                'peso' => $variable['peso'],
                'descripcion' => $variable['descripcion'],
                'fecha_programada' => $variable['fecha_programada'],
                'modificable_hasta' => Carbon::createFromFormat('d/m/Y', $variable['fecha_programada'])->addDays(7)->toDateString(),
                'tipo' => !$variable['detalles'] ? 1 : 0,
                'variable_id' => 0
            ]);
            $peso = 0;
            foreach ($variable['detalles'] as $detalle) {
                $peso = $peso + $detalle['peso'];
            }
            foreach ($variable['detalles'] as $detalle) {
                Formula::create([
                    'curso_programado_id' => $request->get('curso_programado_id'),
                    'variable' => $detalle['variable'],
                    'peso' => $detalle['peso'] * $formula->peso / $peso,
                    'descripcion' => $detalle['descripcion'],
                    'fecha_programada' => $detalle['fecha_programada'],
                    'modificable_hasta' => Carbon::createFromFormat('d/m/Y', $detalle['fecha_programada'])->addDays(7)->toDateString(),
                    'tipo' => 1,
                    'variable_id' => $formula->id
                ]);
            }
        }

        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $curso->Curso, 'Escuela' => $curso->Escuela, 'Curricula' => $curso->Curricula, 'Semestre' => $curso->Semestre,
            'TipoAprobado' => 'M', 'Seccion' => $curso->Seccion
        ])->lists('Alumno');

        $variables = Formula::where('curso_programado_id', $request->get('curso_programado_id'))->where('tipo', 1)->get();

        $notas = [];
        foreach ($alumnos as $alumno) {
            foreach ($variables as $variable) {
                $nota = [
                    'valor' => '21',
                    'alumno' => $alumno,
                    'created_at' => Carbon::now()->toDateString(),
                    'updated_at' => Carbon::now()->toDateString(),
                    'formula_id' => $variable->id
                ];
                array_push($notas, $nota);
            }
        }

        Nota::insert($notas);
        return response(['message' => 'Formula agregada'], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     * $formula aquí es el id de CursoProgramado (mismo criterio que FormulaController@edit).
     *
     * @param Trabajador $trabajador
     * @param int $formula
     * @return \Illuminate\Http\Response
     */
    public function edit(Trabajador $trabajador, $formula)
    {
        if (user()->esConsultas()) {
            abort(403);
        }

        $tiene_acta = Acta::where('curso_programado_id', $formula)->where('aprobado', 1)->first();
        if ($tiene_acta) {
            abort(403, 'No se puede modificar la fórmula porque ya tiene una acta aprobada');
        }

        if ($this->tieneSilaboValido($formula)) {
            abort(403, self::MENSAJE_SILABO_VALIDO);
        }

        $curso = CursoProgramado::select(
            'CursoProgramado', 'Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria',
            'Nombredocente', 'tipo', 'Capacidad', 'modificable', 'programador_id'
        )->findOrFail($formula);

        if (guard() == 'docente') {
            if ($curso->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }

        $curso->escuela_id = $curso->Escuela;
        $curso->datoscurso = $curso->datoscurso()->select(
            'Nombre', 'Mascara', 'Escuela', 'Curricula', 'Curso', 'NumeroCreditos', 'HorasPractica', 'HorasTeoria', 'Tipo'
        )->first();
        $curso->nombre_docente = encode($curso->Nombredocente);
        $curso->nombre_escuela = $curso->escuela->nombre;
        $curso->nombre_curso = $curso->datoscurso->Nombre;
        $curso->curricula = $curso->Curricula;
        $curso->curso = trim($curso->Curso);
        $curso->datoscurso->Nombre = encode($curso->datoscurso->Nombre);
        $curso->datoscurso->Mascara = encode($curso->datoscurso->Mascara);
        $curso->docente = $curso->Trabajador;
        $curso->seccion = $curso->Seccion;
        $curso->curso_programado_id = $curso->CursoProgramado;
        $curso->variables = Formula::where('curso_programado_id', $curso->CursoProgramado)->where('variable_id', 0)->get();
        $curso->variables->map(function ($variable) {
            $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get();
            $variable->visible = 0;
        });

        return view('pages.trabajador.formula.edit', compact('curso', 'trabajador'));
    }

    /**
     * Update the specified resource in storage (actualiza una variable Formula).
     *
     * @param Request $request
     * @param Trabajador $trabajador
     * @param Formula $formula
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Trabajador $trabajador, Formula $formula)
    {
        if (user()->esConsultas()) {
            abort(403);
        }

        $tiene_acta = Acta::where('curso_programado_id', $formula->curso_programado_id)->where('aprobado', 1)->first();
        if ($tiene_acta) {
            return response(['message' => 'No se puede modificar la fórmula porque ya tiene una acta aprobada'], 403);
        }

        if ($this->tieneSilaboValido($formula->curso_programado_id)) {
            return response(['message' => self::MENSAJE_SILABO_VALIDO], 403);
        }

        $curso = CursoProgramado::findOrFail($formula->curso_programado_id);
        if (guard() == 'docente' && $curso->TrabajadorTeoria != user()->getId()) {
            return response(['message' => 'No puede acceder'], 403);
        }

        $datos = $request->get('variable', []);
        // tipo / variable_id se mantienen por reglas de negocio, no por el payload del cliente
        // fecha_programada dispara mutator que también fija modificable_hasta (+7 días)
        $formula->update([
            'variable' => isset($datos['variable']) ? $datos['variable'] : $formula->variable,
            'descripcion' => isset($datos['descripcion']) ? $datos['descripcion'] : $formula->descripcion,
            'peso' => isset($datos['peso']) ? $datos['peso'] : $formula->peso,
            'fecha_programada' => isset($datos['fecha_programada']) ? $datos['fecha_programada'] : $formula->fecha_programada,
        ]);

        return response([
            'message' => 'Completado',
            'variable' => $formula->fresh()
        ], 200);
    }

    /**
     * Guarda un criterio/detalle de fórmula para un curso programado.
     *
     * @param Request $request
     * @param Trabajador $trabajador
     * @param int $curso
     * @return \Illuminate\Http\Response
     */
    public function guardarCriterio(Request $request, Trabajador $trabajador, $curso)
    {
        if (user()->esConsultas()) {
            abort(403);
        }

        $tiene_acta = Acta::where('curso_programado_id', $curso)->where('aprobado', 1)->first();
        if ($tiene_acta) {
            return response(['message' => 'No se puede modificar la fórmula porque ya tiene una acta aprobada'], 403);
        }

        if ($this->tieneSilaboValido($curso)) {
            return response(['message' => self::MENSAJE_SILABO_VALIDO], 403);
        }

        $variable = $request->get('variable');
        $cursoProgramado = CursoProgramado::findOrFail($curso);
        if (guard() == 'docente') {
            if ($cursoProgramado->TrabajadorTeoria != user()->getId()) {
                return response('No puede acceder', 403);
            }
        }

        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $cursoProgramado->Curso, 'Escuela' => $cursoProgramado->Escuela, 'Curricula' => $cursoProgramado->Curricula,
            'Semestre' => $cursoProgramado->Semestre, 'TipoAprobado' => 'M'
        ])->lists('Alumno');

        if ($request->get('tipo') == 1) {
            $padre = Formula::findOrFail($request->get('padre'));
            $var = Formula::create([
                'curso_programado_id' => $curso, 'variable' => $variable['variable'], 'descripcion' => $variable['descripcion'],
                'peso' => $variable['peso'], 'fecha_programada' => $variable['fecha_programada'], 'tipo' => 1,
                'modificable_hasta' => Carbon::createFromFormat('d/m/Y', $variable['fecha_programada'])->addDays(7)->toDateString(),
                'variable_id' => $padre->id
            ]);

            // Al ganar subvariables, el padre deja de ser hoja (tipo 0) y ya no debe tener notas propias
            $padre->tipo = 0;
            $padre->save();
            $this->eliminarNotasFormula($padre);

            $this->crearNotasPendientes($var, $alumnos);

            return response([
                'message' => 'Detalle agregado',
                'variable' => $var,
                'padre' => $padre->fresh()
            ], 200);
        }

        $var = Formula::create([
            'curso_programado_id' => $curso, 'variable' => $variable['variable'], 'descripcion' => $variable['descripcion'],
            'peso' => $variable['peso'], 'fecha_programada' => $variable['fecha_programada'],
            'tipo' => count($variable['detalles']) > 0 ? 0 : 1,
            'modificable_hasta' => Carbon::createFromFormat('d/m/Y', $variable['fecha_programada'])->addDays(7)->toDateString(),
            'modificado' => 0,
            'variable_id' => 0
        ]);

        if (count($variable['detalles']) == 0) {
            $inserts = [];
            foreach ($alumnos as $alumno) {
                array_push($inserts, [
                    'alumno' => $alumno,
                    'formula_id' => $var->id,
                    'created_at' => Carbon::now()->toDateString(),
                    'updated_at' => Carbon::now()->toDateString(),
                    'valor' => 21
                ]);
            }
            Nota::insert($inserts);
        }

        $peso = 0;
        foreach ($variable['detalles'] as $detalle) {
            $peso = $peso + $detalle['peso'];
        }
        foreach ($variable['detalles'] as $detalle) {
            $det = Formula::create([
                'curso_programado_id' => $curso,
                'variable' => $detalle['variable'],
                'peso' => $detalle['peso'] * $var->peso / $peso,
                'descripcion' => $detalle['descripcion'],
                'fecha_programada' => $detalle['fecha_programada'],
                'modificable_hasta' => Carbon::createFromFormat('d/m/Y', $detalle['fecha_programada'])->addDays(7)->toDateString(),
                'tipo' => 1,
                'variable_id' => $var->id
            ]);
            $inserts = [];
            foreach ($alumnos as $alumno) {
                array_push($inserts, [
                    'alumno' => $alumno,
                    'formula_id' => $det->id,
                    'created_at' => Carbon::now()->toDateString(),
                    'updated_at' => Carbon::now()->toDateString(),
                    'valor' => 21
                ]);
            }
            Nota::insert($inserts);
        }

        return response([
            'message' => 'Detalle agregado',
            'variable' => $var
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Trabajador $trabajador
     * @param Formula $formula
     * @return \Illuminate\Http\Response
     */
    public function destroy(Trabajador $trabajador, Formula $formula)
    {
        if (user()->esConsultas()) {
            abort(403);
        }

        if ($this->tieneSilaboValido($formula->curso_programado_id)) {
            return response(['message' => self::MENSAJE_SILABO_VALIDO], 403);
        }

        $curso = CursoProgramado::find($formula->curso_programado_id);
        if (guard() == 'docente' && $curso && $curso->TrabajadorTeoria != user()->getId()) {
            return response(['message' => 'No puede acceder'], 403);
        }

        $padreId = $formula->variable_id;

        // Si se elimina un contenedor, también sus subvariables
        if ((int) $formula->variable_id === 0) {
            foreach (Formula::where('variable_id', $formula->id)->get() as $hijo) {
                $hijo->delete();
            }
        }

        $formula->delete();

        $padre = null;
        if ($padreId) {
            $padre = Formula::find($padreId);
            if ($padre) {
                $padre = $this->sincronizarPadreTrasCambioHijos($padre, $curso);
            }
        }

        return response([
            'message' => 'Criterio eliminado',
            'padre' => $padre
        ], 200);
    }

    /**
     * Corrige inconsistencias de tipo (y notas asociadas) en las fórmulas de un curso.
     * Solo administradores.
     *
     * Regla: tipo 1 = hoja (sin hijos); tipo 0 = contenedor (con hijos).
     */
    public function corregir(Request $request, Trabajador $trabajador, $curso)
    {
        if (!user()->administrador()) {
            return response(['message' => 'Solo administradores pueden corregir fórmulas'], 403);
        }

        $cursoProgramado = CursoProgramado::findOrFail($curso);
        $alumnos = Rendimiento::select('Alumno')->where([
            'Curso' => $cursoProgramado->Curso,
            'Escuela' => $cursoProgramado->Escuela,
            'Curricula' => $cursoProgramado->Curricula,
            'Semestre' => $cursoProgramado->Semestre,
            'TipoAprobado' => 'M',
            'Seccion' => $cursoProgramado->Seccion
        ])->lists('Alumno');

        $correcciones = [];

        // Recalcular modificable_hasta (corrige default histórico 2100-01-01)
        $todas = Formula::where('curso_programado_id', $curso)->get();
        $recalcFechas = 0;
        foreach ($todas as $f) {
            $rawHasta = isset($f->getAttributes()['modificable_hasta']) ? $f->getAttributes()['modificable_hasta'] : null;
            $rawFecha = isset($f->getAttributes()['fecha_programada']) ? $f->getAttributes()['fecha_programada'] : null;
            if (!$rawFecha) {
                continue;
            }
            $esperado = \Carbon\Carbon::parse($rawFecha)->addDays(Formula::DIAS_MODIFICABLE)->format('Y-m-d');
            $actual = $rawHasta ? \Carbon\Carbon::parse($rawHasta)->format('Y-m-d') : null;
            if ($actual !== $esperado) {
                $f->recalcularModificableHasta();
                $recalcFechas++;
            }
        }
        if ($recalcFechas > 0) {
            $correcciones[] = [
                'motivo' => 'Se recalcularon ' . $recalcFechas . ' fecha(s) modificable_hasta (fecha_programada + '
                    . Formula::DIAS_MODIFICABLE . ' días)'
            ];
        }

        $raices = Formula::where('curso_programado_id', $curso)->where('variable_id', 0)->get();

        foreach ($raices as $raiz) {
            $hijos = Formula::where('variable_id', $raiz->id)->get();
            $tipoEsperado = $hijos->count() > 0 ? 0 : 1;

            if ((int) $raiz->tipo !== $tipoEsperado) {
                $correcciones[] = [
                    'id' => $raiz->id,
                    'variable' => $raiz->variable,
                    'antes' => (int) $raiz->tipo,
                    'despues' => $tipoEsperado,
                    'motivo' => $hijos->count() > 0
                        ? 'Tenía subvariables pero tipo era hoja'
                        : 'No tenía subvariables pero tipo era contenedor'
                ];
                $raiz->tipo = $tipoEsperado;
                $raiz->save();
            }

            if ($tipoEsperado === 0) {
                $eliminadas = $this->eliminarNotasFormula($raiz);
                if ($eliminadas > 0) {
                    $correcciones[] = [
                        'id' => $raiz->id,
                        'variable' => $raiz->variable,
                        'motivo' => 'Se eliminaron ' . $eliminadas . ' nota(s) de un contenedor'
                    ];
                }
            } else {
                $creadas = $this->crearNotasPendientes($raiz, $alumnos);
                if ($creadas > 0) {
                    $correcciones[] = [
                        'id' => $raiz->id,
                        'variable' => $raiz->variable,
                        'motivo' => 'Se crearon ' . $creadas . ' nota(s) faltantes en hoja'
                    ];
                }
            }

            foreach ($hijos as $hijo) {
                if ((int) $hijo->tipo !== 1) {
                    $correcciones[] = [
                        'id' => $hijo->id,
                        'variable' => $hijo->variable,
                        'antes' => (int) $hijo->tipo,
                        'despues' => 1,
                        'motivo' => 'Subvariable debía ser hoja (tipo 1)'
                    ];
                    $hijo->tipo = 1;
                    $hijo->save();
                }
                $creadas = $this->crearNotasPendientes($hijo, $alumnos);
                if ($creadas > 0) {
                    $correcciones[] = [
                        'id' => $hijo->id,
                        'variable' => $hijo->variable,
                        'motivo' => 'Se crearon ' . $creadas . ' nota(s) faltantes en subvariable'
                    ];
                }
            }
        }

        $cursoFresh = CursoProgramado::select(
            'CursoProgramado', 'Sede', 'Escuela', 'Curricula', 'Curso', 'Seccion', 'Semestre', 'Trabajador', 'TrabajadorTeoria',
            'Nombredocente', 'tipo', 'Capacidad', 'modificable', 'programador_id'
        )->findOrFail($curso);

        $cursoFresh->escuela_id = $cursoFresh->Escuela;
        $cursoFresh->datoscurso = $cursoFresh->datoscurso()->select(
            'Nombre', 'Mascara', 'Escuela', 'Curricula', 'Curso', 'NumeroCreditos', 'HorasPractica', 'HorasTeoria', 'Tipo'
        )->first();
        $cursoFresh->nombre_docente = encode($cursoFresh->Nombredocente);
        $cursoFresh->nombre_escuela = $cursoFresh->escuela->nombre;
        $cursoFresh->nombre_curso = $cursoFresh->datoscurso->Nombre;
        $cursoFresh->curricula = $cursoFresh->Curricula;
        $cursoFresh->curso = trim($cursoFresh->Curso);
        $cursoFresh->datoscurso->Nombre = encode($cursoFresh->datoscurso->Nombre);
        $cursoFresh->datoscurso->Mascara = encode($cursoFresh->datoscurso->Mascara);
        $cursoFresh->docente = $cursoFresh->Trabajador;
        $cursoFresh->seccion = $cursoFresh->Seccion;
        $cursoFresh->curso_programado_id = $cursoFresh->CursoProgramado;
        $cursoFresh->variables = Formula::where('curso_programado_id', $cursoFresh->CursoProgramado)->where('variable_id', 0)->get();
        $cursoFresh->variables->map(function ($variable) {
            $variable->detalles = Formula::where('variable_id', $variable->id)->where('tipo', 1)->get();
            $variable->visible = 0;
        });

        return response([
            'message' => count($correcciones)
                ? ('Se aplicaron ' . count($correcciones) . ' corrección(es)')
                : 'No se encontraron inconsistencias',
            'correcciones' => $correcciones,
            'curso' => $cursoFresh
        ], 200);
    }

    /**
     * Tras agregar/quitar hijos: sincroniza tipo del padre y sus notas.
     */
    protected function sincronizarPadreTrasCambioHijos(Formula $padre, $cursoProgramado = null)
    {
        $tipo = $padre->sincronizarTipoPorHijos();

        if ($tipo === 0) {
            $this->eliminarNotasFormula($padre);
            return $padre->fresh();
        }

        if (!$cursoProgramado) {
            $cursoProgramado = CursoProgramado::find($padre->curso_programado_id);
        }
        if ($cursoProgramado) {
            $alumnos = Rendimiento::select('Alumno')->where([
                'Curso' => $cursoProgramado->Curso,
                'Escuela' => $cursoProgramado->Escuela,
                'Curricula' => $cursoProgramado->Curricula,
                'Semestre' => $cursoProgramado->Semestre,
                'TipoAprobado' => 'M',
                'Seccion' => $cursoProgramado->Seccion
            ])->lists('Alumno');
            $this->crearNotasPendientes($padre, $alumnos);
        }

        return $padre->fresh();
    }

    protected function eliminarNotasFormula(Formula $formula)
    {
        $notas = $formula->notas()->get();
        $count = $notas->count();
        foreach ($notas as $nota) {
            $nota->delete();
        }
        return $count;
    }

    protected function crearNotasPendientes(Formula $formula, $alumnos)
    {
        if (!$alumnos || count($alumnos) === 0) {
            return 0;
        }

        // Si antes fue contenedor y se soft-borraron notas, restaurarlas al volver a ser hoja
        Nota::withTrashed()
            ->where('formula_id', $formula->id)
            ->whereNotNull('deleted_at')
            ->restore();

        $existentes = Nota::where('formula_id', $formula->id)->lists('alumno');
        $existentes = is_array($existentes) ? $existentes : $existentes->toArray();
        $alumnosArr = $alumnos instanceof \Illuminate\Support\Collection ? $alumnos->toArray() : (array) $alumnos;
        $faltantes = array_diff($alumnosArr, $existentes);

        if (count($faltantes) === 0) {
            return 0;
        }

        $inserts = [];
        foreach ($faltantes as $alumno) {
            $inserts[] = [
                'alumno' => $alumno,
                'formula_id' => $formula->id,
                'created_at' => Carbon::now()->toDateString(),
                'updated_at' => Carbon::now()->toDateString(),
                'valor' => 21
            ];
        }
        Nota::insert($inserts);

        return count($inserts);
    }
}
