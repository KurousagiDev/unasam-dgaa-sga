<?php

namespace App\Http\Controllers\Inasistencia;

use App\CursoProgramado;
use App\CursoProgramadoGrupo;
use App\Trabajador;
use App\Traits\AsignaVariables;
use Illuminate\Http\Request;
use DB;
use App\Http\Controllers\Controller;
use PDF;


class ReporteController extends Controller
{
    use AsignaVariables;

    public function index(Trabajador $trabajador, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $cursos = DB::connection('sqlsrv')->select("exec asistencia.ck_listar_materias_total ?,?", [$trabajador->Trabajador, $semestre]);
        $cursos = $this->convierteConsultaAObjeto($cursos);

        return view('asistencia.docente.reportes.index', ['docente' => $trabajador, 'cursos' => $cursos, 'semestre' => $semestre]);
    }

    public function create(Request $request)
    {
        $idcursoprogramado = $request->get('cursop');
        $tipo_hora = $request->get('tipohora');
        $a = DB::connection('sqlsrv')->select("exec asistencia.consolidado '$idcursoprogramado','$tipo_hora'");
        return response()->json($a);
    }

    public function show($trab_id, Request $request)
    {
        $tipo_hora = $request->get('tipohora');
        $idcursoprogramado = $request->get('cursop');
        if ($tipo_hora === 'P') {
            $clases = DB::connection('sqlsrv')->select("select cronograma_id,cl.id claseid,cl.numero_semana,c.numero_sesion,c.numero_horas,cl.TipoHora from CursoProgramadoGrupo cp inner join asistencia.cronogramas c on cp.CursoProgramadoGrupo=c.CursoProgramadoGrupo inner join asistencia.clases cl on c.id=cl.cronograma_id inner join asistencia.asistencias aa on cl.id=aa.clase_id where cl.estado!='RECUPERADO' and cp.trabajador='$trab_id' and cp.CursoProgramadoGrupo='$idcursoprogramado' group by cronograma_id,cl.id,cl.numero_semana,c.numero_sesion,c.numero_horas,cl.TipoHora order by cl.numero_semana");
        } else {
            $clases = DB::connection('sqlsrv')->select("select cronograma_id,cl.id claseid,cl.numero_semana,c.numero_sesion,c.numero_horas,cl.TipoHora from CursoProgramado cp inner join asistencia.cronogramas c on cp.CursoProgramado=c.CursoProgramado inner join asistencia.clases cl on c.id=cl.cronograma_id inner join asistencia.asistencias aa on cl.id=aa.clase_id where cl.estado!='RECUPERADO' and cp.trabajador='$trab_id' and cp.CursoProgramado='$idcursoprogramado' group by cronograma_id,cl.id,cl.numero_semana,c.numero_sesion,c.numero_horas,cl.TipoHora order by cl.numero_semana");
        }
        return response()->json($clases);
    }

    public function store(Request $request)
    {
        $clase_id = $request->get('claseid');
        $trab_id = $request->get('trab_id');
        $datos = DB::connection('sqlsrv')->select("select top 1 cz.Ambiente,t.NombreCompleto Docente,cp.Semestre,convert(varchar, cl.fechaini, 103) fecha,right(convert(varchar, cl.fechaini, 22),11)hora,right(convert(varchar, cl.fechafin, 22),11) horafin,cl.numero_semana,c.numero_sesion,c.numero_horas,e.Descripcion Escuela,cl.tema,F.Descripcion Facultad,da.Descripcion Depacad,cl.TipoHora,cr.Nombre curso from CargaLectivaZet cz inner join CursoProgramadoGrupo cp on cz.semestre=cp.semestre and cz.curso=cp.curso and cz.curricula=cp.curricula and cz.seccion=cp.seccion and cz.grupo=cp.grupo and cz.escuela=cp.escuela inner join asistencia.cronogramas c on cp.CursoProgramadoGrupo=c.CursoProgramadoGrupo inner join asistencia.clases cl on c.id=cl.cronograma_id inner join Trabajador t on cz.Trabajador=t.Trabajador inner join Escuela e on cz.Escuela=e.Escuela inner join Facultad f on e.Facultad=f.Facultad inner join DepartamentoAcademico da on f.Facultad=da.Facultad inner join Curso cr on cz.Curso=cr.Curso where cl.id='$clase_id' /*and cp.trabajador='$trab_id'*/");

        $datos = collect($datos);
        $datos->map(function ($dato) {
            $dato->Docente = encode($dato->Docente);
            $dato->Escuela = encode($dato->Escuela);
            $dato->tema = encode($dato->tema);
            $dato->Facultad = encode($dato->Facultad);
            $dato->Depacad = encode($dato->Depacad);
            $dato->curso = encode($dato->curso);
            return $dato;
        });
        return response()->json($datos);
    }

