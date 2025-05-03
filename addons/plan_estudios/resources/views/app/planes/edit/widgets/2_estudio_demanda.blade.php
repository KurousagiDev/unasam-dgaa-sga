<div class="row">
    <div class="col-md-1 text-center">
        @include('plan_estudios::app.planes.edit._numero_modulo', ['numero' => 2, 'porcentaje' => round($datos->dg2*100/5)])
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="col-md-12">
                <h5>Estudio de la demanda social</h5>
                @include('plan_estudios::app.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg2*100/5)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 class="mb-0">{{$datos->dg2}}/5 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.estudio_demanda', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.estudio_demanda', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                2.1 Estudio de la demanda ocupacional
                <div>
                    @if($datos->dg2_1)
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @else
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                2.2 Estudio de la oferta formativa
                <div>
                    @if($datos->dg2_2)
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @else
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                2.3 Balances oferta y demanda
                <div>
                    @if($datos->dg2_3)
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @else
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                2.4 Demanda social
                <div>
                    @if($datos->dg2_4)
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @else
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                2.5 Evaluación de los obj. educa.
                <div>
                    @if($datos->dg2_5)
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @else
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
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