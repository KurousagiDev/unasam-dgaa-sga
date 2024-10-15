<?php

namespace Tramites\Http\Controllers\Web;

use App\Alumno;
use App\Escuela;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Semestre;
use DB;
use Illuminate\Http\Request;
use Tramites\Models\RetiroSemestre;

class RetiroSemestreController extends Controller
{

    public function index(Escuela $escuela)
    {
        $semestre = $this->inicializarSemestre(request());

        $this->authorizeForUser(user(), 'puede_realizar_retiro_semestres', [$escuela, $semestre]);

        $alumnos = DB::connection('sqlsrv')->select('EXEC sga.kw_tramites_escuelas_retiros_semestre_index ?, ?', [$escuela->id, $semestre]);
        $alumnos = $this->convierteConsultaAObjeto($alumnos);

        return view('app.alumno.tramites.retiro_semestre.index', compact('escuela', 'alumnos', 'semestre'));
    }

    public function create(Alumno $alumno)
    {
        $semestre = $this->inicializarSemestre(request());

        $this->authorizeForUser(user(), 'puede_solicitar_retiro_semestre', [$alumno, $semestre]);

        $matriculas = DB::connection('sqlsrv')->select('EXEC sga.kw_tramites_alumnos_retiros_solicitar ?, ?', [$alumno->getId(), $semestre]);
        $matriculas = $this->convierteConsultaAObjeto($matriculas);

        $solicitados = $alumno->solicitudes_retiros_semestre()->where('semestre_id', $semestre)->get();
        if ($solicitados->count() > 0) {
            return redirect(route('tramites.alumnos.retiro_semestre.show', [$alumno, $semestre]));
        }

        return view('app.alumno.tramites.retiro_semestre.create', compact('alumno', 'matriculas', 'semestre'));
    }
    public function store(Alumno $alumno, Request $request)
    {
        $semestre = $this->inicializarSemestre(request());

        $solicitados = $alumno->solicitudes_retiros_semestre()->where('semestre_id', $semestre)->get();
        if ($solicitados->count() > 0) {
            return redirect(route('tramites.alumnos.retiro_semestre.show', [$alumno, $semestre]));
        }

        $alumno->solicitudes_retiros_semestre()->create([
            'semestre_id' => $semestre,
            'justificacion' => $request->get('justificacion')
        ]);

        return back()->withStatus('Su solicitud ha sido registrada correctamente.')->withAlert('success');
    }

    public function show(Alumno $alumno, Semestre $semestre)
    {
        $this->authorizeForUser(user(), 'puede_ver_retiro_semestre', [$alumno, $semestre]);

        $matriculas = DB::connection('sqlsrv')->select('EXEC sga.kw_tramites_alumnos_retiros_solicitar ?, ?', [$alumno->getId(), $semestre->Semestre]);
        $matriculas = $this->convierteConsultaAObjeto($matriculas);

        $solicitud = $alumno->solicitudes_retiros_semestre()->where('semestre_id', $semestre->Semestre)->firstOrFail();

        return view('app.alumno.tramites.retiro_semestre.show', compact('alumno', 'matriculas', 'semestre', 'solicitud'));
    }


    public function edit($solicitud)
    {
        $solicitud = RetiroSemestre::findOrFail($solicitud);
        $this->authorizeForUser(user(), 'puede_aprobar_retiro_semestres', [$solicitud->alumno->escuela, $solicitud->semestre_id]);

        $matriculas = DB::connection('sqlsrv')->select('EXEC sga.kw_tramites_alumnos_retiros_solicitar ?, ?', [$solicitud->alumno_id, $solicitud->semestre_id]);
        $matriculas = $this->convierteConsultaAObjeto($matriculas);

        if($solicitud->revisado){
            return redirect(route('tramites.alumnos.retiro_semestre.show', [$solicitud->alumno_id, $solicitud->semestre_id]));
        }

        return view('app.alumno.tramites.retiro_semestre.edit', compact('matriculas', 'solicitud'));
    }


    public function update($solicitud, Request $request)
    {
        $solicitud = RetiroSemestre::findOrFail($solicitud);
        $this->authorizeForUser(user(), 'puede_aprobar_retiro_semestres', [$solicitud->alumno->escuela, $solicitud->semestre_id]);

        $solicitud->update([
            'revisado' => true,
            'ejecutado' => $request->get('ejecutado'),
            'observacion' => $request->get('observacion')
        ]);
        return redirect(route('tramites.alumnos.retiro_semestre.show', [$solicitud->alumno_id, $solicitud->semestre_id]))->withStatus('La solicitud ha sido revisada correctamente.')->withAlert('info');
    }

}
