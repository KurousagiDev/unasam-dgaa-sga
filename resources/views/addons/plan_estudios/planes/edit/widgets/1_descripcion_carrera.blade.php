<div class="row">
    <div class="col-md-1 text-center">
        @include('addons.plan_estudios.planes.edit._numero_modulo', ['numero' => 1, 'porcentaje' => round($datos->dg1*100/4)])
    </div>
    <div class="col-md-5">
        <div class="row">
            <div class="col-md-12">
                <h5>Descripción de la carrera</h5>
                @include('addons.plan_estudios.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg1*100/4)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 style="margin-bottom: 0">{{$datos->dg1}}/4 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.descripcion_carrera', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.descripcion_carrera', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item list-item-sm text-muted">
                1.1 Datos generales de la carrera
                <div class="badge badge-default">Sí</div>
            </li>
            <li class="list-group-item list-item-sm">
                1.2 Bases legales
                @if($datos->bases_legales === 0)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
                <ui-tooltip position="top-end" animation="shift-away">
                    {{$datos->bases_legales}} registradas
                </ui-tooltip>
            </li>
            <li class="list-group-item list-item-sm text-muted">
                1.3 Misión y visión de la universidad
                <div class="badge badge-default">Sí</div>
            </li>
            <li class="list-group-item list-item-sm">
                1.4 Misión y visión de la facultad
                <div class="badge badge-{{$datos->dg1_3<1?'danger':($datos->dg1_3<2?'warning':'success')}}">
                    {{$datos->dg1_3}}/2
                </div>
                <ui-tooltip position="top-end" animation="shift-away">
                    Misión: {{$datos->mision?'Sí':'No'}} <br>
                    Visión: {{$datos->vision?'Sí':'No'}}
                </ui-tooltip>
            </li>
            <li class="list-group-item list-item-sm">
                1.5 Justificación
                @if(!$datos->justificacion)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
            </li>
        </ul>
    </div>
</div>