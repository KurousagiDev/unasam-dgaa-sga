<?php

namespace Tramites\Http\Controllers\Web;

use App\Alumno;
use App\Escuela;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Semestre;
use DB;
use Illuminate\Http\Request;
use Tramites\Models\RetiroMateria;

class RetiroMateriasController extends Controller
{

    public function index(Escuela $escuela)
    {

        $semestre = $this->inicializarSemestre(request());

        $this->authorizeForUser(user(), 'puede_realizar_retiro_materias_tramite', [$escuela, $semestre]);

        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_tramites_alumnos_retiros_solicitudes_index ?, ?', [$escuela->id, $semestre]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);
        return view('app.alumno.tramites.retiro_materias.index', compact('escuela', 'alumnos', 'semestre'));
    }

    public function create(Alumno $alumno)
    {
        $semestre = $this->inicializarSemestre(request());

        $this->authorizeForUser(user(), 'puede_solicitar_retiro_materias', [$alumno, $semestre]);

        $matriculas = DB::connection('sqlsrv')->select('EXEC sga.kw_tramites_alumnos_retiros_solicitar ?, ?', [$alumno->getId(), $semestre]);
        $matriculas = $this->convierteConsultaAObjeto($matriculas);

        $solicitados = $alumno->solicitudes_retiros_materia()->where('semestre_id', $semestre)->get();
        if ($solicitados->count() > 0) {
            return redirect(route('tramites.alumnos.retiro_materias.show', [$alumno, $semestre]));
        }

        return view('app.alumno.tramites.retiro_materias.create', compact('alumno', 'matriculas'));
    }
    public function store(Alumno $alumno, Request $request)
    {
        $semestre = $this->inicializarSemestre(request());
        $this->authorizeForUser(user(), 'puede_solicitar_retiro_materias', [$alumno, $semestre]);

        $solicitados = $alumno->solicitudes_retiros_materia()->where('semestre_id', $semestre)->get();
        if ($solicitados->count() > 0) {
            return redirect(route('tramites.alumnos.retiro_materias.show', [$alumno, $semestre]));
        }

        foreach ($request->get('retirables') as $retirable) {
            $alumno->solicitudes_retiros_materia()->create([
                'rendimiento_id' => $retirable,
                'semestre_id' => $semestre
            ]);
        }

        return redirect(route('tramites.alumnos.retiro_materias.show', [$alumno, $semestre]))->withStatus('Su solicitud ha sido registrada correctamente.')->withAlert('success');
    }

    public function show(Alumno $alumno, Semestre $semestre)
    {
        $this->authorizeForUser(user(), 'puede_ver_retiro_semestre', $alumno);

        $matriculas = DB::connection('sqlsrv')->select('EXEC sga.kw_tramites_alumnos_retiros_solicitudes_show ?, ?', [$alumno->getId(), $semestre->Semestre]);
        $matriculas = $this->convierteConsultaAObjeto($matriculas);

        return view('app.alumno.tramites.retiro_materias.show', compact('alumno', 'matriculas'));
    }


    public function edit(Alumno $alumno, $semestre)
    {
        $this->authorizeForUser(user(), 'puede_aprobar_retiro_materias', [$alumno, $semestre]);

        $matriculas = DB::connection('sqlsrv')->select('EXEC sga.kw_tramites_alumnos_retiros_solicitudes_show ?, ?', [$alumno->getId(), $semestre]);
        $matriculas = $this->convierteConsultaAObjeto($matriculas);

        $solicitados = $alumno->solicitudes_retiros_materia()->where('semestre_id', $semestre)->where('revisado', true)->get();
        if ($solicitados->count() > 0) {
            return redirect(route('tramites.alumnos.retiro_materias.show', [$alumno, $semestre]));
        }
        
        return view('app.alumno.tramites.retiro_materias.edit', compact('alumno', 'matriculas', 'semestre'));
    }


    public function update(Alumno $alumno, $semestre, Request $request)
    {
        $this->authorizeForUser(user(), 'puede_aprobar_retiro_materias', [$alumno, $semestre]);

        $alumno->solicitudes_retiros_materia()->where('semestre_id', $semestre)->update([
            'revisado' => true
        ]);

        foreach ($request->get('retirables') as $retirable) {
            if (isset($retirable['id'])) {
                $retiro = RetiroMateria::find($retirable['id']);
                $retiro->observacion = $retirable['observacion'];
                $retiro->ejecutado = true;
                $retiro->save();
            }
        }

        return redirect(route('tramites.alumnos.retiro_materias.show', [$alumno, $semestre]))->withStatus('La solicitud ha sido procesada correctamente.')->withAlert('success');
    }
}
