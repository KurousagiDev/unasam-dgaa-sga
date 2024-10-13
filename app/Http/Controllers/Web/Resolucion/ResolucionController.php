<?php

namespace App\Http\Controllers\Web\Resolucion;

use App\Alumno;
use App\Models\Alumno\Estado;
use App\Models\Maestros\Semestre;
use App\Rendimiento;
use App\RendimientoEliminado;
use App\Resolucion;
use App\Traits\AsignaVariables;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ResolucionController extends Controller
{
    use AsignaVariables;

    public function index(Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $ver_todo = $request->has('ver_todo') ? $request->get('ver_todo') == 'true' : false;
        if (!user()->administrador()) {
            $ver_todo = false;
        }
        $resoluciones = user()->resoluciones()->where('semestre', $semestre)->with('user')->get();
        if ($ver_todo) {
            $resoluciones = Resolucion::where('semestre', $semestre)->with('user')->get();
        }

        $semestres = Semestre::select('Semestre')->orderBy('Semestre', 'Desc')->get();
        return view('app.resolucion.index', compact('resoluciones', 'semestre', 'semestres', 'ver_todo'));
    }

    public function create(Request $request)
    {
        $semestres = Semestre::select('Semestre')->orderBy('Semestre', 'Desc')->get();
        $semestre = $this->inicializarSemestre($request);
        return view('app.resolucion.create', compact('semestres', 'semestre'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'resolucion.motivo' => 'required',
            'resolucion.fecha_resolucion' => 'required',
            'resolucion.numero_resolucion' => 'required',
            'resolucion.alumnos' => 'required'
        ]);

        $datos = $request->get('resolucion');
        $datos['alumnos'] = ($datos['alumno']);
        $datos['semestre'] = $this->inicializarSemestre($request);

        if ($datos['motivo'] == 'reincorporacion') {
            if (!user()->administrador()) {
                if (!config('settings.reincorporacion')) {
                    return abort(403, 'El proceso de registro de resoluciones ha terminado');
                }
            }
            Alumno::whereIn('alumno', $datos['alumno'])->update(['Activo' => true, 'matricula_especial' => false, 'Observaciones' => 'Reincorporación ' . $datos['semestre']]);

            Estado::where('semestre', $datos['semestre'])->whereIn('alumno_id', $datos['alumno'])->update([
                //   'puede_matricularse' => true,
                'estado_id' => config('settings.reincorporacion_estado_id') ?: 3
            ]);
        }
        if ($datos['motivo'] == 'reserva') {
            if (!user()->administrador()) {
                if (!config('settings.reserva')) {
                    return abort(403, 'El proceso de registro de resoluciones ha terminado');
                }
            }
            Alumno::whereIn('alumno', $datos['alumno'])->update(['Activo' => false, 'Observaciones' => 'Reserva ' . $datos['semestre']]);
            $rendimientos = Rendimiento::whereIn('alumno', $datos['alumno'])->where('TipoAprobado', 'M')->where('Semestre', $datos['semestre'])->get();
            $rendimientos->each(function ($rendimiento) {
                $rendimiento_audit = $rendimiento->toArray();
                // unset($rendimiento_audit['Rendimiento']);
                $rendimiento_audit['razon_eliminacion'] = decode('Eliminado por reserva de matrícula');
                $rendimiento_audit['usuario'] = user()->getName();
                $rendimiento_audit['fecha_eliminacion'] = Carbon::now()->toDateTimeString();
                RendimientoEliminado::create($rendimiento_audit);
            });
            Rendimiento::whereIn('alumno', $datos['alumno'])->where('TipoAprobado', 'M')->where('Semestre', $datos['semestre'])->delete();
        }
        if ($datos['motivo'] == 'retiro') {
            if (!user()->administrador()) {
                if (!config('settings.retiro')) {
                    return abort(403, 'El proceso de registro de resoluciones ha terminado');
                }
            }
            Alumno::whereIn('alumno', $datos['alumno'])->update(['Observaciones' => 'Retiro de semestre ' . $datos['semestre']]);
            $rendimientos = Rendimiento::whereIn('alumno', $datos['alumno'])->where('TipoAprobado', 'M')->where('Semestre', $datos['semestre'])->get();

            $rendimientos->each(function ($rendimiento) {
                $rendimiento_audit = $rendimiento->toArray();
                // unset($rendimiento_audit['Rendimiento']);
                $rendimiento_audit['razon_eliminacion'] = decode('Eliminado por retiro de matrícula');
                $rendimiento_audit['usuario'] = user()->getName();
                $rendimiento_audit['fecha_eliminacion'] = Carbon::now()->toDateTimeString();
                RendimientoEliminado::create($rendimiento_audit);
            });
            Rendimiento::whereIn('alumno', $datos['alumno'])->where('TipoAprobado', 'M')->where('Semestre', $datos['semestre'])->delete();
        }


        unset($datos['alumno']);

        $resolucion = user()->resoluciones()->create($datos);

        foreach ($datos['alumnos'] as $alumno) {
            $resolucion->alumnos()->attach($alumno);
        }
    }

    public function show(Resolucion $resolucion)
    {
        $alumnos = collect();
        $resolucion->alumnos->each(function ($a) use ($alumnos) {
            $datos_alumno = Alumno::where('alumno', $a)->first();
            $alumnos->push([
                'codigo' => $a,
                'nombre_completo' => $datos_alumno ? $datos_alumno->NombreCompleto : ' - No encontrado - '
            ]);
        });
        return view('app.resolucion.show', compact('resolucion', 'alumnos'));
    }

    public function destroy(Resolucion $resolucion, Request $request)
    {
        $resolucion->delete();
        return back();
    }
}
