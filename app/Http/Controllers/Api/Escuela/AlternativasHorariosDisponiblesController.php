<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Curso;
use App\Escuela;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AlternativasHorariosDisponiblesController extends Controller
{
    /**
     * Lista cursos por escuela, curricula y semestre.
     *
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function show(Escuela $escuela, $curricula, Request $request)
    {
        $this->authorizeForUser(user(), 'ver_cursos_virtuales', $escuela);

        $semestre = $request->get('semestre', $this->inicializarSemestreAdelantado());

        $cursos = Curso::query()
            ->from('Curso as c')
            ->join('CursoProgramado as cp', function ($join) {
                $join->on('cp.Escuela', '=', 'c.Escuela');
                $join->on('cp.Curricula', '=', 'c.Curricula');
                $join->on('cp.Curso', '=', 'c.Curso');
            })
            ->where('c.Escuela', $escuela->id)
            ->where('c.Curricula', $curricula)
            ->where('cp.Semestre', $semestre)
            ->select(
                'c.Curso as curso',
                'c.Codigo as codigo',
                'c.Nombre as nombre',
                'c.Ciclo as ciclo',
                'c.NumeroCreditos as numero_creditos',
                'c.Tipo as tipo',
                'c.DepartamentoAcademico as departamento'
            )
            ->distinct()
            ->orderBy('c.Ciclo')
            ->orderBy('c.Curso')
            ->get()
            ->values()
            ->map(function ($curso, $index) {
                $curso->n = $index + 1;
                $curso->nombre = encode($curso->nombre);
                return $curso;
            });

        return compact('cursos', 'semestre');
    }
}
