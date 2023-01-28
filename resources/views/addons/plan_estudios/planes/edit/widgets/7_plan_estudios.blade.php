<div class="row">
    <div class="col-md-1 text-center">
        @include('addons.plan_estudios.planes.edit._numero_modulo', ['numero' => 7, 'porcentaje' => round($datos->dg7*100/1)])
    </div>
    <div class="col-md-5">
        <div class="row">
            <div class="col-md-12">
                <h5>Plan de estudios</h5>
                @include('addons.plan_estudios.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg7*100/1)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 style="margin-bottom: 0">{{$datos->dg7}}/1 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.plan_estudios', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.plan_estudios', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item list-item-sm">
                Distribución de asignaturas según áreas formativas
                @if($datos->dg7)
                    <span class="badge badge-success"><i class="fa fa-check"></i></span>
                @else
                    <span class="badge badge-danger"><i class="fa fa-close"></i></span>
                @endif
            </li>
        </ul>
    </div>
</div>