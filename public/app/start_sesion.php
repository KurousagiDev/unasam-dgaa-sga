<?php 
require "conn.php";
$uname = $_POST["user_name"];
$upass = $_POST["password"];
$tk = $_POST["phone"];
if($uname===""):
	echo "Debe de ingresar el Usuario";
elseif($upass===""):
	echo "Debe de ingresar el Password";
else:
$sql = "select Trabajador from Trabajador where Dni='$uname' and password='$upass' and Activo='1'";

if ($conn){
    if(($result = sqlsrv_query($conn,$sql)) !== false){
    	$sql = "exec app.make_config '$uname', '$upass', '$tk'";
    	if(($result = sqlsrv_query($conn,$sql)) !== false){
        	sqlsrv_query($conn, $sql);
        	echo "Sincronizada Correctamente";
    	}
    } else {
    	echo "Error en el Usuario o en el Password";
    }
}

endif;
?>