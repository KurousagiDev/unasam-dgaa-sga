<div class="row">
    <div class="col-xs-12 text-center m-t-40">
        <h1 style="font-size: 45px;">
            <b>UNIVERSIDAD NACIONAL</b><br><br>
            <b>"SANTIAGO ANTÚNEZ DE MAYOLO"</b>
        </h1>
    </div>
</div>
<div class="row">
    <div class="col-xs-12 text-center m-t-80">
        <img src="{{ public_path() .'/images/ESCUDO_OFICIAL_UNASAM.png'}}"
             width="350px" height="425px" alt="Unasam">
    </div>
</div>
<br><br>
<div class="row m-t-40">
    <div class="col-xs-12 text-center">
        <h3 style="font-weight: 300 !important; font-size:35px">
            <b>FACULTAD DE {{$plan->escuela->facultad->nombre}}</b>
        </h3>
    </div>
</div>
<br>
<div class="row">
    <div class="col-xs-12 text-center">
        <h3 style="font-weight: 300 !important; font-size:35px">
            <b>CARRERA PROFESIONAL DE {{$plan->escuela->nombre}}</b>
        </h3>
    </div>
</div>
<br><br>
<div class="row">
    <div class="col-xs-12 text-center">
        <h3>
            <b>GRADO ACADÉMICO: {{$plan->escuela->nombre_grado}}</b>
        </h3>
    </div>
</div>
<br><br>
<div class="row">
    <div class="col-xs-12 text-center" style="padding-top-top: 10px;">
        <h3>
            <b>TÍTULO PROFESIONAL: {{$plan->escuela->nombre_titulo_varon}}</b>
        </h3>
    </div>
</div>
<br><br>
<div class="row">
    <div class="col-xs-12 text-center">
        <h2 style="font-weight: 300 !important; font-size:35px">
            <b>MEJORA CONTINUA DE PLANES DE ESTUDIOS</b>
            <br><br><b>2020</b>
        </h2>
    </div>
</div>
<br>
<div class="row break-after">
    <div class="col-xs-12 text-center">
        <h5 style="font-weight: 300 !important;font-size:35px">
            <b>Huaraz - Perú</b>
        </h5>
    </div>
</div>

<div class="row">
    <div class="col-xs-12 text-center">
        <h3 style="font-weight: 300 !important; font-size:40px;">
            <b>DATOS GENERALES</b>
        </h3>
    </div>
</div>
<br><br>
<div class="row m-t-20">
    <div class="col-xs-12 text-center">
        <h4 style="font-weight: 300 !important;font-size:35px;">
            <b>Nombre de la carrera:</b> <br><br><br>{{$plan->escuela->nombre}}
        </h4>
    </div>
</div>
<br><br>
<div class="row m-t-20">
    <div class="col-xs-12 text-center">
        <h4 style="font-weight: 300 !important; font-size:35px;">
            <b>Grado y título que otorga:</b>
        </h4>
    </div>
</div>
<br><br>
<div class="row m-t-20">
    <div class="col-xs-12 text-center">
        <h4 style="font-weight: 300 !important; font-size:35px;">
            Grado de {{$plan->escuela->nombre_grado}}
        </h4>
        <br>
        <h4 style="font-weight: 300 !important; font-size:35px;">
            Título profesional de {{$plan->escuela->nombre_titulo_varon}}
        </h4>
    </div>
</div>
<br><br><br>
<div class="row m-t-20">
    <div class="col-xs-12 text-center">
        <h4 style="font-weight: 300 !important; font-size:30px;">
            <b>Duración:</b> <br><br>{{$plan->escuela->duracion_semestres}} ciclos académicos
        </h4>
    </div>
</div>
<br><br><br>
<div class="row m-t-20">
    <div class="col-xs-12 text-center">
        <h4 style="font-weight: 300 !important;font-size:35px;">
            <b>Resoluciones de aprobación:</b>
        </h4>
    </div>
</div>
<div class="row  m-t-20 break-after" style="margin-top: 30px">
    <div class="col-xs-1">

    </div>
    <div class="col-xs-11">
        <ul>
            @foreach($plan->resoluciones as $resolucion)
                <li style="font-size: 22px">{{utf8_encode($resolucion->descripcion)}}</li>
            @endforeach
        </ul>
    </div>
</div>


