<div class="row">
    <div class="col-xs-12 text-center" style="padding-top-top: 10px">
        <h3 style="font-weight: 300 !important; font-size:45px;">
            <b>DATOS GENERALES</b>
        </h3>
    </div>
</div>
<br><br><br>
<div class="row">
    <div class="col-xs-12 text-center" style="padding-top-top: 10px">
        <h4 style="font-weight: 300 !important;font-size:45px;">
            <b>Nombre de la carrera:</b> <br><br><br>{{$escuela->nombre}}
        </h4>
    </div>
</div>
<br><br><br>
<div class="row">
    <div class="col-xs-12 text-center" style="padding-top-top: 10px">
        <h4 style="font-weight: 300 !important; font-size:45px;">
            <b>Grado y título que otorga:</b>
        </h4>
    </div>
</div>
<br><br>
<div class="row">
    <div class="col-xs-12 text-center" style="padding-top-top: 10px">
        <h4 style="font-weight: 300 !important; font-size:45px;">
            Grado de {{$escuela->nombre_grado}}
        </h4>
        <br>
        <h4 style="font-weight: 300 !important; font-size:45px;">
            Título profesional de {{$escuela->nombre_titulo_varon}}
        </h4>
    </div>
</div>
<br><br><br><br>
<div class="row">
    <div class="col-xs-12 text-center" style="padding-top-top: 10px">
        <h4 style="font-weight: 300 !important; font-size:45px;">
            <b>Duración:</b> <br><br>{{$escuela->duracion_semestres}} ciclos académicos
        </h4>
    </div>
</div>
<br><br><br><br>
<div class="row page">
    <div class="col-xs-12 text-center" style="padding-top-top: 10px">
        <h4 style="font-weight: 300 !important;font-size:45px;">
            <b>Resoluciones de aprobación:</b>
            @foreach($plan->resoluciones as $resolucion)
                <br><br>- {{utf8_encode($resolucion->descripcion)}}
            @endforeach
        </h4>
    </div>
</div>