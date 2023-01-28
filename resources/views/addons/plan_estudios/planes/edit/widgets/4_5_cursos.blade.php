<div class="row">
    <div class="col-md-1 text-center">
        @include('addons.plan_estudios.planes.edit._numero_modulo', ['numero' => '-', 'porcentaje' => round($datos->dgcursos*100/1)])
    </div>
    <div class="col-md-5">
        <div class="row">
            <div class="col-md-12">
                <h5>Lista de cursos</h5>
                @include('addons.plan_estudios.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dgcursos*100/1)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
       <div class="row">
           <div class="col-md-8">
               <h6 style="margin-bottom: 0">{{$datos->dgcursos}}/1 item(s) completado(s) </h6>
           </div>
           <div class="col-md-4">
               <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.cursos', [$plan])}}">Modificar</ui-button>
               <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.cursos', [$plan])}}">Modificar</ui-button>
               <ui-button class="mar-top" color="primary" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.sumillas', [$plan])}}">Sumillas</ui-button>
               <ui-button class="mar-top" color="primary" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.equivalencias', [$plan])}}">Equivalencias</ui-button>

           </div>
       </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item list-item-sm">
                Listado de cursos
                @if($datos->cursos == 0)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
                <ui-tooltip position="top-end" animation="shift-away">
                    {{$datos->cursos}}
                </ui-tooltip>
            </li>
        </ul>
    </div>
</div>