<div class="row">
    <div class="col-xs-12 text-center">
        <table class="table table-bordered table-condensed">
            <thead>
            <tr>
                <th class="text-center">
                    <h4  style="font-size: 30px"><b>Aprobado por Resolución de Consejo de Facultad:</b></h4>
                </th>
            </tr>
            </thead>
        </table>
    </div>
</div>

<div class="row break-after">
    <div class="col-xs-12 text-center">
        <table class="table table-bordered table-condensed" style="font-size: 20px">
            <thead>
            <tr>
                <th class="text-center" colspan="5">
                    <h4  style="font-size: 25px"><b>Control del Documento</b></h4>
                </th>
            </tr>
            </thead>
            <thead>
            <tr>
                <th class="text-center">Denominación</th>
                <th colspan="2" class="text-center">{{$plan->denominacion}}</th>
                <th class="text-center">Código</th>
                <th class="text-center">{{$plan->codigo}}</th>
            </tr>
            <tr>
                <th class="text-center">Acción</th>
                <th class="text-center">Cargo</th>
                <th  width="25%" class="text-center">Nombre</th>
                <th class="text-center">Fecha</th>
                <th class="text-center">Firma y sello</th>
            </tr>
            </thead>
            <tbody>
            @foreach($plan->controldocumentos as $control)
                <tr>
                    <td class="text-center">{{utf8_encode($control->accion)}}</td>
                    <td class="text-center">{{utf8_encode($control->cargo)}}</td>
                    <td class="text-center">{{utf8_encode($control->nombre)}}</td>
                    <td class="text-center">{{$control->fecha}}</td>
                    <td></td>
                </tr>
            @endforeach
            <tr>
                <th class="text-center" colspan="5">
                    <h4 style="font-size: 25px"><b>Control de cambios</b></h4>
                </th>
            </tr>
            <tr>
                <td width="5%" class="text-center"><b>Versión</b></td>
                <td width="20%" class="text-center"><b>Aprobó</b></td>
                <td width="10%" class="text-center"><b>Fecha de Aprobación</b></td>
                <td width="25%" class="text-center"><b>Descripción del cambio</b></td>
                <td width="15%" class="text-center"><b>Instrumento Aprobatorio</b></td>
            </tr>
            @foreach($plan->controlcambios as $cambio)
                <tr>
                    <td class="text-center">{{$cambio->version}}</td>
                    <td class="text-center">{{utf8_encode($cambio->aprobo)}}</td>
                    <td class="text-center">{{$cambio->fecha_aprobacion}}</td>
                    <td class="text-center">{{utf8_encode($cambio->descripcion)}}</td>
                    <td class="text-center">{{utf8_encode($cambio->instrumento)}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

    </div>
</div>
<div class="row">
    <div class="col-xs-12 text-center">
        <h4 style="font-weight: 300 !important; font-size: 35px">
            <b>COMISIÓN DE PLAN DE ESTUDIOS ACTUALIZADO DE LA ESCUELA PROFESIONAL DE
                {{$plan->escuela->nombre}}</b>
        </h4>
        <br>
        <h5 style="font-weight: 300 !important; font-size: 25px">
            Miembros de la Comisión de Plan de Estudios Actualizado de la Escuela Profesional de
            {{$plan->escuela->nombre}} de la Universidad Nacional Santiago Antúnez de Mayolo
        </h5>
    </div>
</div>
<div class="row break-after">
    <div class="col-xs-12 text-center">
        <table class="table table-bordered table-condensed" style="font-size: 20px">
            <thead>
            <tr>
                <th colspan="4" class="text-center"><h4 style="font-size: 25px"><b>Miembros de la comisión</b></h4></th>
            </tr>
            <tr>
                <th width="15%" class="text-center">Cargo</th>
                <th width="25%" class="text-center">Nombre</th>
                <th width="25%" class="text-center">Vinculación</th>
                <th width="15%" class="text-center">Firma</th>
            </tr>
            </thead>
            <tbody>
            @foreach($plan->comisionactualizacion as $comision)
                <tr>
                    <td class="text-center">{{utf8_encode($comision->cargo)}}</td>
                    <td class="text-center">{{utf8_encode($comision->nombre)}}</td>
                    <td class="text-center">{{utf8_encode($comision->vinculacion)}}</td>
                    <td></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>