<div class="row">
    <div class="col-md-1 text-center">
        @include('plan_estudios::app.planes.edit._numero_modulo', ['numero' => 12, 'porcentaje' => round($datos->dg12*100/4)])
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="col-md-12">
                <h5>Recursos</h5>
                @include('plan_estudios::app.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg12*100/4)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 class="mb-0">{{$datos->dg12}}/4 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.recursos', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.recursos', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                12.1.1 Personal directivo
                <div>
                    @if(!$datos->dg12_1_1)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                12.1.2 Plana docente
                <div>
                    @if(!$datos->dg12_1_2)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                12.2 Infraestructura
                <div>
                    @if(!$datos->dg12_2)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                12.6 Medios y recursos didácticos
                <div>
                    @if(!$datos->dg12_6)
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