<div class="row">
    <div class="col-md-1 text-center">
        @include('addons.plan_estudios.planes.show_old._numero_modulo', ['numero' => 6, 'porcentaje' => round($datos->dg1a12*100/12)])
    </div>
    <div class="col-md-5">
        <div class="row">
            <div class="col-md-12">
                <h5>Perfil docente, implementación del currículo</h5>
                @include('addons.plan_estudios.planes.show_old._porcentaje_complimiento', ['porcentaje' => round($datos->dg1a12*100/12)])
                <p></p>
            </div>
        </div>
        <div class="col-md-12 text-center">
            <ui-button color="accent" type="secondary" icon="edit" size="large" href="{{route('plan_estudios.plan.perfil_docente', [$plan])}}">Modificar</ui-button>
        </div>
    </div>
    <div class="col-md-5">
        <ul class="list-group">
            <li class="list-group-item list-item-sm">
                <b>2.1</b> Diagnóstico de la carrera profesional
                <div class="badge badge-{{$datos->dg1a6<=2?'danger':($datos->dg1a6<=4?'warning':'success')}}">
                    {{$datos->dg1a6}}/6
                </div>
                <ui-tooltip position="top-end" animation="shift-away">
                    Denominación: {{$datos->denominacion}} <br>
                    Resoluciones de aprobación: {{$datos->resolucion_aprobacion}} <br>
                    Resoluciones de consejo: {{$datos->resoluciones}} <br>
                    Control de documentos: {{$datos->control_documentos}} <br>
                    Control de cambios: {{$datos->control_cambios}} <br>
                    Comisión de Plan de Estudios: {{$datos->comisiones_actualizacion}}
                </ui-tooltip>
            </li>
            <li class="list-group-item list-item-sm">
                <b>3.5.1</b> Competencias Académicas
                @if($datos->bases_legales === 0)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
                <ui-tooltip position="top-end" animation="shift-away">
                    {{$datos->bases_legales}} registradas
                </ui-tooltip>
            </li>
            <li class="list-group-item list-item-sm">
                <b>3.5.2</b> Requisitos de postulación e ingreso
                <div class="badge badge-{{$datos->dg8a9<1?'danger':($datos->dg8a9<2?'warning':'success')}}">
                    {{$datos->dg8a9}}/2
                </div>
                <ui-tooltip position="top-end" animation="shift-away">
                    Misión: {{$datos->mision?'Sí':'No'}} <br>
                    Visión: {{$datos->vision?'Sí':'No'}}
                </ui-tooltip>
            </li>
            <li class="list-group-item list-item-sm">
                <b>6</b> Áreas de Formación
                @if(!$datos->justificacion)
                    <div class="badge badge-danger"><i class="fa fa-close"></i></div>
                @else
                    <div class="badge badge-success"><i class="fa fa-check"></i></div>
                @endif
            </li>
        </ul>
    </div>
</div>