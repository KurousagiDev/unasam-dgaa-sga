<div class="row">
    <div class="col-md-1 text-center">
        @include('plan_estudios.planes.edit._numero_modulo', ['numero' => 5, 'porcentaje' => round($datos->dg3*100/4)])
    </div>
    <div class="col-md-5">
        <div class="row">
            <div class="col-md-12">
                <h5>Área de formación general</h5>
                @include('plan_estudios.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg3*100/4)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 style="margin-bottom: 0">{{$datos->dg3}}/1 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.area_general', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.area_general', [$plan])}}">Modificar</ui-button>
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
                <div class="badge badge-default">Sí</div>
            </li>
        </ul>
    </div>
</div>