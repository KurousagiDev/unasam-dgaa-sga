<?php

namespace App\Http\Controllers\Web\Escuela;


use App\Semestre;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;


use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use PDF;

class SvaController extends Controller
{
    use AsignaVariables;

    public function show($escuela,$semestre,Request $request){
        $sva = DB::connection('pgsql')->table('sga.kv_view_uso_sva_curso')
            ->where('escuela_id', $escuela)
            ->where('semestre_id', $semestre)
            ->get();
        $sva = $this->convierteConsultaAObjetoSinUTF($sva);
        $semestres=Semestre::all();
        $escuelas = user()->escuelas;
        $escuela = user()->escuelas()->findOrFail($escuela);
        $tcursos = $sva->Count();
        if($tcursos==0){
            $tcursos=1;
        }
        $tcursosusan = $sva->filter(function ($a) {
            return $a->usa == 'Sí';
        });
        $tcursosusan = $tcursosusan->count();
        $tcursosnousan = $sva->filter(function ($a) {
            return $a->usa == 'No';
        });
        $tcursosnousan = $tcursosnousan->count();
        $resumen_estadistico=collect([
            ['value' => $tcursosusan, 'name' => 'Cuentan con actividades o recursos'],
            ['value' => $tcursosnousan, 'name' => 'No cuentan con ninguna actividad o recurso']]);
        $titulos = collect(['Cuentan con actividades o recursos', 'No cuentan con ninguna actividad o recurso']);
        if ($request->has('pdf')) {
            return PDF::loadView('app.escuela.sva.print', compact('sva','semestres','escuela','tcursos','tcursosnousan','tcursosusan'))->stream();
        }
        return view('app.escuela.sva.show', compact('sva','escuelas','semestres','tdocentes','tcursos','tcursosnousan','tcursosusan','resumen_estadistico','titulos'));

    }
    public function index($semestre,Request $request)
    {
        $sva = DB::connection('pgsql')->table('sga.kv_view_uso_sva_curso_general')
            ->where('semestre_id', $semestre)->get();
        $sva = $this->convierteConsultaAObjetoSinUTF($sva);
        $semestres=Semestre::all();
        $tcursos=$sva->sum('num_cursos');
        $tcursosusan=$sva->sum('usan_sva');
        $tcursosnousan=$sva->sum('no_usan_sva');
        $resumen_estadistico=collect([
            ['value' => $tcursosusan, 'name' => 'Cuentan con actividades o recursos'],
            ['value' => $tcursosnousan, 'name' => 'No cuentan con ninguna actividad o recurso']]);
        $titulos = collect(['Cuentan con actividades o recursos', 'No cuentan con ninguna actividad o recurso']);
        if ($request->has('pdf')) {
            return PDF::loadView('app.escuela.sva.print_consolidado', compact('sva','tcursos','tcursosnousan','tcursosusan','semestres'))->stream();
        }
        return view('app.escuela.sva.index', compact('sva','tcursos','tcursosnousan','tcursosusan','resumen_estadistico','titulos','semestres'));
    }

}