<?php

namespace App\Http\Controllers\Web\Medicina;

use App\Curso;
use App\Curricula;
use App\Http\Controllers\Controller;
use App\Trabajador;
use App\Models\Sga\CursoMultipleSemestre;
use App\Models\Sga\CursoMultipleSemestreGrupo;
use App\Models\Sga\CursoMultipleSemestreGrupoDocente;
use App\Models\Sga\CursoMultipleSemestreSeccion;
use App\Models\Sga\CursoMultipleSemestreSeccionDocente;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use PDF;

class CargaController extends Controller
{
   use AsignaVariables;

   public function index(Request $request)
   {
      $departamentos = user()->departamentos()->orderBy('nombre')->get();
      $departamento = $request->get('departamento') ?? (!$departamentos->isEmpty() ? $departamentos->first()->id : 0);
      $semestres = $this->listarSemestres();
      $semestre = $this->inicializarSemestre($request);

      $cmsPorCurso = CursoMultipleSemestre::where('semestre_id', $semestre)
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
         ->get()
         ->keyBy('curso_id');

      $curso_ids_multiples = $cmsPorCurso->keys()->map(function ($id) {
         return (int) $id;
      })->values()->toArray();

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

         $cursos = $cursos->map(function ($c) use ($cmsPorCurso) {
            $cms = $cmsPorCurso->get($c->id);
            $secciones = $cms ? $cms->secciones->map(function ($s) {
               $seccionDocentes = $s->seccionDocentes;
               if (!$seccionDocentes->isEmpty()) {
                  $tienePrincipal = $seccionDocentes->contains(function ($sd) {
                     return is_object($sd) && (bool) $sd->es_principal;
                  });
                  // TODO: Si no tiene principal, asignar el primero como principal.
               }
               $docentesList = $seccionDocentes->map(function ($sd) {
                  $d = $sd->docente;
                  return [
                     'id' => $sd->id,
                     'docente_id' => $d ? $d->id : null,
                     'docente_nombre' => $d ? ($d->NombreCompleto ?? $d->Nombre ?? '') : null,
                     'es_principal' => (bool) $sd->es_principal,
                  ];
               })->values()->toArray();
               $gruposList = $s->grupos->map(function ($grupo) {
                  $docentesGrupo = $grupo->grupoDocentes->map(function ($gd) {
                     $d = $gd->docente;
                     return [
                        'id' => $gd->id,
                        'docente_id' => $d ? $d->id : null,
                        'docente_nombre' => $d ? ($d->NombreCompleto ?? $d->Nombre ?? '') : null,
                     ];
                  })->values()->toArray();
                  return [
                     'id' => $grupo->id,
                     'codigo' => (int) $grupo->codigo,
                     'docentes' => $docentesGrupo,
                  ];
               })->values()->toArray();
               return [
                  'id' => $s->id,
                  'codigo' => $s->codigo,
                  'docentes' => $docentesList,
                  'grupos' => $gruposList,
               ];
            })->values()->toArray() : [];
            return array_merge($c->toArray(), [
               'cursos_multiples_semestre_id' => $cms ? $cms->id : null,
               'secciones' => $secciones,
               'seccion_activa' => 0,
            ]);
         });
      }

      $docentes = Trabajador::where('DepartamentoAcademico', $departamento)->get();

