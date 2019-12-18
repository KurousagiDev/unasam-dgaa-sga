<tr>
    <td><h5>1. Descripción de la carrera</h5></td>
    <td colspan="4"></td>
</tr>
<tr>
    <td class="p-l-20"><b>1.1 </b>Datos generales de la carrera</td>
    <td class="text-center"><div class="badge badge-success">Sí</div></td>
    <td class="text-center">X</td>
    <td class="text-center"></td>
    <td></td>
</tr>
<tr>
    <td class="p-l-20"><b>1.2 </b>Bases legales</td>
    <td class="text-center">
        @if($datos->bases_legales === 0)
            <div class="badge badge-danger"><i class="fa fa-close"></i></div>
        @else
            <div class="badge badge-success"><i class="fa fa-check"></i></div>
        @endif
        <ui-tooltip position="top-end" animation="shift-away">
            {{$datos->bases_legales}} registradas
        </ui-tooltip>
    </td>
    <td class="text-center">X</td>
    <td class="text-center"></td>
    <td></td>
</tr>
<tr>
    <td class="p-l-20"><b>1.3 </b>Misión y visión de la universidad</td>
    <td class="text-center">
        <div class="badge badge-{{$datos->dg1_3<1?'danger':($datos->dg1_3<2?'warning':'success')}}">
            {{$datos->dg1_3}}/2
        </div>
        <ui-tooltip position="top-end" animation="shift-away">
            Misión: {{$datos->mision?'Sí':'No'}} <br>
            Visión: {{$datos->vision?'Sí':'No'}}
        </ui-tooltip>
    </td>
    <td class="text-center">X</td>
    <td class="text-center"></td>
    <td></td>
</tr>
<tr>
    <td class="p-l-20"><b>1.4 </b>Misión y visión de la facultad</td>
    <td class="text-center">
        <div class="badge badge-{{$datos->dg1_3<1?'danger':($datos->dg1_3<2?'warning':'success')}}">
            {{$datos->dg1_3}}/2
        </div>
        <ui-tooltip position="top-end" animation="shift-away">
            Misión: {{$datos->mision?'Sí':'No'}} <br>
            Visión: {{$datos->vision?'Sí':'No'}}
        </ui-tooltip>
    </td>
    <td class="text-center">X</td>
    <td class="text-center"></td>
    <td></td>
</tr>
<tr>
    <td class="p-l-20"><b>1.5 </b>Justificación de la implementación del Plan de Estudios con enfoque por competencias</td>
    <td class="text-center">
        @if(!$datos->justificacion)
            <div class="badge badge-danger"><i class="fa fa-close"></i></div>
        @else
            <div class="badge badge-success"><i class="fa fa-check"></i></div>
        @endif
    </td>
    <td class="text-center">X</td>
    <td class="text-center"></td>
    <td>
        Adecuar la redacción en términos de mejora continua de planes de estudios
    </td>
</tr>
<tr class="bg-gray-light">
    <td class="text-right"><h5 class="text-thin mar-no pad-no">Total</h5></td>
    <td class="text-center">5 de 5</td>
    <td class="text-center">5</td>
    <td class="text-center">0</td>
    <td>1 observación</td>
</tr>