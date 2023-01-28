<div class="row">
    <div class="col-md-1 text-center">
        @include('addons.plan_estudios.planes.edit._numero_modulo', ['numero' => 2, 'porcentaje' => round($datos->dg2*100/5)])
    </div>
    <div class="col-md-5">
        <div class="row">
            <div class="col-md-12">
                <h5>Estudio de la demanda social</h5>
                @include('addons.plan_estudios.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg2*100/5)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 style="margin-bottom: 0">{{$datos->dg2}}/5 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.estudio_demanda', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.estudio_demanda', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item list-item-sm">
                2.1 Estudio de la demanda ocupacional
                @if($datos->dg2_1)
                    <span class="badge badge-success"><i class="fa fa-check"></i></span>
                @else
                    <span class="badge badge-danger"><i class="fa fa-close"></i></span>
                @endif
            </li>
            <li class="list-group-item list-item-sm">
                2.2 Estudio de la oferta formativa
                @if($datos->dg2_2)
                    <span class="badge badge-success"><i class="fa fa-check"></i></span>
                @else
                    <span class="badge badge-danger"><i class="fa fa-close"></i></span>
                @endif
            </li>
            <li class="list-group-item list-item-sm">
                2.3 Balances oferta y demanda
                @if($datos->dg2_3)
                    <span class="badge badge-success"><i class="fa fa-check"></i></span>
                @else
                    <span class="badge badge-danger"><i class="fa fa-close"></i></span>
                @endif
            </li>
            <li class="list-group-item list-item-sm">
                2.4 Demanda social
                @if($datos->dg2_4)
                    <span class="badge badge-success"><i class="fa fa-check"></i></span>
                @else
                    <span class="badge badge-danger"><i class="fa fa-close"></i></span>
                @endif
            </li>
            <li class="list-group-item list-item-sm">
                2.5 Evaluación de los obj. educa.
                @if($datos->dg2_5)
                    <span class="badge badge-success"><i class="fa fa-check"></i></span>
                @else
                    <span class="badge badge-danger"><i class="fa fa-close"></i></span>
                @endif
            </li>
        </ul>
    </div>
</div>