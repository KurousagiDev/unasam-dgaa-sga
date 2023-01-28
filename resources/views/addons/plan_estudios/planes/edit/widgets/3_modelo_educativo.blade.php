<div class="row">
    <div class="col-md-1 text-center">
        @include('addons.plan_estudios.planes.edit._numero_modulo', ['numero' => 3, 'porcentaje' => round($datos->dg3*100/4)])
    </div>
    <div class="col-md-5">
        <div class="row">
            <div class="col-md-12">
                <h5>Modelo educativo de la universidad</h5>
                @include('addons.plan_estudios.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg3*100/4)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 style="margin-bottom: 0">{{$datos->dg3}}/4 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.modelo_educativo', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.modelo_educativo', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item list-item-sm">
                3.1 Exposición del modelo educativo
                <div class="badge badge-default">Sí</div>
            </li>
            <li class="list-group-item list-item-sm">
                3.2 Fundamentación del modelo educativo
                <div class="badge badge-default">Sí</div>
            </li>
            <li class="list-group-item list-item-sm">
                3.3 Fundamentación de la carrera prof.
                @if($datos->dg3_3)
                    <span class="badge badge-success"><i class="fa fa-check"></i></span>
                @else
                    <span class="badge badge-danger"><i class="fa fa-close"></i></span>
                @endif
            </li>
            <li class="list-group-item list-item-sm">
                3.4 Objetivos educacionales de la formación
                @if($datos->dg3_4 === 0)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
                <ui-tooltip position="top-end" animation="shift-away">
                    {{$datos->dg3_4}} registrados
                </ui-tooltip>
            </li>
            <li class="list-group-item list-item-sm">
                3.5.1 Competencias académicas
                @if($datos->dg3_5_1)
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @else
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @endif
            </li>
            <li class="list-group-item list-item-sm">
                3.5.2 Requisitos de postulación e ingreso
                @if($datos->dg3_5_2)
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @else
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @endif
            </li>
        </ul>
    </div>
</div>