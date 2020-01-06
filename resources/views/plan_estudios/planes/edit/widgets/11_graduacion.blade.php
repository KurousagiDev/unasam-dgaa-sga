<div class="row">
    <div class="col-md-1 text-center">
        @include('plan_estudios.planes.edit._numero_modulo', ['numero' => 11, 'porcentaje' => round($datos->dg11*100/4)])
    </div>
    <div class="col-md-5">
        <div class="row">
            <div class="col-md-12">
                <h5>Graduación y titulación</h5>
                @include('plan_estudios.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg11*100/4)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 style="margin-bottom: 0">{{$datos->dg11}}/1 item(s) completado(s) </h6>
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
                <div class="badge badge-default">Sí</div>
            </li>
            <li class="list-group-item list-item-sm">
                11.2 Requisitos de egreso
                <div class="badge badge-default">Sí</div>
            </li>
            <li class="list-group-item list-item-sm">
                11.3 Requisitos para obtener el grado de bachiller
                <div class="badge badge-default">Sí</div>
            </li>
            <li class="list-group-item list-item-sm">
                11.4 Requisitos para la titulación
                <div class="badge badge-default">Sí</div>
            </li>

            <li class="list-group-item list-item-sm">
                10.6. Implementación de la Certificación progresiva
                <div class="badge badge-default">Sí</div>
            </li>
        </ul>
    </div>
</div>