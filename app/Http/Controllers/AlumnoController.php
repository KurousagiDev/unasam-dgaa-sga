<?php

namespace App\Http\Controllers;

use App\Foto;
use App\Semestre;
use Fenos\Notifynder\Facades\Notifynder;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Alumno;
use DB;
use PDF;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\Controller;

class AlumnoController extends Controller
{
    /**
     * Create a new controller instance.
     *
     */

    public function __construct()
    {
        if (guard() == 'admin') {
            $this->middleware('auth:admin');
        } else {
            $this->middleware('auth:alumno', ['except' => ['index', 'create', 'store', 'destroy']]);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.alumno.index');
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

    }

    /**
     * * Display the specified resource.
     *
     * @param Alumno $alumno
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function show(Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }
        return view('pages.alumno.show')->withAlumno($alumno);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function edit(Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }
        return view('pages.alumno.edit')->withAlumno($alumno);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Alumno $alumno
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }
        $alumno->update($request->all());

        if ($request->ajax()) {
            return response(['Cambios guardados'], 200);
        }

        return redirect(route('alumno.show', $alumno));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function uploadPhoto(Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }
        return view('pages.alumno.photo')->withAlumno($alumno);
    }

    public function savePhoto(Alumno $alumno, Request $request)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }
        Storage::disk('fotos')->put($alumno->alumno . '.jpg', File::get($request->file('foto')));
        Session::put('message', 'Foto subida');
        Foto::updateOrCreate(['alumno_id' => $alumno->alumno, 'semestre' => config('settings')->semestre], [
            'alumno_id' => $alumno->alumno,
            'semestre' => config('settings')->semestre,
            'mensaje' => '',
            'foto_correcta' => false,
            'revisado' => false,
            'notificar' => true
        ]);
        return back();
    }

    public function showNoti($noti)
    {
        $notificacion = Notifynder::findNotificationById($noti);
        Notifynder::readOne($noti);
        return view('pages.alumno.notificacion')->withNotificacion($notificacion);
    }

    public function rci(Alumno $alumno)
    {
        if (user()->cannot('manage', [$alumno, guard()])) {
            abort(403);
        }
        $cursos = DB::connection('sqlsrv')->select('spIT_CAReporteCurricularIntegral ?,?,?', [$alumno->getId(), $alumno->Escuela, $alumno->Curricula]);
        $semestre = Semestre::findOrFail(config('settings')->semestre);

        return PDF::loadView('pages.alumno.rci.show', compact('cursos', 'alumno', 'semestre'))->setOption('footer-center', 'P-[page]')->stream('RCI - ' . $alumno->getId() . '.pdf');

    }
}
