<div class="panel">
    <div class="panel-heading">
        <h3 class="panel-title">Mis documentos</h3>
    </div>
    <div class="list-group bg-trans">
        {{--RCI--}}
        <a target="_blank" href="{{route('alumno.rci.show', $alumno)}}" class="list-group-item">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                    <i class="ti-file"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">RCI</p>
                <small class="text-muted">Record Curricular Integral</small>
            </div>
        </a>
        {{--Ficha de Matricula--}}
        <a target="_blank"
           href="{{route('alumno.matricula.show', [$alumno, config('settings')->semestre])}}"
           class="list-group-item">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-primary">
                    <i class="ti-id-badge"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Ficha de Matrícula</p>
                <small class="text-muted">{{config('settings')->semestre}}</small>
            </div>
        </a>
        {{--Boleta de notas--}}
        <a target="_blank"
           href="{{route('alumno.boleta_notas.show', [$alumno, config('settings')->semestre])}}"
           class="list-group-item">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                    <i class="ti-bar-chart"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Boleta de notas</p>
                <small class="text-muted">Avance de notas ingresadas</small>
            </div>
        </a>
        {{--Consolidado Histórico--}}
        <a href="{{route('alumno.consolidado_notas.show', [$alumno, config('settings')->semestre, 'tipo' => 'historico'])}}"
           class="list-group-item" target="_blank">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                    <i class="ti-agenda"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Consolidado Histórico</p>
                <small class="text-muted">Consolidado de notas histórico</small>
            </div>
        </a>
        {{--Consolidado Aprobados--}}
        <a href="{{route('alumno.consolidado_notas.show', [$alumno, config('settings')->semestre, 'tipo' => 'aprobados'])}}"
           class="list-group-item" target="_blank">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-warning">
                    <i class="ti-check-box"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Boleta de notas</p>
                <small class="text-muted">Avance de notas ingresadas</small>
            </div>
        </a>

    </div>
</div>