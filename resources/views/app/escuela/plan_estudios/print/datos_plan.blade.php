<div class="row">
    <div class="col-xs-12 text-center">
        <table class="table table-responsive table-bordered table-condensed"
               style="font-size: 50px !important;">
            <thead>
            <tr>
                <th><h4 align="center" style="font-size: 40px"><b>Aprobado por Resolución de Consejo de
                            Facultad: {{$plan->resolucion_aprobacion}}</b></h4></th>
            </tr>
            </thead>
        </table>
    </div>

</div>
<div class="row page">
    <div class="col-xs-12 text-center">
        <table class="table table-bordered table-condensed"
               style="font-size: 35px">
            <thead>
            <tr>
                <th colspan="5"><h4 align="center" style="font-size: 40px"><b>Control del Documento</b></h4></th>
            </tr>
            <tr>
                <th class="text-center">Denominación</th>
                <th colspan="2" class="text-center">{{$plan->denominacion}}</th>
                <th class="text-center">Código</th>
                <th class="text-center">{{$plan->codigo}}</th>
            </tr>
            <tr>
                <th width="15%" class="text-center">Acción</th>
                <th width="20%" class="text-center">Cargo</th>
                <th width="20%" class="text-center">Nombre</th>
                <th width="15%" class="text-center">Fecha</th>
                <th width="15%%" class="text-center">Firma y sello</th>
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
                <td colspan="5" style="height: 8%"><h4 align="center" style="font-size: 40px"><b>Control de
                            cambios</b></h4></td>
            </tr>
            <tr>
                <td width="15%" class="text-center"><b>Versión</b></td>
                <td width="20%" class="text-center"><b>Aprobó</b></td>
                <td width="10%" class="text-center"><b>Fecha de Aprobación</b></td>
                <td width="15%" class="text-center"><b>Descripción del cambio</b></td>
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
    <div class="col-xs-12 text-center" style="padding-top-top: 10px">
        <h4 style="font-weight: 300 !important; font-size: 50px">
            <b>COMISIÓN DE PLAN DE ESTUDIOS ACTUALIZADO DE LA ESCUELA PROFESIONAL DE
                {{$escuela->nombre}}</b>
        </h4>
        <br>
        <h5 style="font-weight: 300 !important; font-size: 50px">
            Miembros de la Comisión de Plan de Estudios Actualizado de la Escuela Profesional de
            {{$escuela->nombre}} de la Universidad Nacional Santiago Antúnez de Mayolo
        </h5>
    </div>
</div>
<br><br>
<div class="row">
    <div class="col-xs-12 text-center">
        <table class="table table-bordered table-condensed"
               style="font-size: 35px">
            <thead>
            <tr>
                <th colspan="4"><h4 align="center" style="font-size: 35px"><b>Miembros de la comisión</b></h4></th>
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