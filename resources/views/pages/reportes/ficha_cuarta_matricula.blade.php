<!DOCTYPE html>
<html>
<head>
    {{-- <link href="css/bootstrap.min.css" rel="stylesheet"> --}}
    <title>{{$alumno->NombreCompleto . ' - Ficha de cuarta matrícula'}}</title>
    <style>
        <?php include(public_path() . '/css/main.css');?>
        <?php include(public_path() . '/css/bootstrap.css');?>
    </style>
    <style>
        @media print {
            table {
                page-break-after: auto
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto
            }

            th {
                page-break-inside: avoid;
                page-break-after: auto
            }

            td {
                page-break-inside: avoid;
                page-break-after: auto
            }

            thead {
                display: table-header-group
            }

            tfoot {
                display: table-footer-group
            }
        }
    </style>
</head>
<body style="font-size: 8px">
<div class="container" style="color: #0a0b0e">
    <div class="row">
        <div class="col-xs-12">
            <h5 class="text-center">
                <img src="{{ public_path() .'/images/unasam-logo-sm.jpg'}}" width="50px" height="50px" alt="Unasam"
                     style="float: left;">
                UNIVERSIDAD NACIONAL "SANTIAGO ANTÚNEZ DE MAYOLO" <br>
                Una Nueva Universidad Para el Desarrollo
                <br>
                <b>Vicerrectorado Académico</b>
                <br>
            </h5>
        </div>
    </div>
    <div class="row">
        <h3 class="text-center">Ficha de datos de cuarta matrícula del alumno</h3>
    </div>
    <div class="row" style="font-size: 9px">
        <div class="col-xs-8">
            <p><span class="text-bold">Usuario: </span>{{user()->NombreCompleto}}</p>
        </div>
        <div class="col-xs-4  pull-right">
            <p class="text-right"><span class="text-bold">Fecha: </span>{{Carbon::now()}}</p>
        </div>
    </div>
    <hr>
    <div class="row">
        <h4>DATOS GENERALES</h4>
    </div>
    <div class="row">
        <div class="col-xs-4">
            <p><span class="text-bold">Apellidos y nombres: </span>{{$alumno->NombreCompleto}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Email: </span>{{$alumno->Email}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Celular: </span>{{$alumno->Celular}} - {{$alumno->Telefono}} </p>
        </div>
    </div>
    <div class="row">
        <h4>DATOS DE MATRÍCULA</h4>
    </div>
    <div class="row">
        <div class="col-xs-3">
            <p><span class="text-bold">Primera Matrícula: </span>{{$semestres->minimo}}</p>
        </div>
        <div class="col-xs-3">
            <p><span class="text-bold">Última Matrícula: </span>{{$semestres->maximo}}</p>
        </div>
        <div class="col-xs-3">
            <p><span class="text-bold">Total de Semestres: </span>{{$semestres->total_semestres}}</p>
        </div>
        <div class="col-xs-3">
            <p><span class="text-bold">Total de Años: </span>{{$semestres->total_anios}}</p>
        </div>
    </div>
</div>
</body>
</html>
