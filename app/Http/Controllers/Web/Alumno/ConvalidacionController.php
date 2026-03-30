<?php

namespace App\Http\Controllers\Web\Alumno;

use App\Alumno;
use App\Curricula;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ConvalidacionController extends Controller
{
    use AsignaVariables;

    /**
     * Muestra el formulario para convalidar cursos al cambiar de currícula.
     */
    public function create(Alumno $alumno)
    {
        $this->authorizeForUser(user(), 'manageAsAdmin', $alumno);

        $curriculas = Curricula::where('Escuela', $alumno->Escuela)
            ->orderBy('Curricula', 'Desc')
            ->get();

        return view('app.alumno.convalidacion.create', compact('alumno', 'curriculas'));
    }

    /**
     * Devuelve la previsión de convalidación para una currícula destino dada (API).
     */
    public function prevision(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'manageAsAdmin', $alumno);

        $curricula_destino = $request->input('curricula', $alumno->Curricula);

        $prevision = $this->convierteConsultaAObjeto(
            DB::connection('sqlsrv')->select(
                'EXEC sga.usako_alumno_convalidacion_cambio_curricula_prevista ?, ?',
                [$alumno->alumno, $curricula_destino]
            )
        );

        return response()->json($prevision);
    }

    /**
     * Cambia la currícula del alumno a la seleccionada y ejecuta las convalidaciones.
     */
    public function cambiarCurricula(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'manageAsAdmin', $alumno);

        $this->validate($request, ['curricula' => 'required|string']);

        $curricula_original = $alumno->Curricula;
        $curricula_nueva = $request->input('curricula');

        $alumno->Curricula = $curricula_nueva;
        $alumno->save();

        DB::connection('sqlsrv')->select(
            'EXEC sga.usako_alumno_convalidacion_cambio_curricula ?, ?',
            [$alumno->alumno, $curricula_nueva]
        );

        DB::connection('sqlsrv')->table('audit.alumno_cambios_curricula')->insert([
            'alumno_id'        => $alumno->alumno,
            'curricula_original' => $curricula_original,
            'curricula_nueva'  => $curricula_nueva,
            'escuela'          => $alumno->Escuela,
            'usuario_id'       => user()->getId(),
            'usuario_type'     => get_class(user()),
            'ip'               => $request->ip(),
            'device'           => $request->cookie('laravel_device_new') ?: 'Not set',
        ]);

        return response()->json(['message' => 'Currícula cambiada y convalidaciones ejecutadas correctamente.']);
    }

    /**
     * Ejecuta las convalidaciones sobre la currícula actual del alumno sin cambiarla.
     */
    public function ejecutar(Alumno $alumno, Request $request)
    {
        $this->authorizeForUser(user(), 'manageAsAdmin', $alumno);

        DB::connection('sqlsrv')->select(
            'EXEC sga.usako_alumno_convalidacion_cambio_curricula ?, ?',
            [$alumno->alumno, $alumno->Curricula]
        );

        return response()->json(['message' => 'Convalidaciones ejecutadas sobre la currícula actual correctamente.']);
    }
}
