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

        $resultados = DB::connection('sqlsrv_cap')->select("select cod,est,dni,semestre,grupo,seccion,curso from App.students order by est")->get();
        $json = array();

        foreach ($resultados as $row) {
            DB::connection('sqlsrv_cap')->select('exec app.reg_asist ?,?,?,?,?,?', [$row->cod, $row->curso,$tk,$row->semestre,$row->grupo,$row->seccion]);
            $json[] = $row;
        }

        $json = array('student' => $json);
        return json_encode($json, JSON_UNESCAPED_UNICODE);
    }

    public function course(Request $request)
    {
        $tk = $request->get('phone');
        $sql = "select id,course_name,ciclo from App.courses where app= ?";
        $resultados = DB::connection('sqlsrv_cap')->select($sql, [$tk])->get();

        $json = array();

        foreach ($resultados as $row) {
            $json[] = $row;
        }

        $json = array('course' => $json);
        echo json_encode($json, JSON_UNESCAPED_UNICODE);
    }
}
