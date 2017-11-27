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
        $sql = "select cod,est,dni from App.students where curso=? and Escuela='01'
                and Semestre='2017-1' and curricula='05' and Grupo='1' and Seccion='1' order by est";

        $resultados = DB::connection('sqlsrv_cap')->select($sql, [$data])->get();
        $json = array();

        foreach ($resultados as $row) {
            DB::connection('sqlsrv_cap')->select('exec app.reg_asist ?,?,?', [$row->cod, $data, $tk]);
            $json[] = $row;
        }

        $json = array('student' => $json);
        return json_encode($json, JSON_UNESCAPED_UNICODE);
    }

    public function course(Request $request)
    {
        $tk = $request->get('phone');
        $sql = "select id,course_name,ciclo from App.courses where apart_acad='51' and app= ? and Semestre='2017-1'";
        $resultados = DB::connection('sqlsrv_cap')->select($sql, [$tk])->get();

        $json = array();

        foreach ($resultados as $row) {
            $json[] = $row;
        }

        $json = array('course' => $json);
        echo json_encode($json, JSON_UNESCAPED_UNICODE);
    }
}
