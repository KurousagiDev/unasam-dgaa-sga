<?php

namespace App\Http\Controllers\Web\Medicina;

use App\Curso;
use App\Curricula;
use App\Http\Controllers\Controller;
use App\Trabajador;
use App\Models\Sga\CursoMultipleSemestre;
use App\Models\Sga\CursoMultipleSemestreSeccion;
use App\Models\Sga\CursoMultipleSemestreSeccionDocente;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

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
         ->with(['secciones' => function ($q) {
            $q->orderBy('codigo');
         }, 'secciones.seccionDocentes.docente'])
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
               return [
                  'id' => $s->id,
                  'codigo' => $s->codigo,
                  'docentes' => $docentesList,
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
}
