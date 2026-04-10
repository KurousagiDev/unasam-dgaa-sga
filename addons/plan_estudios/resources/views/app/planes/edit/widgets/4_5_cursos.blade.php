<div class="row">
    <div class="col-md-1 text-center">
        @include('plan_estudios::app.planes.edit._numero_modulo', ['numero' => '-', 'porcentaje' => round($datos->dgcursos*100/1)])
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="col-md-12">
                <h5>Lista de cursos</h5>
                @include('plan_estudios::app.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dgcursos*100/1)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 class="mb-0">{{$datos->dgcursos}}/1 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.cursos', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.cursos', [$plan])}}">Modificar</ui-button>
               <ui-button class="mar-top" color="primary" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.sumillas', [$plan])}}">Sumillas</ui-button>
               <ui-button class="mar-top" color="primary" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.equivalencias', [$plan])}}">Equivalencias</ui-button>
               <ui-button class="mar-top" color="primary" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.equivalencias_dobles', [$plan])}}">Equivalencias dobles</ui-button>
           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                Listado de cursos
                <div>
                    @if($datos->cursos == 0)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                    <ui-tooltip position="top-end" animation="shift-away">
                        {{$datos->cursos}}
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