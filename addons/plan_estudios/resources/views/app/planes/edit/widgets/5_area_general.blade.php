<div class="row">
    <div class="col-md-1 text-center">
        @include('plan_estudios::app.planes.edit._numero_modulo', ['numero' => 5, 'porcentaje' => round($datos->dg5*100/1)])
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="col-md-12">
                <h5>Área de formación general</h5>
                @include('plan_estudios::app.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg5*100/1)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 class="mb-0">{{$datos->dg5}}/1 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.area_general', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.area_general', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                5 Mapa de competencias
                <div>
                    @if($datos->areas_formacion == 0)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                    <ui-tooltip position="top-end" animation="shift-away">
                        {{$datos->areas_formacion}}
                    </ui-tooltip>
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