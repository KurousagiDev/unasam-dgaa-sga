<div class="row">
    <div class="col-md-1 text-center">
        @include('addons.plan_estudios.planes.edit._numero_modulo', ['numero' => 4, 'porcentaje' => round($datos->dg4*100/1)])
    </div>
    <div class="col-md-5">
        <div class="row">
            <div class="col-md-12">
                <h5>Perfil de egreso</h5>
                @include('addons.plan_estudios.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg4*100/1)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 style="margin-bottom: 0">{{$datos->dg4}}/1 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.perfil_egreso', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.perfil_egreso', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item list-item-sm">
                4.1 Competencias genéricas
                <div class="badge badge-default">Sí</div>
            </li>
            <li class="list-group-item list-item-sm">
                4.2 Competencias específicas
                @if($datos->competencias_especificas == 0)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
                <ui-tooltip position="top-end" animation="shift-away">
                    {{$datos->competencias_especificas}}
                </ui-tooltip>
            </li>
        </ul>
    </div>
</div>