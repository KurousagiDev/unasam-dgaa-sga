<div class="card h-100">
    <div class="card-body">
    <form method="GET" action="{{ route('trabajador.show', $trabajador) }}" class="row">
        <div class="col-12">
            <select class="form-select" id="semestre" name="semestre" onchange="this.form.submit()">
                @foreach($semestres as $s)
                    <option value="{{ $s->Semestre }}" {{ (string) $semestre === (string) $s->Semestre ? 'selected' : '' }}>
                        {{ $s->nombre ?? $s->Semestre }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>
    <div class="list-group mt-3">
        {{--Carga Académica--}}
        <a target="_blank" href="{{ url('/trabajador/' . $trabajador->Trabajador . '/carga/' . $semestre) }}" class="list-group-item action-link">
            <span class="action-link__icon icon-success"><i class="pli-file"></i></span>
            <span class="action-link__text">
                <strong>Carga académica</strong>
                <small>{{ $semestre }}</small>
            </span>
        </a>
        {{--Horario--}}
        <a target="_blank"
           href="{{ url('/trabajador/' . $trabajador->Trabajador . '/horario/' . $semestre) }}"
           class="list-group-item action-link">
            <span class="action-link__icon icon-primary"><i class="pli-identification-badge"></i></span>
            <span class="action-link__text">
                <strong>Horario</strong>
                <small>{{ $semestre }}</small>
            </span>
        </a>
        @if(user()->administrador() && $tieneCursosMultiples)
            {{--Resumen cátedra compartida (página)--}}
            <a target="_blank"
               href="{{ route('medicina.resumen.reporte', ['trabajador' => $trabajador->Trabajador]) }}?semestre={{ urlencode($semestre) }}"
               class="list-group-item action-link">
                <span class="action-link__icon icon-purple"><i class="pli-file"></i></span>
                <span class="action-link__text">
                    <strong>Resumen cátedra compartida</strong>
                    <small>Página (carga y horario) · {{ $semestre }}</small>
                </span>
            </a>
            {{--Resumen cátedra compartida (PDF)--}}
            <a target="_blank"
               href="{{ route('medicina.resumen.reporte.pdf', ['trabajador' => $trabajador->Trabajador]) }}?semestre={{ urlencode($semestre) }}"
               class="list-group-item action-link">
                <span class="action-link__icon icon-danger"><i class="pli-file"></i></span>
                <span class="action-link__text">
                    <strong>Resumen cátedra compartida PDF</strong>
                    <small>Imprimible · {{ $semestre }}</small>
                </span>
            </a>
        @endif
        @unless(user()->esConsultas())
            {{--Encuesta--}}
            <a target="_blank"
               href="{{ url('/trabajador/' . $trabajador->Trabajador . '/encuesta/' . $semestre) }}"
               class="list-group-item action-link">
                <span class="action-link__icon icon-warning"><i class="pli-folder-archive"></i></span>
                <span class="action-link__text">
                    <strong>Encuesta académica</strong>
                    <small>{{ $semestre }}</small>
                </span>
            </a>
        @endunless

        @unless(user()->esConsultas())
            {{--Legajo--}}
            <a target="_blank"
               href="{{route('trabajador.docente.index', [$trabajador->Trabajador])}}"
               class="list-group-item action-link">
                <span class="action-link__icon icon-pink"><i class="pli-file"></i></span>
                <span class="action-link__text">
                    <strong>Legajo docente</strong>
                    <small>Mi ficha de información docente</small>
                </span>
            </a>
        @endunless
        @if($trabajador->actividad_semestral()->count() > 0)
            {{--40 horas--}}
            <a target="_blank"
               href="{{ url('/trabajador/' . $trabajador->Trabajador . '/actividad_semestral/' . $trabajador->actividad_semestral()->first()->id) }}?semestre={{ urlencode($semestre) }}"
               class="list-group-item action-link">
                <span class="action-link__icon icon-danger"><i class="pli-calendar"></i></span>
                <span class="action-link__text">
                    <strong>Plan de acción semanal</strong>
                    <small>Imprimir mi declaración académica semestral</small>
                </span>
            </a>
        @endif
        
        {{-- Listas de alumnos --}}
        <a href="{{ url('/trabajador/' . $trabajador->Trabajador . '/alumnos') }}?semestre={{ urlencode($semestre) }}"
            class="list-group-item action-link" target="_blank">
            <span class="action-link__icon icon-warning"><i class="pli-check"></i></span>
            <span class="action-link__text">
                <strong>Listas de alumnos</strong>
                <small>Relación de alumnos matriculados en mis cursos</small>
            </span>
         </a>
        {{--Reporte de asistencia--}}
        {{-- href="{{route('asistencia.trabajador.reporte.index', [$trabajador->Trabajador, 'semestre' => '2019-0'])}}--}}
        <a href="{{ url('/asistencia/trabajador/' . $trabajador->Trabajador . '/reporte') }}?semestre={{ urlencode($semestre) }}"
           class="list-group-item action-link" target="_blank">
            <span class="action-link__icon icon-mint"><i class="pli-check-2"></i></span>
            <span class="action-link__text">
                <strong>Reportes de asistencia</strong>
                <small>Formatos S01, S02 y S03: {{ $semestre }}</small>
            </span>
        </a>

        {{--Reporte de asistencia del docente
        href="{{route('asistencia.trabajador.reporte.asistenciadocente', $trabajador->Trabajador)}}
        --}}
        <a href="{{ url('/asistencia/trabajador/' . $trabajador->Trabajador . '/asistenciaDocente') }}?semestre={{ urlencode($semestre) }}"
           class="list-group-item action-link" target="_blank">
            <span class="action-link__icon icon-success"><i class="pli-identification-badge"></i></span>
            <span class="action-link__text">
                <strong>Reporte de asistencia del docente</strong>
                <small>{{ $semestre }}</small>
            </span>
        </a>
        {{--Regularizar Asistencia--}}
        <a href="{{ url('/trabajador/' . $trabajador->Trabajador . '/carpeta/' . $semestre) }}"
           class="list-group-item action-link" target="_blank">
            <span class="action-link__icon icon-info"><i class="pli-file"></i></span>
            <span class="action-link__text">
                <strong>Carpeta digital docente</strong>
                <small>Resumen digital de documentos</small>
            </span>
        </a>
    </div>
    </div>
</div>