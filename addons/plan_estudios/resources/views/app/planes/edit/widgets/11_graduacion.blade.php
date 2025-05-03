<div class="row">
    <div class="col-md-1 text-center">
        @include('plan_estudios::app.planes.edit._numero_modulo', ['numero' => 11, 'porcentaje' => round($datos->dg11*100/4)])
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="col-md-12">
                <h5>Graduación y titulación</h5>
                @include('plan_estudios::app.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg11*100/4)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 class="mb-0">{{$datos->dg11}}/4 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.graduacion', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.graduacion', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                11.1 Evaluación de fin de carrera
                <div>
                    @if(!$datos->dg11_1)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                11.2 Requisitos de egreso
                <div>
                    @if(!$datos->dg11_2)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                11.3 Requisitos para obtener el grado de bachiller
                <div>
                    @if(!$datos->dg11_3)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                11.4 Requisitos para la titulación
                <div>
                    @if(!$datos->dg11_4)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                </div>
            </li>
        </ul>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>