    public function update(Request $request, $clase_id)
    {
        $tipo_hora = $request->get('tipohora');
        if ($tipo_hora === 'P') {
            $a = DB::connection('sqlsrv')->select("select ROW_NUMBER() OVER( ORDER BY a.NombreCompleto) AS 'Numero', aa.Alumno cod, a.NombreCompleto est, aa.estado status from CursoProgramadoGrupo cp inner join asistencia.cronogramas c on cp.CursoProgramadoGrupo=c.CursoProgramadoGrupo inner join asistencia.clases cl on c.id=cl.cronograma_id inner join asistencia.asistencias aa on aa.clase_id=cl.id inner join Alumno a on aa.alumno=a.Alumno where cl.id='$clase_id' and aa.estado!='0' order by a.NombreCompleto");
        } else {
            $a = DB::connection('sqlsrv')->select("select ROW_NUMBER() OVER( ORDER BY a.NombreCompleto) AS 'Numero', aa.Alumno cod, a.NombreCompleto est, aa.estado status from CursoProgramado cp inner join asistencia.cronogramas c on cp.CursoProgramado=c.CursoProgramado inner join asistencia.clases cl on c.id=cl.cronograma_id inner join asistencia.asistencias aa on aa.clase_id=cl.id inner join Alumno a on aa.alumno=a.Alumno where cl.id='$clase_id' and aa.estado!='0' order by a.NombreCompleto");
        }

        $a = collect($a);
        $a->map(function ($b) {
            return $b->est = encode($b->est);
        });
        return response()->json($a);
    }

    public function regularizar(Trabajador $trabajador, Request $request)
    {
        
        if (!user()->administrador()) {
            if (!config('settings.asistencias_regularizar')) {
                abort(403, 'No tiene permisos para regularizar asistencias');
            }
        }
        
        $semestre = $this->inicializarSemestre($request);
        $cursos = DB::connection('sqlsrv')->select("exec asistencia.ck_listar_materias_total ?,?", [
            $trabajador->Trabajador,
            $semestre
        ]);

        $cursos = $this->marcarCursosConSesiones(
            $this->convierteConsultaAObjeto(collect($cursos)),
            $semestre
        );

        $fecha_inicio_default = $this->fechaInicioDuracion($semestre);
        $cursos_programacion = $cursos;

        return view('asistencia.docente.reportes.ant_regularizar', [
            'docente' => $trabajador,
            'cursos' => $cursos,
            'cursos_programacion' => $cursos_programacion,
            'fecha_inicio_default' => $fecha_inicio_default,
            'semestre' => $semestre,
        ]);
    }

    public function asistencia_docente(Trabajador $trabajador, Request $request)
    {
        $semestre = $this->inicializarSemestre($request);
        $cursos = DB::connection('sqlsrv')->select("exec asistencia.ck_listar_materias_total ?,?", [
            $trabajador->Trabajador,
            $semestre
        ]);

        $cursos = $this->convierteConsultaAObjeto(collect($cursos));


        return view('asistencia.docente.reportes.ant_asistencia_docente', ['docente' => $trabajador, 'cursos' => $cursos, 'semestre' => $semestre]);

    }

    public function mostrar_asistencia_docente($curso_programado, Request $request)
    {
        $this->validate($request, [
            'tipo' => 'required'
        ]);
        $tipo = $request->get('tipo');
        if ($tipo == 'App\CursoProgramado') {
            $curso = CursoProgramado::findOrFail($curso_programado);
            $trabajador = Trabajador::findOrFail($curso->TrabajadorTeoria);
        }
        if ($tipo == 'App\CursoProgramadoGrupo') {
            $curso = CursoProgramadoGrupo::findOrFail($curso_programado);
            $trabajador = Trabajador::findOrFail($curso->Trabajador);
        }
        //   $cronogramas = $curso->sesiones()->with('clases.inasistencias')->get();
        $cronogramas = $trabajador->sesiones()->orderBy('id', 'ASC')->with('curso_programado')->where('semestre', $curso->Semestre)->with('clases.inasistencias')->get();

        $cronogramas = $cronogramas->filter(function ($cronograma) use ($curso) {
            $curso_igual = $cronograma->curso_programado->datoscurso->id == $curso->datoscurso->id;
            $seccion_igual = $cronograma->curso_programado->Seccion == $curso->Seccion;
            return $curso_igual && $seccion_igual;
        });
        $clases = collect();
        foreach ($cronogramas as $cronograma) {
            foreach ($cronograma->clases as $clase) {
                $clase->curso_programado = $clase->sesion->curso_programado;
                $clase->sesion = $cronograma->numero_sesion;

                $clase->orden = $cronograma->clases->count() * $clase->numero_semana + $cronograma->numero_sesion;
                $clase->horas = $cronograma->numero_horas;
                $clases->push($clase);
            }
        }
        $clases = $clases->sortBy('numero_semana');
        $clases = $clases->groupBy('numero_semana');

        $clases->transform(function ($clase) {
            return $clase->sortBy('sesion_id');
        });

        if ($request->has('pdf')) {
            return PDF::loadView(
                'asistencia.docente.reportes.asistencia_docente_print',
                compact('cronogramas', 'curso', 'trabajador', 'clases', 'tipo', 'curso_programado')
            )
                ->stream('Reporte de asistencia docente - ' . encode($trabajador->NombreCompleto) . '.pdf');
        }

        return view('asistencia.docente.curso.asistencia_docente', compact('cronogramas', 'curso', 'trabajador', 'clases', 'tipo', 'curso_programado'));

    }
}
