<?php
require "conn.php";
$data = $_GET['p'];
$tk = $_GET['tk'];
$sql = "select cod,est,dni from App.students where curso='$data' and Escuela='01' and Semestre='2017-1' and curricula='05' and Grupo='1' and Seccion='1' order by est";

$json = array();

if ($conn){
    if(($result = sqlsrv_query($conn,$sql)) !== false){
        while($row = sqlsrv_fetch_object( $result )) {
            sqlsrv_query($conn, "exec app.reg_asist '$row->cod', '$data', '$tk'");
            $json[]=$row;
        }
    }
}
sqlsrv_close($conn);
$json = array ('student' => $json);
echo json_encode($json, JSON_UNESCAPED_UNICODE);
?>