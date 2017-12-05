<?php

namespace App\Http\Controllers\Web\Asistencia;

use Illuminate\Http\Request;
use DB;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class AsistenciaController extends Controller
{
    public function client(Request $request)
    {
        $data = $request->get('p');
        $tk = $request->get('tk');
        $sql = "";

        $resultados = DB::connection('sqlsrv')
            ->select("select cod,est,dni,semestre,grupo,seccion,curso from asistencia.students where app = ? order by est", [$tk]);
        $json = array();

        foreach ($resultados as $row) {
            DB::connection('sqlsrv')->select('exec asistencia.reg_asist ?,?,?,?,?,?', [$row->cod, $row->curso, $tk, $row->semestre, $row->grupo, $row->seccion]);
            $row->est = utf8_encode($row->est);
            $json[] = $row;
        }

        $json = array('student' => $json);
        return json_encode($json, JSON_UNESCAPED_UNICODE);
    }

    public function course(Request $request)
    {
        $tk = $request->get('phone');
        $sql = "select id,course_name,ciclo from asistencia.courses where app= ?";
        $resultados = DB::connection('sqlsrv')->select($sql, [$tk]);

        $json = array();

        foreach ($resultados as $row) {
            $row->course_name = utf8_encode($row->course_name);
            $json[] = $row;
        }

        $json = array('course' => $json);
        return json_encode($json, JSON_UNESCAPED_UNICODE);
    }

    public function start_session(Request $request)
    {
        $uname = $request->get("user_name");
        $upass = $request->get("password");
        $tk = $request->get("phone");
        if ($uname === ""):
            return "Debe de ingresar el Usuario";
        elseif ($upass === ""):
            return "Debe de ingresar el Password";
        else:
            $sql = "select Trabajador from Trabajador where Dni=? and password=? and Activo='1'";
            $resultados = DB::connection('sqlsrv')->select($sql, [$uname, $upass]);

            if ($resultados) {
                $sql = "exec asistencia.make_config ?,?,?";
                if (DB::connection('sqlsrv')->insert($sql, [$uname, $upass, $tk])) {
                    return "Sincronizada Correctamente";
                }
            }
        endif;
    }

    public function unasist(Request $request)
    {
        $std = $request->get('std');
        $sql = "update asistencia.asistance set status='0' where alumno=? AND day_asist =  (SELECT MAX(day_asist) FROM asistencia.asistance where alumno=?)";

        if (DB::connection('sqlsrv')->update($sql, [$std, $std])) {
            return "Registrado Inasistente";
        }
    }
}
