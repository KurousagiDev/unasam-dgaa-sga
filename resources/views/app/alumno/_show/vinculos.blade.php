<div class="panel">
    <div class="panel-heading">
        <h3 class="panel-title">Mis datos</h3>
    </div>

    <div class="list-group bg-trans">
        {{--Perfil--}}
        <a target="_blank" href="{{route('alumno.show', $alumno->getid())}}" class="list-group-item">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-info">
                    <i class="ti-file"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Perfil</p>
                <small class="text-muted">Perfil del estudiante</small>
            </div>
        </a>
        @unless(user()->esConsultas())
            {{--Edición de datos--}}
            <a target="_blank"
               href="{{route('alumno.edit', $alumno->getId())}}"
               class="list-group-item">
                <div class="media-left pos-rel">
                    <div class="icon-wrap icon-wrap-sm icon-circle bg-pink">
                        <i class="ti-id-badge"></i>
                    </div>
                </div>
                <div class="media-body">
                    <p class="mar-no">Modificar datos</p>
                    <small class="text-muted">Datos de contacto e información del alumno</small>
                </div>
            </a>
            {{--Veces llevadas--}}
            <a target="_blank"
               href="{{route('alumno.veces_llevadas.show', $alumno->getId())}}"
               class="list-group-item">
                <div class="media-left pos-rel">
                    <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                        <i class="ti-medall"></i>
                    </div>
                </div>
                <div class="media-body">
                    <p class="mar-no">Veces desaprobadas</p>
                    <small class="text-muted">Número de veces que desaprobó un curso en la última currícula</small>
                </div>
            </a>
            {{--Analisis académico--}}
            <a target="_blank"
               href="{{route('report.cuartaMatricula', [$alumno->getId(), config('settings.semestre')])}}"
               class="list-group-item">
                <div class="media-left pos-rel">
                    <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                        <i class="ti-check"></i>
                    </div>
                </div>
                <div class="media-body">
                    <p class="mar-no">Análisis Académico Integral</p>
                    <small class="text-muted">Análisis del historial de desempeño académico del alumno</small>
                </div>
            </a>
        @endunless
    </div>
</div>