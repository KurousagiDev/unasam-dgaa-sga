<div class="card h-100">
    <div class="card-body">
    <div class="list-group">
        @if (guard() == 'admin')
            {{-- Silabos --}}
            @if (user()->id === 53)
                {{-- Solo calidad, se puede quitar al camibar a sistema de permisos --}}
                <a target="_blank" href="{{ route('trabajador.silabo.index', $trabajador->Trabajador) }}"
                   class="list-group-item action-link">
                    <span class="action-link__icon icon-purple"><i class="pli-bar-chart"></i></span>
                    <span class="action-link__text">
                        <strong>Registro de sílabos</strong>
                        <small>Subir los silabos de mis cursos</small>
                    </span>
                </a>
            @endif
            @unless (user()->esConsultas())
                <!--a target="_blank" href="{{ route('trabajador.silabo_competencias.create', $trabajador->Trabajador) }}"
                       class="list-group-item">
                        <div class="media-left pos-rel">
                            <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                                <i class="pli-bar-chart"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <p class="mar-no">Registro de Silabo por competencias</p>
                            <small class="text-muted">Registrar silabo digital</small>
                        </div>
                    </a-->
                <a target="_blank" href="{{ route('trabajador.silabo.index', $trabajador->Trabajador) }}"
                   class="list-group-item action-link">
                    <span class="action-link__icon icon-purple"><i class="pli-bar-chart"></i></span>
                    <span class="action-link__text">
                        <strong>Registro de sílabos</strong>
                        <small>Subir los silabos de mis cursos</small>
                    </span>
                </a>
                {{-- Formulas --}}
                <a target="_blank" href="{{ route('trabajador.formula.create', $trabajador->Trabajador) }}"
                   class="list-group-item action-link">
                    <span class="action-link__icon icon-success"><i class="pli-formula"></i></span>
                    <span class="action-link__text">
                        <strong>Ingreso de formulas</strong>
                        <small>Registrar mis formulas de evaluación</small>
                    </span>
                </a>
                {{-- Notas --}}
                <a target="_blank" href="{{ route('trabajador.nota.index', $trabajador->Trabajador) }}"
                   class="list-group-item action-link">
                    <span class="action-link__icon icon-info"><i class="pli-function"></i></span>
                    <span class="action-link__text">
                        <strong>Ingresar notas</strong>
                        <small>Registrar las notas de los alumnos</small>
                    </span>
                </a>
            @endunless

            @else{{-- Silabos --}}
            @unless (user()->esConsultas())
                <!--a target="_blank" href="{{ route('trabajador.silabo_competencias.create', $trabajador->Trabajador) }}"
                   class="list-group-item">
                    <div class="media-left pos-rel">
                        <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                            <i class="pli-bar-chart"></i>
                        </div>
                    </div>
                    <div class="media-body">
                        <p class="mar-no">Registro de Silabo por competencias</p>
                        <small class="text-muted">Registrar silabo digital</small>
                    </div>
                </a-->
                <a target="_blank" href="{{ route('trabajador.silabo.index', $trabajador->Trabajador) }}"
                   class="list-group-item action-link">
                    <span class="action-link__icon icon-purple"><i class="pli-bar-chart"></i></span>
                    <span class="action-link__text">
                        <strong>Registro de sílabos</strong>
                        <small>Subir los silabos de mis cursos</small>
                    </span>
                </a>
                {{-- Formulas --}}
                <a target="_blank" href="{{ route('trabajador.formula.create', $trabajador->Trabajador) }}"
                   class="list-group-item action-link">
                    <span class="action-link__icon icon-success"><i class="pli-formula"></i></span>
                    <span class="action-link__text">
                        <strong>Ingreso de formulas</strong>
                        <small>Registrar mis formulas de evaluación</small>
                    </span>
                </a>

                {{-- Notas --}}
                <a target="_blank" href="{{ route('trabajador.nota.index', $trabajador->Trabajador) }}"
                   class="list-group-item action-link">
                    <span class="action-link__icon icon-info"><i class="pli-function"></i></span>
                    <span class="action-link__text">
                        <strong>Ingresar notas</strong>
                        <small>Registrar las notas de los alumnos</small>
                    </span>
                </a>
            @endunless

        @endif
        @unless (user()->esConsultas())
            {{-- Actividad semestral --}}
            <a href="{{ url('/trabajador/' . $trabajador->Trabajador . '/actividad_semestral/create') }}?semestre={{ urlencode($semestre) }}"
               class="list-group-item action-link" target="_blank">
                <span class="action-link__icon icon-danger"><i class="pli-notepad"></i></span>
                <span class="action-link__text">
                    <strong>Actividad semestral</strong>
                    <small>Declaración de actividades semestrales (40 horas)</small>
                </span>
            </a>
        {{-- Reporte de asistencia --}}
        <a href="{{ route('asistencia.trabajador.show', $trabajador->Trabajador) }}"
           class="list-group-item action-link" target="_blank">
            <span class="action-link__icon icon-mint"><i class="pli-checked-user"></i></span>
            <span class="action-link__text">
                <strong>Registro de asistencia</strong>
                <small>Registrar asistencia de la materia programada ahora</small>
            </span>
        </a>
        <hr>
        {{-- Regularizar Asistencia

        href="{{route('asistencia.trabajador.reporte.regularizar', $trabajador->Trabajador)}}"
        --}}
        {{-- @if (user()->administrador()) --}}
        <a href="{{ url('/asistencia/trabajador/' . $trabajador->Trabajador . '/regularizar') }}?semestre={{ urlencode($semestre) }}"
           class="list-group-item action-link" target="_blank">
            <span class="action-link__icon icon-purple"><i class="pli-pen-5"></i></span>
            <span class="action-link__text">
                <strong>Regularizar asistencia</strong>
                <small>Ingresar asistencias de sesiones pasadas: {{ $semestre }}</small>
            </span>
        </a>
        {{-- @endif --}}
        @endunless
    </div>
    </div>
</div>
