<div class="row">
    <div class="col-md-1 text-center">
        @include('plan_estudios::app.planes.edit._numero_modulo', ['numero' => 1, 'porcentaje' => round($datos->dg1*100/4)])
    </div>
    <div class="col-md-5">
        <div class="row">
            <div class="col-md-12">
                <h5>Descripción de la carrera</h5>
                @include('plan_estudios::app.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg1*100/4)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 class="mb-0">{{$datos->dg1}}/4 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.descripcion_carrera', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.descripcion_carrera', [$plan])}}">Modificar</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center py-2 text-muted">
                1.1 Datos generales de la carrera
                <span class="badge bg-secondary rounded-pill">Sí</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                1.2 Bases legales
                <div>
                    @if($datos->bases_legales === 0)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                    <div class="tooltip-container" data-bs-toggle="tooltip" data-bs-placement="top"
                         title="{{$datos->bases_legales}} registradas">
                        <i class="fa fa-info-circle"></i>
                    </div>
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2 text-muted">
                1.3 Misión y visión de la universidad
                <span class="badge bg-secondary rounded-pill">Sí</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                1.4 Misión y visión de la facultad
                <div>
                    <span class="badge bg-{{$datos->dg1_3<1?'danger':($datos->dg1_3<2?'warning':'success')}} rounded-pill">
                        {{$datos->dg1_3}}/2
                    </span>
                    <div class="tooltip-container" data-bs-toggle="tooltip" data-bs-placement="top"
                         data-bs-html="true"
                         title="Misión: {{$datos->mision?'Sí':'No'}} <br> Visión: {{$datos->vision?'Sí':'No'}}">
                        <i class="fa fa-info-circle"></i>
                    </div>
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                1.5 Justificación
                <div>
                    @if(!$datos->justificacion)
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