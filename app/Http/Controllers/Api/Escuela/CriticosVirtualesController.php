<?php

namespace App\Http\Controllers\Api\Escuela;

use DB;
use App\Escuela;
use App\Semestre;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CriticoVirtual;
use App\Models\CriticoVirtualTipo;

class CriticosVirtualesController extends Controller
{
    public function index(Escuela $escuela, Request $request)
    {
        $this->authorizeForUser(user(), 'puedeRegistrarCriticosVirtuales', $escuela);

        $semestre = $this->inicializarSemestre($request);

        $cursos = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_criticos_virtuales_index ?,?', [
            $escuela->id, $semestre
        ]));
        $cursos = $this->convierteConsultaAObjeto($cursos);

        $curso_tipo = collect(DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_criticos_virtuales_tipos_index ?,?', [
            $escuela->id, $semestre
        ]));
        $curso_tipo = $this->convierteConsultaAObjeto($curso_tipo);

        $tipos = CriticoVirtualTipo::get();
        $tipos = $this->convierteModelosAObjeto($tipos);

        $cursos->map(function ($c) use ($tipos, $curso_tipo) {
            $c->tipos = $tipos->whereIn('id', $curso_tipo->where('id', $c->critico_virtual_id)->pluck('tipo_id')->toArray());
            $c->tipo_id = $c->tipo_id == 0 ? $c->tipos->first()->id : $c->tipo_id;
            return $c;
        });

        return compact('cursos');
    }

    public function update(Escuela $escuela, $critico_id, Request $request)
    {
        $critico = CriticoVirtual::findOrFail($critico_id);
        $escuela_curso = Escuela::findOrFail((int)$critico->curso->Escuela);
        $this->authorizeForUser(user(), 'puedeRegistrarCriticosVirtuales', $escuela_curso);

        $critico->update([
            'solicitado' => !$critico->solicitado,
            'tipo_id' => $request->get('tipo_id')
        ]);
    }
}
