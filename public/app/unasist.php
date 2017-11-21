<?php
require "conn.php";
$std=$_POST['std'];
$sql = "update App.asistance set status='0' where alumno='$std'";

if ($conn){
    if(($result = sqlsrv_query($conn,$sql)) !== false){
    	echo "Registrado Inasistente";
    }
}
?>