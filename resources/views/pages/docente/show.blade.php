<!DOCTYPE html>
<html>
<head>
    {{-- <link href="css/bootstrap.min.css" rel="stylesheet"> --}}
    <title>{{$docente->nombre_completo() . ' - Ficha de datos'}}</title>
    <style>
        <?php include(public_path() . '/css/main.css');?>
        <?php include(public_path() . '/css/bootstrap.css');?>
    </style>
</head>
<body>
<div class="container" style="color: #0a0b0e">
    <div class="row">
        <div class="col-xs-4">
            <img src="{{ public_path() .'/images/unasam-logo-sm.jpg'}}" width="50px" height="50px" alt="Unasam">
        </div>
        <div class="col-xs-4 pull-right">
            <h6 class="text-center">UNIVERSIDAD NACIONAL DE ANCASH<br> "SANTIAGO ANTÚNEZ DE MAYOLO"</h6>
        </div>
    </div>
    <div class="row">
        <h1 class="text-center">Ficha de datos docente</h1>
    </div>
    <div class="row" style="font-size: 9px">
        <div class="col-xs-4">
            <p>
                <span class="text-bold">Usuario: </span>{{user()->NombreCompleto?user()->NombreCompleto:(user()->username?user()->username:'No definido')}}
            </p>
        </div>
        <div class="col-xs-4  pull-right">
            <p class="text-right"><span class="text-bold">Fecha: </span>{{Carbon::now()}}</p>
        </div>
    </div>
    <hr>
    <div class="row">
        <h4>
            <ins>Datos generales</ins>
        </h4>
    </div>
    <div class="row">
        <div class="col-xs-4">
            <p><span class="text-bold">Apellido paterno: </span>{{$docente->apellido_paterno}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Apellido materno: </span>{{$docente->apellido_materno}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Nombres: </span>{{$docente->nombres}}</p>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-4">
            <p><span class="text-bold">Fecha de nacimiento: </span>{{$docente->fecha_nacimiento}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Dni: </span>{{$docente->dni}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Nacionalidad: </span>{{$docente->nacionalidad}}</p>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-4">
            {{--<p><span class="text-bold">Estado civil: </span>{{$docente->estado_civil}}</p>--}}
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Email: </span>{{$docente->email}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Telefono: </span>{{$docente->telefono}} <br> <span
                        class="text-bold">Celular: </span>{{$docente->celular}}</p>
        </div>
    </div>
    <div class="row">
        <h4>
            <ins>Información de la UNASAM</ins>
        </h4>
    </div>
    <div class="row">
        <div class="col-xs-4">
            <p><span class="text-bold">Fecha de ingreso a la UNASAM: </span>{{$docente->fecha_ingreso_unasam}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Num resolucion ingreso: </span>{{$docente->num_resolucion_ingreso}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Fecha resolucion ingreso: </span>{{$docente->fecha_resolucion_ingreso}}</p>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-4">
            <p><span class="text-bold">Dedicación: </span>{{$docente->dedicacion}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Categoría: </span>{{$docente->categoria}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Ejerce la docencia en: </span><br>
                {{$docente->docencia_pregrado?'Pregrado':''}}<br>
                {{$docente->docencia_postgrado_maestria?'Postgrado - Maestria':''}}<br>
                {{$docente->docencia_postgrado_doctorado?'Postgrado - Doctorado':''}}
            </p>
        </div>
    </div>
    <div class="row">
        <h4>
            <ins>Grados y Títulos</ins>
        </h4>
    </div>
    <div class="row">
        <div class="col-xs-4">
            <p><span class="text-bold">Bachiller en: </span>{{$docente->bachiller}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Título profesional: </span>{{$docente->titulo_profesional}}</p>
        </div>
        <div class="col-xs-4">
            <p><span class="text-bold">Universidad que le otorgó: </span>{{$docente->universidad_titulo}}</p>
        </div>
    </div>
    <div class="row">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Nivel</th>
                <th>Graduado</th>
                <th>Título</th>
                <th>Mención</th>
                <th>Universidad</th>
                <th>País</th>
                <th>Año</th>
            </tr>
            </thead>
            <tbody>
            @foreach($docente->titulos as $titulo)
                <tr>
                    <td>{{$titulo->nivel}}</td>
                    <td>{{$titulo->graduado?'Sí':'No'}}</td>
                    <td>{{$titulo->titulo}}</td>
                    <td>{{$titulo->mencion}}</td>
                    <td>{{$titulo->universidad_titulo}}</td>
                    <td>{{$titulo->pais_titulo}}</td>
                    <td>{{$titulo->anio_graduacion}}</td>
                </tr>
            </tbody>
            @endforeach
        </table>
    </div>
</div>

</body>
</html>
