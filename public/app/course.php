<?php
require "conn.php";
$tk=$_GET['phone'];
$sql = "select id,course_name,ciclo from App.courses where apart_acad='51' and app='$tk' and Semestre='2017-1'";

$json = array();

if ($conn){
    if(($result = sqlsrv_query($conn,$sql)) !== false){
        while($row = sqlsrv_fetch_object( $result )) {
              $json[]=$row;
        }
    }
}else{
    die(print_r(sqlsrv_errors(), true));
}
sqlsrv_close($conn);
$json = array ('course' => $json);
echo json_encode($json, JSON_UNESCAPED_UNICODE);

?>