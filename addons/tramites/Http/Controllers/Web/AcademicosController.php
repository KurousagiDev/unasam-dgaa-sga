<?php

namespace Tramites\Http\Controllers\Web;

use App\Alumno;
use App\Escuela;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Semestre;
use DB;
use Illuminate\Http\Request;
use Tramites\Models\Academico;

class AcademicosController extends Controller
{
    public function index(Alumno $alumno)
    {
        $semestre = $this->inicializarSemestre(request());

        $this->authorizeForUser(user(), 'manage', [$alumno]);

        return view('app.alumno.tramites.academicos.index', compact('alumno', 'semestre'));
    }   
    public function viewAll(Escuela $escuela)
    {
        $semestre = $this->inicializarSemestre(request());

        $this->authorizeForUser(user(), 'puede_revisar_solicitudes_academicas', [$escuela]);

        $solicitudes = DB::connection('sqlsrv')->select('EXEC sga.kw_tramites_escuelas_academicos_index ?, ?', [$escuela->id, $semestre]);
        $solicitudes = $this->convierteConsultaAObjeto($solicitudes);

        return view('app.alumno.tramites.academicos.viewAll', compact('escuela', 'semestre', 'solicitudes'));
    }  
   
    public function create(Alumno $alumno)
    {
        $semestre = $this->inicializarSemestre(request());

        $this->authorizeForUser(user(), 'manage', [$alumno]);

        return view('app.alumno.tramites.academicos.create', compact('alumno', 'semestre'));
    }

    public function store(Alumno $alumno, Request $request)
    {

        $semestre = $this->inicializarSemestre(request());

        $this->authorizeForUser(user(), 'manage', [$alumno]);

        $data = $request->all();
        $data['semestre_id'] = $semestre;
        $solicitud = $alumno->solicitudes_academicas()->create($data);

        return redirect(route('tramites.alumnos.academicos.show', compact('solicitud')))->withStatus('Su solicitud ha sido registrada correctamente.')->withAlert('success');

    }

    public function edit(Academico $academico)
    {

       // $this->authorizeForUser(user(), 'puede_revisar_solicitudes', [$academico]);

        return view('app.alumno.tramites.academicos.edit', compact('academico'));
    }
    public function update(Academico $academico, Request $request)
    {

       // $this->authorizeForUser(user(), 'puede_revisar_solicitudes', [$academico]);

        $academico->update([
            'revisado' => true,
            'aprobado' => $request->get('aprobado'),
            'observacion' => $request->get('observacion')
        ]);

        return redirect(route('tramites.alumnos.academicos.show', $academico))->withStatus('La solicitud ha sido revisada correctamente.')->withAlert('success');;
    }

    public function show(Academico $academico)
    {

        $this->authorizeForUser(user(), 'manage', [$academico->alumno]);

        return view('app.alumno.tramites.academicos.show', compact('academico'));
    }
}
