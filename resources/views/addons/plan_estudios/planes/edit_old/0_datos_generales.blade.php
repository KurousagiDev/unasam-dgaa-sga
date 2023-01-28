<div class="row">
    <div class="col-md-1 text-center">
        @include('addons.plan_estudios.planes.edit._numero_modulo', ['numero' => '-', 'porcentaje' => round($datos->dg0*100/6)])
    </div>
    <div class="col-md-5">
        <div class="row">
            <div class="col-md-12">
                <h5>Generalidades</h5>
                @include('addons.plan_estudios.planes.edit._porcentaje_complimiento', ['porcentaje' => round($datos->dg0*100/6)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
        <div class="row">
            <div class="col-md-8">
                <h6 style="margin-bottom: 0">{{$datos->dg0}}/6 item(s) completado(s)</h6>
            </div>
            <div class="col-md-4">
                <ui-button color="green" v-if="detallado" type="primary" icon="edit" href="{{route('plan_estudios.plan.datos_generales', [$plan])}}">Modificar</ui-button>
                <ui-button color="green" v-else type="primary" icon="edit" href="{{route('plan_estudios.plan.datos_generales', [$plan])}}">Modificar</ui-button>
            </div>
        </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item list-item-sm text-muted">
                Carátula
                <div class="badge badge-default">Sí</div>
            </li>
            <li class="list-group-item list-item-sm text-muted">
                Índice
                <div class="badge badge-default">Sí</div>
            </li>
            <li class="list-group-item list-item-sm">
                Datos generales
                <div class="badge badge-{{$datos->dg0_1a3<=1?'danger':($datos->dg0_1a3<=2?'warning':'success')}}">
                    {{$datos->dg0_1a3}}/3
                </div>
                <ui-tooltip position="top-end" animation="shift-away">
                    Denominación: {{$datos->denominacion}} <br>
                    Resoluciones de aprobación: {{$datos->resolucion_aprobacion}} <br>
                    Resoluciones de consejo: {{$datos->resoluciones}}
                </ui-tooltip>
            </li>
            <li class="list-group-item list-item-sm">
                Control de documentos
                @if($datos->control_documentos == 0)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
                <ui-tooltip position="top-end" animation="shift-away">
                   {{$datos->control_documentos}}
                </ui-tooltip>
            </li>
            <li class="list-group-item list-item-sm">
                Control de cambios
                @if($datos->control_cambios == 0)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
                <ui-tooltip position="top-end" animation="shift-away">
                    {{$datos->control_cambios}}
                </ui-tooltip>
            </li>
            <li class="list-group-item list-item-sm">
                Comisión de Planes de Estudios
                @if($datos->comisiones_actualizacion == 0)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
                <ui-tooltip position="top-end" animation="shift-away">
                    {{$datos->comisiones_actualizacion}}
                </ui-tooltip>
            </li>
        </ul>
    </div>
</div>