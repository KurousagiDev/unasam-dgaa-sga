<tr>
    <td>Carátula</td>
    <td class="text-center"><div class="badge badge-success">Sí</div></td>
    <td class="text-center">X</td>
    <td class="text-center"></td>
    <td></td>
</tr>
<tr>
    <td>Índice</td>
    <td class="text-center"><div class="badge badge-success">Sí</div></td>
    <td class="text-center">X</td>
    <td class="text-center"></td>
    <td></td>
</tr>
<tr>
    <td>Datos generales</td>
    <td class="text-center">
        <div class="badge badge-{{$datos->dg0_1a3<=1?'danger':($datos->dg0_1a3<=2?'warning':'success')}}">
            {{$datos->dg0_1a3}}/3
        </div>
        <ui-tooltip position="top-end" animation="shift-away">
            Denominación: {{$datos->denominacion}} <br>
            Resoluciones de aprobación: {{$datos->resolucion_aprobacion}} <br>
            Resoluciones de consejo: {{$datos->resoluciones}}
        </ui-tooltip>
    </td>
    <td class="text-center">X</td>
    <td class="text-center"></td>
    <td></td>
</tr>
<tr>
    <td>Control de documentos</td>
    <td class="text-center">
        @if($datos->control_documentos == 0)
            <div class="badge badge-danger"><i class="fa fa-close"></i></div>
        @else
            <div class="badge badge-success"><i class="fa fa-check"></i></div>
        @endif
    </td>
    <td class="text-center"></td>
    <td class="text-center">X</td>
    <td></td>
</tr>
<tr>
    <td>Control de cambios</td>
    <td class="text-center">
        @if($datos->control_cambios == 0)
            <div class="badge badge-danger"><i class="fa fa-close"></i></div>
        @else
            <div class="badge badge-success"><i class="fa fa-check"></i></div>
        @endif
    </td>
    <td class="text-center"></td>
    <td class="text-center">X</td>
    <td></td>
</tr>
<tr>
    <td>Comisión de Planes de Estudios</td>
    <td class="text-center">
        @if($datos->comisiones_actualizacion == 0)
            <div class="badge badge-danger"><i class="fa fa-close"></i></div>
        @else
            <div class="badge badge-success"><i class="fa fa-check"></i></div>
        @endif
    </td>
    <td class="text-center">X</td>
    <td class="text-center"></td>
    <td></td>
</tr>
<tr class="bg-gray-light">
    <td class="text-right"><h5 class="text-thin mar-no pad-no">Total</h5></td>
    <td class="text-center">{{$datos->dg0_1a6}} de 6</td>
    <td class="text-center">4</td>
    <td class="text-center">2</td>
    <td></td>
</tr>