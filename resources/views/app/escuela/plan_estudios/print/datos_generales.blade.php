<div class="row">
    <div class="col-xs-12 text-center" style="padding-top-top: 10px">
        <h3 style="font-weight: 300 !important; font-size:40px;">
            <b>DATOS GENERALES</b>
        </h3>
    </div>
</div>
<br><br>
<div class="row">
    <div class="col-xs-12 text-center" style="padding-top-top: 10px">
        <h4 style="font-weight: 300 !important;font-size:45px;">
            <b>Nombre de la carrera:</b> <br><br><br>{{$escuela->nombre}}
        </h4>
    </div>
</div>
<br><br>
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
<br><br><br>
<div class="row">
    <div class="col-xs-12 text-center" style="padding-top-top: 10px">
        <h4 style="font-weight: 300 !important; font-size:45px;">
            <b>Duración:</b> <br><br>{{$escuela->duracion_semestres}} ciclos académicos
        </h4>
    </div>
</div>
<br><br><br>
<div class="row">
    <div class="col-xs-12 text-center" style="padding-top-top: 10px">
        <h4 style="font-weight: 300 !important;font-size:45px;">
            <b>Resoluciones de aprobación:</b>
        </h4>
    </div>
</div>
<div class="row break-after" style="margin-top: 10px">
    <div class="col-xs-1">
        
    </div>
    <div class="col-xs-11">
        <ul>
            @foreach($plan->resoluciones as $resolucion)
                <li>{{utf8_encode($resolucion->descripcion)}}</li>
            @endforeach
        </ul>
    </div>
</div>