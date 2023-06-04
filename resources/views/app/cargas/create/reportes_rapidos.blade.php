<div class="row">
    <div class="col-md-12">
        <h4>Reportes para el docente seleccionado</h4>
    </div>
</div>
<div class="row" v-if="{{ isset($nivel) ? $nivel : 'seccion' }}.{{ isset($tipo) ? $tipo : 'TrabajadorTeoria' }}">
    <div class="list-group bg-trans">
        {{-- Carga Académica --}}
        <a target="_blank" :href="'/trabajador/' + {{ isset($nivel) ? $nivel : 'seccion' }}.{{ isset($tipo) ? $tipo : 'TrabajadorTeoria' }} + '/carga/' + semestre"
           class="list-group-item list-item-sm">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                    <i class="ti-file"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Carga académica del docente</p>
                <small class="text-muted">@{{ semestre }}</small>
            </div>
        </a>
        {{-- Horario --}}
        <a target="_blank"
           :href="'/trabajador/' + {{ isset($nivel) ? $nivel : 'seccion' }}.{{ isset($tipo) ? $tipo : 'TrabajadorTeoria' }} + '/horario/' + semestre"
           class="list-group-item list-item-sm">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-primary">
                    <i class="ti-id-badge"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Horario del docente</p>
                <small class="text-muted">@{{ semestre }}</small>
            </div>
        </a>
        {{-- Horario Escuela --}}
        <a target="_blank"
           :href="'/escuela/' + curso.escuela.id + '/horario/' + semestre + '?ciclo=' + curso.ciclo_romano"
           class="list-group-item list-item-sm">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                    <i class="ti-calendar"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Horario de la escuela</p>
                <small class="text-muted">Ciclo: @{{ curso.ciclo_romano }}</small>
            </div>
        </a>
    </div>
</div>
<div class="row" v-else>
    <div class="col-md-12">
        <div class="alert alert-info">
            Debe seleccionar un docente para la sección <strong>(Docente que dicta la teoría)</strong> para poder ver estos reportes.
        </div>
    </div>
</div>