      return view('medicina.carga.index', compact('departamentos', 'departamento', 'semestres', 'semestre', 'cursos', 'docentes'));
   }

   /**
    * Resumen en PDF de todos los cursos con múltiples docentes (por departamento y semestre).
    */
   public function resumenPdf(Request $request)
   {
      $departamentos = user()->departamentos()->orderBy('nombre')->get();
      $departamento = (int) ($request->get('departamento') ?? (!$departamentos->isEmpty() ? $departamentos->first()->id : 0));
      $semestre = $request->get('semestre') ?: $this->inicializarSemestre($request);
      $semestres = $this->listarSemestres();

      $cmsPorCurso = CursoMultipleSemestre::where('semestre_id', $semestre)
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
         ->get()
         ->keyBy('curso_id');

      $curso_ids_multiples = $cmsPorCurso->keys()->map(function ($id) {
         return (int) $id;
      })->values()->toArray();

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

         $cursos = $cursos->map(function ($c) use ($cmsPorCurso) {
            $cms = $cmsPorCurso->get($c->id);
            $secciones = $cms ? $cms->secciones->map(function ($s) {
               $docentesList = $s->seccionDocentes->map(function ($sd) {
                  $d = $sd->docente;
                  return [
                     'docente_nombre' => $d ? ($d->NombreCompleto ?? $d->Nombre ?? '') : null,
                     'es_principal' => (bool) $sd->es_principal,
                  ];
               })->values()->toArray();
               $gruposList = $s->grupos->map(function ($grupo) {
                  $docentesGrupo = $grupo->grupoDocentes->map(function ($gd) {
                     $d = $gd->docente;
                     return [
                        'docente_nombre' => $d ? ($d->NombreCompleto ?? $d->Nombre ?? '') : null,
                     ];
                  })->values()->toArray();
                  return [
                     'codigo' => (int) $grupo->codigo,
                     'docentes' => $docentesGrupo,
                  ];
               })->values()->toArray();
               return [
                  'codigo' => $s->codigo,
                  'docentes' => $docentesList,
                  'grupos' => $gruposList,
               ];
            })->values()->toArray() : [];
            return array_merge($c->toArray(), ['secciones' => $secciones]);
         });
      }

      $semestreObj = $semestres->where('Semestre', $semestre)->first();
      $semestre_nombre = $semestreObj ? (isset($semestreObj->nombre) ? $semestreObj->nombre : $semestreObj->Semestre) : $semestre;
      $departamentoObj = $departamentos->where('id', $departamento)->first();
      $departamento_nombre = $departamentoObj ? $departamentoObj->nombre : '';

      $nombre_archivo = 'Resumen carga - ' . $departamento_nombre . ' - ' . $semestre . '.pdf';
      return PDF::loadView('medicina.carga.resumen', compact('cursos', 'semestre', 'semestre_nombre', 'departamento_nombre'))
         ->stream($nombre_archivo);
   }

   /**
    * Crear una nueva sección para un curso múltiple en el semestre.
    */
   public function storeSeccion(Request $request)
   {
      $this->validate($request, [
         'cursos_multiples_semestre_id' => 'required|integer',
         'codigo' => 'required|integer',
         'docente_id' => 'required|integer|min:1',
      ]);

      $cmsId = (int) $request->cursos_multiples_semestre_id;
      $codigo = (int) $request->codigo;
      $docente_id = (int) $request->docente_id;

      $cms = CursoMultipleSemestre::find($cmsId);
      if (!$cms) {
         return response()->json(['message' => 'Curso múltiple no encontrado.'], 404);
      }

      $exists = CursoMultipleSemestreSeccion::where('cursos_multiples_semestre_id', $cmsId)
         ->where('codigo', $codigo)
         ->exists();

      if ($exists) {
         return response()->json(['message' => 'Ya existe una sección con ese código.'], 422);
      }

      $seccion = CursoMultipleSemestreSeccion::create([
         'cursos_multiples_semestre_id' => $cmsId,
         'codigo' => $codigo,
      ]);

      $docente = Trabajador::where('id', $docente_id)->first();
      $docenteNombre = $docente ? ($docente->NombreCompleto ?? $docente->Nombre ?? '') : null;

      $sd = CursoMultipleSemestreSeccionDocente::create([
         'cursos_multiples_semestre_seccion_id' => $seccion->id,
         'docente_id' => $docente_id,
         'es_principal' => true,
      ]);

      return response()->json([
         'id' => $seccion->id,
         'codigo' => $seccion->codigo,
         'docentes' => [
            ['id' => $sd->id, 'docente_id' => $docente_id, 'docente_nombre' => $docenteNombre, 'es_principal' => true],
         ],
      ]);
   }

   /**
    * Agregar un docente de teoría a una sección existente (máx 4, sin repetir).
    */
   public function storeSeccionDocente(Request $request)
   {
      $this->validate($request, [
         'cursos_multiples_semestre_seccion_id' => 'required|integer',
         'docente_id' => 'required|integer|min:1',
      ]);

      $seccionId = (int) $request->cursos_multiples_semestre_seccion_id;
      $docente_id = (int) $request->docente_id;

      $seccion = CursoMultipleSemestreSeccion::find($seccionId);
      if (!$seccion) {
         return response()->json(['message' => 'Sección no encontrada.'], 404);
      }

      $count = CursoMultipleSemestreSeccionDocente::where('cursos_multiples_semestre_seccion_id', $seccionId)->count();
      if ($count >= 4) {
         return response()->json(['message' => 'La sección ya tiene el máximo de 4 docentes.'], 422);
      }

      $existe = CursoMultipleSemestreSeccionDocente::where('cursos_multiples_semestre_seccion_id', $seccionId)
         ->where('docente_id', $docente_id)
         ->exists();
      if ($existe) {
         return response()->json(['message' => 'Ese docente ya está asignado a esta sección.'], 422);
      }

      $docente = Trabajador::where('id', $docente_id)->first();
      $docenteNombre = $docente ? ($docente->NombreCompleto ?? $docente->Nombre ?? '') : null;

      $sd = CursoMultipleSemestreSeccionDocente::create([
         'cursos_multiples_semestre_seccion_id' => $seccionId,
         'docente_id' => $docente_id,
         'es_principal' => false,
      ]);

      return response()->json([
         'id' => $sd->id,
         'docente_id' => $docente_id,
         'docente_nombre' => $docenteNombre,
         'es_principal' => false,
      ]);
   }

   /**
    * Marcar un docente como principal en la sección (quita principal de los demás).
    */
   public function updateSeccionDocentePrincipal($id)
   {
      $asignacion = CursoMultipleSemestreSeccionDocente::find($id);
      if (!$asignacion) {
         return response()->json(['message' => 'Asignación no encontrada.'], 404);
      }
      $seccionId = $asignacion->cursos_multiples_semestre_seccion_id;
      CursoMultipleSemestreSeccionDocente::where('cursos_multiples_semestre_seccion_id', $seccionId)->update(['es_principal' => false]);
      $asignacion->update(['es_principal' => true]);
      return response()->json(['ok' => true]);
   }

   /**
    * Actualizar el docente de una asignación (cambiar por otro docente).
    */
   public function updateSeccionDocente(Request $request, $id)
   {
      $this->validate($request, [
         'docente_id' => 'required|integer|min:1',
      ]);
      $asignacion = CursoMultipleSemestreSeccionDocente::find($id);
      if (!$asignacion) {
         return response()->json(['message' => 'Asignación no encontrada.'], 404);
      }
      $docente_id = (int) $request->docente_id;
      $seccionId = $asignacion->cursos_multiples_semestre_seccion_id;
      $existe = CursoMultipleSemestreSeccionDocente::where('cursos_multiples_semestre_seccion_id', $seccionId)
         ->where('docente_id', $docente_id)
         ->where('id', '!=', $id)
         ->exists();
      if ($existe) {
         return response()->json(['message' => 'Ese docente ya está asignado a esta sección.'], 422);
      }
      $docente = Trabajador::where('id', $docente_id)->first();
      $docenteNombre = $docente ? ($docente->NombreCompleto ?? $docente->Nombre ?? '') : null;
      $asignacion->update(['docente_id' => $docente_id]);
      return response()->json([
         'docente_id' => $docente_id,
         'docente_nombre' => $docenteNombre,
      ]);
   }

   /**
    * Eliminar un docente de la sección. No se puede eliminar al docente principal.
    */
   public function destroySeccionDocente($id)
   {
      $asignacion = CursoMultipleSemestreSeccionDocente::find($id);
      if (!$asignacion) {
         return response()->json(['message' => 'Asignación no encontrada.'], 404);
      }
      if ($asignacion->es_principal) {
         return response()->json(['message' => 'No se puede eliminar al docente principal. Asigne otro docente como principal antes de quitarlo.'], 422);
      }
      $asignacion->delete();
      return response()->json(['ok' => true]);
   }

   /**
    * Crear un nuevo grupo en una sección (código + al menos un docente).
    */
   public function storeGrupo(Request $request)
   {
      $this->validate($request, [
         'cursos_multiples_semestre_seccion_id' => 'required|integer',
         'codigo' => 'required|integer',
         'docente_id' => 'required|integer|min:1',
      ]);

      $seccionId = (int) $request->cursos_multiples_semestre_seccion_id;
      $codigo = (int) $request->codigo;
      $docente_id = (int) $request->docente_id;

      $seccion = CursoMultipleSemestreSeccion::find($seccionId);
      if (!$seccion) {
         return response()->json(['message' => 'Sección no encontrada.'], 404);
      }

      $exists = CursoMultipleSemestreGrupo::where('cursos_multiples_semestre_seccion_id', $seccionId)
         ->where('codigo', $codigo)
         ->exists();
      if ($exists) {
         return response()->json(['message' => 'Ya existe un grupo con ese código en la sección.'], 422);
      }

      $grupo = CursoMultipleSemestreGrupo::create([
         'cursos_multiples_semestre_seccion_id' => $seccionId,
         'codigo' => $codigo,
      ]);

      $docente = Trabajador::where('id', $docente_id)->first();
      $docenteNombre = $docente ? ($docente->NombreCompleto ?? $docente->Nombre ?? '') : null;

      $gd = CursoMultipleSemestreGrupoDocente::create([
         'cursos_multiples_semestre_grupo_id' => $grupo->id,
         'docente_id' => $docente_id,
      ]);

      return response()->json([
         'id' => $grupo->id,
         'codigo' => $grupo->codigo,
         'docentes' => [
            ['id' => $gd->id, 'docente_id' => $docente_id, 'docente_nombre' => $docenteNombre],
         ],
      ]);
   }

   /**
    * Agregar un docente a un grupo (máx 4, sin repetir).
    */
   public function storeGrupoDocente(Request $request)
   {
      $this->validate($request, [
         'cursos_multiples_semestre_grupo_id' => 'required|integer',
         'docente_id' => 'required|integer|min:1',
      ]);

      $grupoId = (int) $request->cursos_multiples_semestre_grupo_id;
      $docente_id = (int) $request->docente_id;

      $grupo = CursoMultipleSemestreGrupo::find($grupoId);
      if (!$grupo) {
         return response()->json(['message' => 'Grupo no encontrado.'], 404);
      }

      $count = CursoMultipleSemestreGrupoDocente::where('cursos_multiples_semestre_grupo_id', $grupoId)->count();
      if ($count >= 4) {
         return response()->json(['message' => 'El grupo ya tiene el máximo de 4 docentes.'], 422);
      }

      $existe = CursoMultipleSemestreGrupoDocente::where('cursos_multiples_semestre_grupo_id', $grupoId)
         ->where('docente_id', $docente_id)
         ->exists();
      if ($existe) {
         return response()->json(['message' => 'Ese docente ya está asignado a este grupo.'], 422);
      }

      $docente = Trabajador::where('id', $docente_id)->first();
      $docenteNombre = $docente ? ($docente->NombreCompleto ?? $docente->Nombre ?? '') : null;

      $gd = CursoMultipleSemestreGrupoDocente::create([
         'cursos_multiples_semestre_grupo_id' => $grupoId,
         'docente_id' => $docente_id,
      ]);

      return response()->json([
         'id' => $gd->id,
         'docente_id' => $docente_id,
         'docente_nombre' => $docenteNombre,
      ]);
   }

   /**
    * Actualizar el docente de una asignación en un grupo.
    */
   public function updateGrupoDocente(Request $request, $id)
   {
      $this->validate($request, [
         'docente_id' => 'required|integer|min:1',
      ]);
      $asignacion = CursoMultipleSemestreGrupoDocente::find($id);
      if (!$asignacion) {
         return response()->json(['message' => 'Asignación no encontrada.'], 404);
      }
      $docente_id = (int) $request->docente_id;
      $grupoId = $asignacion->cursos_multiples_semestre_grupo_id;
      $existe = CursoMultipleSemestreGrupoDocente::where('cursos_multiples_semestre_grupo_id', $grupoId)
         ->where('docente_id', $docente_id)
         ->where('id', '!=', $id)
         ->exists();
      if ($existe) {
         return response()->json(['message' => 'Ese docente ya está asignado a este grupo.'], 422);
      }
      $docente = Trabajador::where('id', $docente_id)->first();
      $docenteNombre = $docente ? ($docente->NombreCompleto ?? $docente->Nombre ?? '') : null;
      $asignacion->update(['docente_id' => $docente_id]);
      return response()->json([
         'docente_id' => $docente_id,
         'docente_nombre' => $docenteNombre,
      ]);
   }

   /**
    * Eliminar un docente de un grupo.
    */
   public function destroyGrupoDocente($id)
   {
      $asignacion = CursoMultipleSemestreGrupoDocente::find($id);
      if (!$asignacion) {
         return response()->json(['message' => 'Asignación no encontrada.'], 404);
      }
      $asignacion->delete();
      return response()->json(['ok' => true]);
   }

   /**
    * Eliminar un grupo (y todas sus asignaciones de docentes).
    */
   public function destroyGrupo($id)
   {
      $grupo = CursoMultipleSemestreGrupo::find($id);
      if (!$grupo) {
         return response()->json(['message' => 'Grupo no encontrado.'], 404);
      }
      CursoMultipleSemestreGrupoDocente::where('cursos_multiples_semestre_grupo_id', $id)->delete();
      $grupo->delete();
      return response()->json(['ok' => true]);
   }
}
