<?php

namespace App\Http\Controllers\Asistencia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests;
use DB;
use Illuminate\Http\Response;

class ConsolidadoController extends Controller
{
    public function index(Request $request){
        $trab_id = $request->get('trab_id');
        $cursos = DB::connection('sqlsrv')->select("exec asistencia.trabajador_curso '$trab_id'");
        $cursos = collect($cursos);
        $cursos->map(function($curso){
            $curso->Escuela = utf8_encode($curso->Escuela);
            $curso->Nombre = utf8_encode($curso->Nombre);
            return $curso;
        });
        return $cursos;
    }

    public function create(Request $request){
        $idcursoprogramado = $request->get('cursop');
        $tipo_hora = $request->get('tipohora');
        if ($tipo_hora==='P') {
            $cant = DB::connection('sqlsrv')->select("select count(aa.alumno) total,aa.estado from asistencia.cronogramas c inner join asistencia.clases cl on c.id=cl.cronograma_id inner join asistencia.asistencias aa on cl.id=aa.clase_id where c.CursoProgramadoGrupo='$idcursoprogramado' group by aa.clase_id,aa.estado order by aa.clase_id");
        }else{
            $cant = DB::connection('sqlsrv')->select("select count(aa.alumno) total,aa.estado from asistencia.cronogramas c inner join asistencia.clases cl on c.id=cl.cronograma_id inner join asistencia.asistencias aa on cl.id=aa.clase_id where c.CursoProgramado='$idcursoprogramado' group by aa.clase_id,aa.estado order by aa.clase_id");
        }
        return response()->json($cant);
    }

    public function show($trab_id,Request $request){
        $tipo_hora = $request->get('tipohora');
        $idcursoprogramado = $request->get('cursop');
        if ($tipo_hora==='P') {
            $student = DB::connection('sqlsrv')->select("select ROW_NUMBER() OVER( ORDER BY a.NombreCompleto) AS 'Numero', aa.Alumno cod, a.NombreCompleto est from CursoProgramadoGrupo cp inner join asistencia.cronogramas c on cp.CursoProgramadoGrupo=c.CursoProgramadoGrupo inner join asistencia.clases cl on c.id=cl.cronograma_id inner join asistencia.asistencias aa on aa.clase_id=cl.id inner join Alumno a on aa.alumno=a.Alumno where cp.CursoProgramadoGrupo='$idcursoprogramado' group by a.NombreCompleto,aa.alumno,a.NombreCompleto;");
        }else{
            $student = DB::connection('sqlsrv')->select("select ROW_NUMBER() OVER( ORDER BY a.NombreCompleto) AS 'Numero', aa.Alumno cod, a.NombreCompleto est from CursoProgramado cp inner join asistencia.cronogramas c on cp.CursoProgramado=c.CursoProgramado inner join asistencia.clases cl on c.id=cl.cronograma_id inner join asistencia.asistencias aa on aa.clase_id=cl.id inner join Alumno a on aa.alumno=a.Alumno where cp.CursoProgramado='$idcursoprogramado' group by a.NombreCompleto,aa.alumno,a.NombreCompleto;");
        }
        $student = collect($student);
        $student->map(function ($b) {
            return $b->est = utf8_encode($b->est);
        });
    	return response()->json($student);
    }

    public function store(Request $request){
        $idcursoprogramado=$request->get('cursop');
        $trab_id=$request->get('trab_id');
        $tipohora=$request->get('tipohora');
        if ($tipohora==="P") {
            $datos = DB::connection('sqlsrv')->select("select top 1 cz.Ambiente,t.NombreCompleto Docente,cp.Semestre,e.Descripcion Escuela,F.Descripcion Facultad,da.Descripcion Depacad,cl.TipoHora,cr.Nombre curso,cr.NumeroCreditos,max(c.numero_sesion) sesiones from CargaLectivaZet cz inner join CursoProgramadoGrupo cp on cz.semestre=cp.semestre and cz.curso=cp.curso and cz.curricula=cp.curricula and cz.seccion=cp.seccion and cz.escuela=cp.escuela and cz.Grupo=cp.Grupo inner join asistencia.cronogramas c on cp.CursoProgramadoGrupo=c.CursoProgramadoGrupo inner join asistencia.clases cl on c.id=cl.cronograma_id inner join Trabajador t on cz.Trabajador=t.Trabajador inner join Escuela e on cz.Escuela=e.Escuela inner join Facultad f on e.Facultad=f.Facultad inner join DepartamentoAcademico da on f.Facultad=da.Facultad inner join Curso cr on cz.Curso=cr.Curso where cp.CursoProgramadoGrupo='$idcursoprogramado' and cp.trabajador='$trab_id' group by cz.Ambiente,t.NombreCompleto,cp.Semestre,e.Descripcion,F.Descripcion,da.Descripcion,cl.TipoHora,cr.Nombre,cr.NumeroCreditos");
        }else{
            $datos = DB::connection('sqlsrv')->select("select top 1 cz.Ambiente,t.NombreCompleto Docente,cp.Semestre,e.Descripcion Escuela,F.Descripcion Facultad,da.Descripcion Depacad,cl.TipoHora,cr.Nombre curso,cr.NumeroCreditos,max(c.numero_sesion) sesiones from CargaLectivaZet cz inner join CursoProgramado cp on cz.semestre=cp.semestre and cz.curso=cp.curso and cz.curricula=cp.curricula and cz.seccion=cp.seccion and cz.escuela=cp.escuela inner join asistencia.cronogramas c on cp.CursoProgramado=c.CursoProgramado inner join asistencia.clases cl on c.id=cl.cronograma_id inner join Trabajador t on cz.Trabajador=t.Trabajador inner join Escuela e on cz.Escuela=e.Escuela inner join Facultad f on e.Facultad=f.Facultad inner join DepartamentoAcademico da on f.Facultad=da.Facultad inner join Curso cr on cz.Curso=cr.Curso where cp.CursoProgramado='$idcursoprogramado' and cp.trabajador='$trab_id' group by cz.Ambiente,t.NombreCompleto,cp.Semestre,e.Descripcion,F.Descripcion,da.Descripcion,cl.TipoHora,cr.Nombre,cr.NumeroCreditos");
        }
        $datos = collect($datos);
        $datos->map(function($dato){
            $dato->Docente = utf8_encode($dato->Docente);
            $dato->Escuela = utf8_encode($dato->Escuela);
            $dato->tema = utf8_encode($dato->tema);
            $dato->Facultad = utf8_encode($dato->Facultad);
            $dato->Depacad = utf8_encode($dato->Depacad);
            $dato->curso = utf8_encode($dato->curso);
            return $dato;
        });

    	return response()->json($datos);
    }

    public function update(Request $request, $tipo_hora){
        $idcursoprogramado=$request->get('cursop');
        if ($tipo_hora==='P') {
            $a = DB::connection('sqlsrv')->select("select a.alumno,a.estado from asistencia.cronogramas c inner join asistencia.clases cl on c.id=cl.cronograma_id inner join asistencia.asistencias a on cl.id=a.clase_id and c.CursoProgramadoGrupo='$idcursoprogramadoGrupo' order by a.clase_id");
        }else{
            $a = DB::connection('sqlsrv')->select("select a.alumno,a.estado from asistencia.cronogramas c inner join asistencia.clases cl on c.id=cl.cronograma_id inner join asistencia.asistencias a on cl.id=a.clase_id and c.CursoProgramado='$idcursoprogramado' order by a.clase_id");
        }
        return response()->json($a);
    }
}
