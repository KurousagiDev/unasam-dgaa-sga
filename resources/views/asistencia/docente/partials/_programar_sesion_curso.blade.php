{{-- Programar sesiones para UN curso (misma ruta/SP que el panel general) --}}
@php
    $fechaInicioDefault = $fecha_inicio_default ?? null;
@endphp

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Programar sesiones</h5>
        <p class="text-muted small mb-3">
            Regenera las sesiones y clases de asistencia de este curso/sección
            (teoría y práctica).
        </p>

        <div class="mb-3">
            <a href="{{ route('asistencia.trabajador.status.index', $trabajador->Trabajador) }}"
               class="btn btn-sm btn-outline-secondary">
                Ir a detalles (status)
            </a>
        </div>

        @if (session('flash_message'))
            <div class="alert alert-success py-2">{{ session('flash_message') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger py-2">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-3">
            <div class="fw-semibold">{{ $nombre_curso ?? '—' }}</div>
            @if (!empty($tiene_sesiones))
                <span class="badge bg-success">Con sesiones</span>
            @else
                <span class="badge bg-secondary">Sin sesiones</span>
            @endif
        </div>

        <form method="POST"
              action="{{ route('asistencia.curso.programar-sesiones', $curso_programado_id) }}"
              onsubmit="return confirm('¿Programar sesiones para este curso? Se sincronizarán teoría y práctica de la sección.');">
            {{ csrf_field() }}
            <input type="hidden" name="curso_programado_type" value="{{ $curso_programado_type }}">

            <div class="mb-2">
                <label class="form-label small mb-1" for="fecha_inicio_programar_curso">Fecha inicio (lunes 1ª semana)</label>
                <input type="date"
                       class="form-control form-control-sm"
                       id="fecha_inicio_programar_curso"
                       name="fecha_inicio"
                       value="{{ $fechaInicioDefault }}"
                       required>
            </div>
            <div class="mb-3">
                <label class="form-label small mb-1" for="num_semanas_programar_curso">Semanas</label>
                <input type="number"
                       class="form-control form-control-sm"
                       id="num_semanas_programar_curso"
                       name="num_semanas"
                       value="16"
                       min="1"
                       max="52"
                       required>
            </div>
            <button type="submit" class="btn btn-primary btn-sm w-100">
                Programar
            </button>
        </form>

        <hr class="my-3">

        <p class="text-muted small mb-2">
            Une registros de asistencia duplicados del mismo alumno en la misma clase.
        </p>
        <form method="POST"
              action="{{ route('asistencia.curso.consolidar-duplicados', $curso_programado_id) }}"
              onsubmit="return confirm('¿Consolidar asistencias duplicadas de este curso?');">
            {{ csrf_field() }}
            <input type="hidden" name="curso_programado_type" value="{{ $curso_programado_type }}">
            <button type="submit" class="btn btn-outline-warning btn-sm w-100">
                Consolidar duplicados
            </button>
        </form>
    </div>
</div>
