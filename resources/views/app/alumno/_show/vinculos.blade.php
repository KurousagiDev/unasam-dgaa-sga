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
        @unless(user()->administrador())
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
        @endunless
    </div>
</div>