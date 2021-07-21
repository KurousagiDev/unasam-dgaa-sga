<div class="row">
    <div class="col-md-1 text-center">
        @include('addons.plan_estudios.planes.edit._numero_modulo', ['numero' => 11, 'porcentaje' => round($datos->dg11*100/4)])
    </div>
    <div class="col-md-5">
        <div class="row">
            <div class="col-md-12">
                <h5>Graduación y titulación</h5>
                @include('addons.plan_estudios.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg11*100/4)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 style="margin-bottom: 0">{{$datos->dg11}}/4 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.graduacion', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.graduacion', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item list-item-sm">
                11.1 Evaluación de fin de carrera
                @if(!$datos->dg11_1)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
            </li>
            <li class="list-group-item list-item-sm">
                11.2 Requisitos de egreso
                @if(!$datos->dg11_2)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
            </li>
            <li class="list-group-item list-item-sm">
                11.3 Requisitos para obtener el grado de bachiller
                @if(!$datos->dg11_3)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
            </li>
            <li class="list-group-item list-item-sm">
                11.4 Requisitos para la titulación
                @if(!$datos->dg11_4)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
            </li>
        </ul>
    </div>
</div>