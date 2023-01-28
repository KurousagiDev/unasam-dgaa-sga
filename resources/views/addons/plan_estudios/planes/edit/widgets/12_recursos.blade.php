<div class="row">
    <div class="col-md-1 text-center">
        @include('addons.plan_estudios.planes.edit._numero_modulo', ['numero' => 12, 'porcentaje' => round($datos->dg12*100/4)])
    </div>
    <div class="col-md-5">
        <div class="row">
            <div class="col-md-12">
                <h5>Recursos</h5>
                @include('addons.plan_estudios.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg12*100/4)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 style="margin-bottom: 0">{{$datos->dg12}}/4 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.recursos', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.recursos', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item list-item-sm">
                12.1.1 Personal directivo
                @if(!$datos->dg12_1_1)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
            </li>
            <li class="list-group-item list-item-sm">
                12.1.2 Plana docente
                @if(!$datos->dg12_1_2)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
            </li>
            <li class="list-group-item list-item-sm">
                12.2 Infraestructura
                @if(!$datos->dg12_2)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
            </li>
            <li class="list-group-item list-item-sm">
                12.6 Medios y recursos didácticos
                @if(!$datos->dg12_6)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
            </li>
        </ul>
    </div>
</div>