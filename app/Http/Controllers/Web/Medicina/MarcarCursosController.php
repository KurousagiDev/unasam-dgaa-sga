<?php

namespace App\Http\Controllers\Web\Medicina;

use App\Curso;
use App\Curricula;
use App\Http\Controllers\Controller;
use App\Models\Sga\CursoMultipleSemestre;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;

class MarcarCursosController extends Controller
{
   use AsignaVariables;

   public function index(Request $request)
   {
      $departamentos = user()->departamentos()->orderBy('nombre')->get();
      $departamento = $request->get('departamento') ?? $departamentos->first()->id ?? 0;
      $semestres = $this->listarSemestres();
      $semestre = $this->inicializarSemestre($request);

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
         ->orderBy('Ciclo.id')
         ->orderBy('Curso.Nombre')
         ->get();

      $curso_ids_seleccionados = CursoMultipleSemestre::where('semestre_id', $semestre)
         ->pluck('curso_id')
         ->map(function ($id) {
            return (int) $id;
         })
         ->values()
         ->toArray();

      $ids_seleccionados_set = array_flip($curso_ids_seleccionados);
      $seleccionados = $cursos->filter(function ($c) use ($ids_seleccionados_set) {
         return isset($ids_seleccionados_set[(int) $c->id]);
      });
      $resto = $cursos->filter(function ($c) use ($ids_seleccionados_set) {
         return !isset($ids_seleccionados_set[(int) $c->id]);
      });
      $cursos = $seleccionados->merge($resto)->values();

      return view('medicina.cursos.index', compact('cursos', 'departamentos', 'departamento', 'semestres', 'semestre', 'curso_ids_seleccionados'));
   }

   public function toggle(Request $request)
   {
      $this->validate($request, [
         'curso_id' => 'required|integer',
      ]);
      $semestre = $this->inicializarSemestre($request);
      $curso_id = (int) $request->curso_id;

      $registro = CursoMultipleSemestre::where('semestre_id', $semestre)
         ->where('curso_id', $curso_id)
         ->first();

      if ($registro) {
         $registro->delete();
         return response()->json(['selected' => false]);
      }

      CursoMultipleSemestre::create([
         'semestre_id' => $semestre,
         'curso_id'    => $curso_id,
      ]);
      return response()->json(['selected' => true]);
   }
}
