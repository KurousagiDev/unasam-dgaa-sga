<?php
$serverName = "104.196.48.45, 1433"; //serverName\instanceName
$connectionInfo = array( "Database"=>"ITUnasamCapacitacion", "UID"=>"siga", "PWD"=>"sigaunasam","CharacterSet"=>"UTF-8");
$conn = sqlsrv_connect( $serverName, $connectionInfo);

if( $conn === false) {
    echo 'Error de red';
}

?>