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
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.datos_generales', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.datos_generales', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item list-item-sm">
                2.1 Estudio de la demanda ocupacional
                <div class="badge badge-danger">No</div>
            </li>
            <li class="list-group-item list-item-sm">
                2.2 Estudio de la oferta formativa
                <div class="badge badge-danger">No</div>
            </li>
            <li class="list-group-item list-item-sm">
                2.3 Balances oferta y demanda
                <div class="badge badge-danger">No</div>
            </li>
            <li class="list-group-item list-item-sm">
                2.4 Demanda social
                <div class="badge badge-danger">No</div>
            </li>
            <li class="list-group-item list-item-sm">
                2.5 Evaluación de los obj. educa.
                <div class="badge badge-danger">No</div>
            </li>
        </ul>
    </div>
</div>