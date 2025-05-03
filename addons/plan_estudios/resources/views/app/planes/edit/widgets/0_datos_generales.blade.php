<div class="row">
    <div class="col-md-1 text-center">
        @include('plan_estudios::app.planes.edit._numero_modulo', ['numero' => '-', 'porcentaje' => round(($datos->dg0 * 100) / 6)])
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="col-md-12">
                <h5>Generalidades</h5>
                @include('plan_estudios::app.planes.edit._porcentaje_complimiento', ['porcentaje' => round(($datos->dg0 * 100) / 6)])
                <!--p>Datos y conceptos generales del plan de estudios</p-->
            </div>
        </div>
        <div class="row">
            <div class="col-md-8">
                <h6 class="mb-0">{{ $datos->dg0 }}/6 item(s) completado(s)</h6>
            </div>
            <div class="col-md-4">
                <ui-button color="green" v-if="detallado" type="primary" icon="edit"
                           href="{{ route('plan_estudios.plan.datos_generales', [$plan]) }}">Modificar</ui-button>
                <ui-button color="green" v-else type="primary" icon="edit"
                           href="{{ route('plan_estudios.plan.datos_generales', [$plan]) }}">Modificar</ui-button>
            </div>
        </div>
    </div>
    <div class="col-md-5" v-if="detallado">
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center py-2 text-muted">
                Carátula
                <span class="badge bg-secondary rounded-pill">Sí</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2 text-muted">
                Índice
                <span class="badge bg-secondary rounded-pill">Sí</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                Datos generales
                <div>
                    <span class="badge bg-{{ $datos->dg0_1a3 <= 1 ? 'danger' : ($datos->dg0_1a3 <= 2 ? 'warning' : 'success') }} rounded-pill">
                        {{ $datos->dg0_1a3 }}/3
                    </span>
                    <div class="tooltip-container" data-bs-toggle="tooltip" data-bs-placement="top"
                         data-bs-html="true"
                         title="Denominación: {{ $datos->denominacion }} <br>
                         Resoluciones de aprobación: {{ $datos->resolucion_aprobacion }} <br>
                         Resoluciones de consejo: {{ $datos->resoluciones }}">
                        <i class="fa fa-info-circle"></i>
                    </div>

                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                Control de documentos

                <div>
                    @if ($datos->control_documentos == 0)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                    <div class="tooltip-container" data-bs-toggle="tooltip" data-bs-placement="top"
                         title="{{ $datos->control_documentos }}">
                        <i class="fa fa-info-circle"></i>
                    </div>
                </div>

            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                Control de cambios
                <div>
                    @if ($datos->control_cambios == 0)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                    <div class="tooltip-container" data-bs-toggle="tooltip" data-bs-placement="top"
                         title="{{ $datos->control_cambios }}">
                        <i class="fa fa-info-circle"></i>
                    </div>
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                Comisión de Planes de Estudios
                <div>
                    @if ($datos->comisiones_actualizacion == 0)
                        <span class="badge bg-danger rounded-pill"><i class="fa fa-times"></i></span>
                    @else
                        <span class="badge bg-success rounded-pill"><i class="fa fa-check"></i></span>
                    @endif
                    <div class="tooltip-container" data-bs-toggle="tooltip" data-bs-placement="top"
                         title="{{ $datos->comisiones_actualizacion }}">
                        <i class="fa fa-info-circle"></i>
                    </div>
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
