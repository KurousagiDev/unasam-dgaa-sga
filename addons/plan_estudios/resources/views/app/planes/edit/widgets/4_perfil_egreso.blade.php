<div class="row">
    <div class="col-md-1 text-center">
        @include('plan_estudios::app.planes.edit._numero_modulo', ['numero' => 4, 'porcentaje' => round($datos->dg4*100/1)])
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="col-md-12">
                <h5>Perfil de egreso</h5>
                @include('plan_estudios::app.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg4*100/1)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 class="mb-0">{{$datos->dg4}}/1 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.perfil_egreso', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.perfil_egreso', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center py-2 text-muted">
                4.1 Competencias genéricas
                <span class="badge bg-secondary rounded-pill">Sí</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                4.2 Competencias específicas
                <div>
                    @if($datos->competencias_especificas == 0)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                    <ui-tooltip position="top-end" animation="shift-away">
                        {{$datos->competencias_especificas}}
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