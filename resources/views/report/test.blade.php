<!DOCTYPE html>
<html>
<head>
    <title>Titulo</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/skeleton/normalize.css">
    <style>

    </style>
</head>
<body>
<div class="container-fluid" style="font-size: 10px; font-family: Helvetica">
    <div  class="row">
        <div class="col-xs-4">
            <img src="images/unasam-logo-sm.png" alt="UNASAM" width="50px" height="50px ">
        </div>
        <div class="col-xs-4 pull-right">
            <h6 class="text-center" style="font-family: Helvetica; font-size: 9px">UNIVERSIDAD NACIONAL DE ANCASH<br>
                "SANTIAGO ANTÚNEZ DE MAYOLO"</h6>
        </div>
        <br><br><br><br><br>
    </div>
    <div class="row">
        <div>
            {{$ficha->nombres}}
        </div>
    </div>
</div>


</body>
</html>
