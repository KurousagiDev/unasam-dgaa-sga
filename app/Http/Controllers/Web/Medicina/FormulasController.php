<?php

namespace App\Http\Controllers\Web\Medicina;

use App\Curso;
use App\Http\Controllers\Controller;
use App\Models\Sga\CursoMultipleSemestre;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

class FormulasController extends Controller
{
    use AsignaVariables;

    /**
     * Módulo de fórmulas. Selectores: departamento académico, semestre y curso.
     */
    public function index(Request $request)
    {
        $departamentos = user()->departamentos()->orderBy('nombre')->get();
        $departamento = $request->get('departamento') ?? (!$departamentos->isEmpty() ? $departamentos->first()->id : 0);
        $semestres = $this->listarSemestres();
        $semestre = $this->inicializarSemestre($request);

        $curso_ids_multiples = CursoMultipleSemestre::where('semestre_id', $semestre)
            ->pluck('curso_id')
            ->map(function ($id) {
                return (int) $id;
            })
            ->values()
            ->toArray();

        $cursos = collect();
        if (!empty($curso_ids_multiples)) {
            $cursos = Curso::select(
                'Curso.id',
                'Curso.Curso',
                'Curso.Nombre',
                'Curso.Ciclo',
                'Curso.NumeroCreditos',
                'Curso.Escuela',
                'Curso.Curricula',
                'Escuela.Descripcion AS nombre_escuela'
            )
                ->join('Escuela', 'Escuela.Escuela', '=', 'Curso.Escuela')
                ->join('Ciclo', 'Ciclo.Ciclo', '=', 'Curso.Ciclo')
                ->join('Curricula', function ($join) {
                    $join->on('Curricula.Escuela', '=', 'Curso.Escuela');
                    $join->on('Curricula.Curricula', '=', 'Curso.Curricula');
                })
                ->where('Curso.DepartamentoAcademico', $departamento)
                ->where('Curricula.Activo', 1)
                ->whereIn('Curso.id', $curso_ids_multiples)
                ->orderBy('Ciclo.id')
                ->orderBy('Curso.Nombre')
                ->get();
        }

        $curso_id = $request->get('curso_id');
        $curso = null;
        $opcionesDocente = [];
        $docente_id = $request->get('docente_id', '');

        if ($curso_id) {
            $curso = Curso::where('id', (int) $curso_id)->first();
            if ($curso) {
                $cms = CursoMultipleSemestre::where('semestre_id', $semestre)
                    ->where('curso_id', $curso->id)
                    ->with([
                        'secciones' => function ($q) {
                            $q->orderBy('codigo');
                        },
                        'secciones.seccionDocentes.docente',
                        'secciones.grupos' => function ($q) {
                            $q->orderBy('codigo');
                        },
                        'secciones.grupos.grupoDocentes.docente',
                    ])
                    ->first();
                if ($cms) {
                    foreach ($cms->secciones as $s) {
                        foreach ($s->seccionDocentes as $sd) {
                            $d = $sd->docente;
                            $nombre = $d ? ($d->NombreCompleto ?? $d->Nombre ?? '') : '';
                            $opcionesDocente[] = [
                                'tipo' => 'seccion',
                                'valor' => 'seccion-' . $s->id . '-' . $sd->id,
                                'etiqueta' => 'Sección ' . $s->codigo . ' - ' . $nombre,
                                'seccion_id' => $s->id,
                                'asignacion_id' => $sd->id,
                                'docente_id' => $d ? $d->id : null,
                                'es_principal' => (bool) $sd->es_principal,
                            ];
                        }
                        foreach ($s->grupos as $grupo) {
                            foreach ($grupo->grupoDocentes as $gd) {
                                $d = $gd->docente;
                                $nombre = $d ? ($d->NombreCompleto ?? $d->Nombre ?? '') : '';
                                $opcionesDocente[] = [
                                    'tipo' => 'grupo',
                                    'valor' => 'grupo-' . $grupo->id . '-' . $gd->id,
                                    'etiqueta' => 'Grupo G' . $grupo->codigo . ' (Sección ' . $s->codigo . ') - ' . $nombre,
                                    'grupo_id' => $grupo->id,
                                    'asignacion_id' => $gd->id,
                                    'docente_id' => $d ? $d->id : null,
                                    'es_principal' => false,
                                ];
                            }
                        }
                    }
                }
            }
        }

        return view('medicina.formulas.index', compact(
            'departamentos',
            'departamento',
            'semestres',
            'semestre',
            'cursos',
            'curso',
            'curso_id',
            'opcionesDocente',
            'docente_id'
        ));
    }
}
