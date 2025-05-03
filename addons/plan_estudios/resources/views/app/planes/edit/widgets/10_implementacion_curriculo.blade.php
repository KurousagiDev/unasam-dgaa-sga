<div class="row">
    <div class="col-md-1 text-center">
        @include('plan_estudios::app.planes.edit._numero_modulo', ['numero' => 10, 'porcentaje' => round($datos->dg10*100/5)])
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="col-md-12">
                <h5>Implementación del currículo</h5>
                @include('plan_estudios::app.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg10*100/5)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 class="mb-0">{{$datos->dg10}}/5 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.implementacion_curriculo', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.implementacion_curriculo', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                10.1 Lineamientos metodológicos de enseñanza y aprendizaje
                <div>
                    @if(!$datos->dg10_1)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                10.2 Vinculación entre la formación profesional, investigación formativa y responsabilidad social
                <div>
                    @if(!$datos->dg10_2)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                10.3 Líneas de investigación
                <div>
                    @if($datos->lineas_investigacion == 0)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                    <ui-tooltip position="top-end" animation="shift-away">
                        {{$datos->lineas_investigacion}}
                    </ui-tooltip>
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                10.4 Prácticas pre profesionales
                <div>
                    @if(!$datos->dg10_4)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2 text-muted">
                10.5 Sistema de evaluación
                <span class="badge bg-secondary rounded-pill">Sí</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                10.6 Implementación de la Certificación progresiva
                <div>
                    @if($datos->certificacion_progresiva == 0)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                    <ui-tooltip position="top-end" animation="shift-away">
                        {{$datos->certificacion_progresiva}}
                    </ui-tooltip>
                </div>
            </li>
        </ul>
    </div>
</div>