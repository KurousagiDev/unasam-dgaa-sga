<?php

namespace App\Http\Controllers\Api\Escuela;

use App\Alumno;
use App\Escuela;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use DB;
use PDF;
use App\Http\Controllers\Controller;
use App\Models\Sga\Constancia;
use App\Models\Sga\Voucher;
use App\Semestre;
use Illuminate\Http\Request;
use Tesoreria\Models\CriterioPago;
use Tesoreria\Models\Recibo;
use Faker\Provider\Uuid;

class ValidacionMatriculaController extends Controller
{
    use AsignaVariables;

    /**
     * Display a listing of the resource.
     *
     * @param Escuela $escuela
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Escuela $escuela, $semestre, Request $request)
    {
        $this->authorizeForUser(user(), 'validarMatriculas', $escuela);

        $semestre = Semestre::findOrFail($semestre);
        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_escuela_matriculas_validacion_index ?,?', [$semestre->Semestre, $escuela->id]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);

        $criterios = CriterioPago\Tipo::whereIn('codigo', ['matricula_nivelacion', 'matricula_regular', 'matricula_extemporanea', 'matricula_ingresantes'])->with('criterios')->get();
        $criterios = $criterios->pluck('criterios')->flatten()->pluck('precio_id');

        $pagos = Voucher::select('sga.vouchers.*')
            ->join('Alumno', 'Alumno.Alumno', '=', 'sga.vouchers.alumno_id')
            ->where('semestre', $semestre->Semestre)->where(DB::raw('CAST(Alumno.Escuela AS INT)'), $escuela->id)->get();

        $alumnos->map(function ($a) use ($pagos) {
            $a->recibos = $pagos->where('alumno_id', $a->codigo)->values();
            return $a;
        });

        return $alumnos;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Escuela $escuela
     * @param $silabo
     * @param Request|\Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     * @internal param int $id
     */
    public function validar($alumno, Request $request)
    {
        $alumno = Alumno::where('id', $alumno)->firstOrFail();
        $semestre = $this->inicializarSemestre($request);
        $semestre = Semestre::findOrFail($semestre);

        $this->authorizeForUser(user(), 'validarMatricula', [$alumno, $semestre->Semestre]);

        $cursos = DB::connection('sqlsrv')->select('EXEC sga.kw_alumno_matricula_show ?, ?', [$alumno->codigo, $semestre->Semestre]);
        $cursos = collect($this->convierteConsultaAObjeto($cursos));

        $estado_alumno = $alumno->estado()->where('semestre', $semestre->Semestre)->first();

        $uuid = Uuid::uuid();
        $tipo = 'matricula/' . $semestre->Semestre;
        $numero = Constancia::where('tipo', $tipo)->get()->count();

        $constancia = Constancia::create([
            'uuid' => $uuid,
            'codigo' => 'C' . $semestre->Semestre . '-MATRICULA-' . Carbon::now()->timestamp . '-' . $alumno->id,
            'numero' => $numero + 1,
            'tipo' => $tipo,
            'receptor_id' => $alumno->getId(),
            'receptor_type' => get_class($alumno),
            'emisor_id' => user()->getId(),
            'emisor_type' => get_class(user())
        ]);
        $alumno->matriculas()->where('semestre', $semestre->Semestre)->delete();
        $validacion = $alumno->matriculas()->create([
            'validador_id' => user()->getId(),
            'validador_type' => get_class(user()),
            'validado' => true,
            'fecha_validacion' => Carbon::now(),
            'semestre' => $semestre->Semestre,
            'exonerado' => $request->get('exonerado'),
            'uuid' => $uuid,
            'constancia_id' => $constancia->id,
            'cursos' => $cursos->count()
        ]);

        $alumno->pago = true;
        $alumno->save();

        $alumno->rendimientosSinCurricula($semestre->Semestre)->update([
            'matricula_id' => $validacion->id,
            'modificable' => false
        ]);


        $pdf = PDF::loadView('app.alumno.matricula.show',  compact('cursos', 'alumno', 'semestre', 'matricula', 'estado_alumno', 'validacion'))
            ->save(storage_path('app/public/constancias/' . $tipo . '/' . $constancia->codigo . '.pdf'));

        return compact('uuid');

    }

    public function eliminar($alumno, Request $request)
    {
        $alumno = Alumno::where('id', $alumno)->firstOrFail();
        $semestre = $this->inicializarSemestre($request);


        $this->authorizeForUser(user(), 'validarMatricula', [$alumno, $semestre]);

        $alumno->matriculas()->where('semestre', $semestre)->delete();

        $alumno->pago = false;
        $alumno->save();

        $alumno->rendimientosSinCurricula($semestre)->update([
            'modificable' => true
        ]);

        return response([], 200);
    }
}
