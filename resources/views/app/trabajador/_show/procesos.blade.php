<div class="panel">
    <div class="panel-heading">
        <h3 class="panel-title">Procesos académicos</h3>
    </div>
    <div class="list-group bg-trans">
        @if (guard() == 'admin')
            {{-- Silabos --}}
            @if (user()->id === 53)
                {{-- Solo calidad, se puede quitar al camibar a sistema de permisos --}}
                <a target="_blank" href="{{ route('trabajador.silabo.index', $trabajador->Trabajador) }}"
                   class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                            <i class="ti-bar-chart"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Registro de sílabos</p>
                        <small class="text-muted">Subir los silabos de mis cursos</small>
                    </div>
                </a>
            @endif
            @unless (user()->esConsultas())
                <!--a target="_blank" href="{{ route('trabajador.silabo_competencias.create', $trabajador->Trabajador) }}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                                <i class="ti-bar-chart"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Registro de Silabo por competencias</p>
                            <small class="text-muted">Registrar silabo digital</small>
                        </div>
                    </a-->
                <a target="_blank" href="{{ route('trabajador.silabo.index', $trabajador->Trabajador) }}"
                   class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                            <i class="ti-bar-chart"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Registro de sílabos</p>
                        <small class="text-muted">Subir los silabos de mis cursos</small>
                    </div>
                </a>
                {{-- Formulas --}}
                <a target="_blank" href="{{ route('trabajador.formula.create', $trabajador->Trabajador) }}"
                   class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                            <i class="fa fa-subscript"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Ingreso de formulas</p>
                        <small class="text-muted">Registrar mis formulas de evaluación</small>
                    </div>
                </a>
                {{-- Notas --}}
                <a target="_blank" href="{{ route('trabajador.nota.index', $trabajador->Trabajador) }}"
                   class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-info">
                            <i class="fa fa-sort-numeric-desc"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Ingresar notas</p>
                        <small class="text-muted">Registrar las notas de los alumnos</small>
                    </div>
                </a>
            @endunless

            @else{{-- Silabos --}}
            @unless (user()->esConsultas())
                <!--a target="_blank" href="{{ route('trabajador.silabo_competencias.create', $trabajador->Trabajador) }}"
                   class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                            <i class="ti-bar-chart"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Registro de Silabo por competencias</p>
                        <small class="text-muted">Registrar silabo digital</small>
                    </div>
                </a-->
                <a target="_blank" href="{{ route('trabajador.silabo.index', $trabajador->Trabajador) }}"
                   class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                            <i class="ti-bar-chart"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Registro de sílabos</p>
                        <small class="text-muted">Subir los silabos de mis cursos</small>
                    </div>
                </a>
                {{-- Formulas --}}
                <a target="_blank" href="{{ route('formula.create') }}"
                   class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                            <i class="fa fa-subscript"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Ingreso de formulas</p>
                        <small class="text-muted">Registrar mis formulas de evaluación</small>
                    </div>
                </a>

                {{-- Notas --}}
                <a target="_blank" href="{{ route('nota.index') }}"
                   class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-info">
                            <i class="fa fa-sort-numeric-desc"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Ingresar notas</p>
                        <small class="text-muted">Registrar las notas de los alumnos</small>
                    </div>
                </a>
            @endunless

        @endif
        @unless (user()->esConsultas())
            {{-- Actividad semestral --}}
            <a :href="'/trabajador/{{ $trabajador->Trabajador }}/actividad_semestral/create?semestre='+semestre"
               class="list-group-item" target="_blank">
                <div class="media-left pos-rel">
                    <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                        <i class="ti-agenda"></i>
                    </div>
                </div>
                <div class="media-body">
                    <p class="mar-no">Actividad semestral</p>
                    <small class="text-muted">Declaración de actividades semestrales (40 horas)</small>
                </div>
            </a>
        {{-- Listas de alumnos --}}
        <a href="/trabajador/{{ $trabajador->Trabajador }}/alumnos"
           class="list-group-item" target="_blank">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-warning">
                    <i class="ti-check-box"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Listas de alumnos</p>
                <small class="text-muted">Relación de alumnos matriculados en mis cursos</small>
            </div>
        </a>
        {{-- Reporte de asistencia --}}
        <a href="{{ route('asistencia.trabajador.show', $trabajador->Trabajador) }}"
           class="list-group-item" target="_blank">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-mint">
                    <i class="ti-medall"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Registro de asistencia</p>
                <small class="text-muted">Registrar asistencia de la materia programada ahora</small>
            </div>
        </a>
        <hr>
        {{-- Regularizar Asistencia

        href="{{route('asistencia.trabajador.reporte.regularizar', $trabajador->Trabajador)}}"
        --}}
        {{-- @if (user()->administrador()) --}}
        <a :href="'/asistencia/trabajador/{{ $trabajador->Trabajador }}/regularizar?semestre=' + semestre"
           class="list-group-item" target="_blank">
            <div class="media-left pos-rel">
                <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                    <i class="ti-write"></i>
                </div>
            </div>
            <div class="media-body">
                <p class="mar-no">Regularizar asistencia</p>
                <small class="text-muted">Ingresar asistencias de sesiones pasadas: @{{ semestre }}</small>
            </div>
        </a>
        {{-- @endif --}}
        @endunless
    </div>
</div>
