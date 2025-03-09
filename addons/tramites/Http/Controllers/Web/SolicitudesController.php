<?php

namespace Tramites\Http\Controllers\Web;

use App\Alumno;
use App\Escuela;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Semestre;
use DB;
use Illuminate\Http\Request;
use Tramites\Models\Solicitud;

class SolicitudesController extends Controller
{
    public function index(Escuela $escuela)
    {
        $semestre = $this->inicializarSemestre(request());
        $this->authorizeForUser(user(), 'puede_ver_solicitudes_tramite', [$escuela]);

        $solicitudes = DB::connection('sqlsrv')->select('EXEC sga.kw_tramites_escuelas_solicitudes_index ?, ?', [$escuela->id, $semestre]);
        $solicitudes = $this->convierteConsultaAObjeto($solicitudes);
        
        return view('app.alumno.tramites.solicitudes.index', compact('escuela', 'semestre', 'solicitudes'));
    }


    public function store(Alumno $alumno, Request $request)
    {
        $semestre = $this->inicializarSemestre(request());

        $this->authorizeForUser(user(), 'manage', [$alumno]);

        $data = $request->all();
        $data['semestre_id'] = $semestre;
        $solicitud = $alumno->solicitudes_tramite()->create($data);

        return redirect(route('tramites.alumnos.solicitudes.show', compact('solicitud')))->withStatus('Su solicitud ha sido registrada correctamente.')->withAlert('success');
    }

    public function create(Alumno $alumno)
    {
        $semestre = $this->inicializarSemestre(request());

        $this->authorizeForUser(user(), 'manage', [$alumno]);

        return view('app.alumno.tramites.solicitudes.create', compact('alumno', 'semestre'));
    }

    public function show(Solicitud $solicitud)
    {
        $this->authorizeForUser(user(), 'manage', $solicitud->alumno);
        return view('app.alumno.tramites.solicitudes.show', compact('solicitud'));
    }
    

   
}
