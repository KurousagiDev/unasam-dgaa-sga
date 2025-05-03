<div class="row">
    <div class="col-md-1 text-center">
        @include('plan_estudios::app.planes.edit._numero_modulo', ['numero' => 3, 'porcentaje' => round($datos->dg3*100/4)])
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="col-md-12">
                <h5>Modelo educativo de la universidad</h5>
                @include('plan_estudios::app.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg3*100/4)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 class="mb-0">{{$datos->dg3}}/4 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.modelo_educativo', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.modelo_educativo', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center py-2 text-muted">
                3.1 Exposición del modelo educativo
                <span class="badge bg-secondary rounded-pill">Sí</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2 text-muted">
                3.2 Fundamentación del modelo educativo
                <span class="badge bg-secondary rounded-pill">Sí</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                3.3 Fundamentación de la carrera prof.
                <div>
                    @if($datos->dg3_3)
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @else
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                3.4 Objetivos educacionales de la formación
                <div>
                    @if($datos->dg3_4 === 0)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                    <ui-tooltip position="top-end" animation="shift-away">
                        {{$datos->dg3_4}} registrados
                    </ui-tooltip>
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                3.5.1 Competencias académicas
                <div>
                    @if($datos->dg3_5_1)
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @else
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                3.5.2 Requisitos de postulación e ingreso
                <div>
                    @if($datos->dg3_5_2)
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @else
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @endif
                </div>
            </li>
        </ul>
    </div>
</div>