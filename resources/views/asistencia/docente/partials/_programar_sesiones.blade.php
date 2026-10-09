{{-- Panel admin: programar / consolidar por curso --}}
@php
    $cursosProgramacion = $cursos_programacion ?? collect();
    $fechaInicioDefault = $fecha_inicio_default ?? null;
@endphp

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Programar sesiones</h5>
        <p class="text-muted small mb-3">
            Regenera las sesiones y clases de asistencia para un curso/sección.
            La fecha de inicio se toma de la duración del semestre si existe; puede ajustarla.
        </p>

        <div class="mb-3">
            <a href="{{ route('asistencia.trabajador.status.index', $docente->Trabajador) }}"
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

        <div class="row g-2 mb-3">
            <div class="col-sm-7">
                <label class="form-label small mb-1" for="fecha_inicio_programar">Fecha inicio (lunes 1ª semana)</label>
                <input type="date"
                       class="form-control form-control-sm"
                       id="fecha_inicio_programar"
                       value="{{ $fechaInicioDefault }}"
                       required>
            </div>
            <div class="col-sm-5">
                <label class="form-label small mb-1" for="num_semanas_programar">Semanas</label>
                <input type="number"
                       class="form-control form-control-sm"
                       id="num_semanas_programar"
                       value="16"
                       min="1"
                       max="52"
                       required>
            </div>
        </div>

        <div class="list-group list-group-flush border rounded">
            @forelse ($cursosProgramacion as $curso)
                <div class="list-group-item px-2 py-2">
                    <div class="min-w-0 mb-2">
                        <div class="fw-semibold text-truncate" title="{{ $curso->nombre ?? $curso->nombre_curso ?? '' }}">
                            {{ $curso->nombre ?? $curso->nombre_curso ?? '—' }}
                        </div>
                        <div class="small text-muted">
                            {{ $curso->nombre_escuela ?? '' }}
                            · Cód. {{ $curso->curso ?? $curso->curso_id ?? '—' }}
                            · Sec. {{ $curso->seccion ?? '—' }}
                            · {{ ($curso->curso_programado_type ?? '') == 'App\CursoProgramado' ? 'Teoría' : 'Práctica' }}
                        </div>
                        @if (!empty($curso->tiene_sesiones))
                            <span class="badge bg-success">Con sesiones</span>
                        @else
                            <span class="badge bg-secondary">Sin sesiones</span>
                        @endif
                    </div>
                    @if (($curso->tipo_integracion ?? '') != 'H')
                        <div class="d-flex flex-wrap gap-1">
                            <form method="POST"
                                  action="{{ route('asistencia.curso.programar-sesiones', $curso->curso_programado_id) }}"
                                  class="flex-grow-1"
                                  onsubmit="
                                      this.fecha_inicio.value = document.getElementById('fecha_inicio_programar').value;
                                      this.num_semanas.value = document.getElementById('num_semanas_programar').value;
                                      if (!this.fecha_inicio.value) { alert('Indique la fecha de inicio'); return false; }
                                      return confirm('¿Programar sesiones para este curso? Se sincronizarán teoría y práctica de la sección.');
                                  ">
                                {{ csrf_field() }}
                                <input type="hidden" name="curso_programado_type" value="{{ $curso->curso_programado_type }}">
                                <input type="hidden" name="fecha_inicio" value="">
                                <input type="hidden" name="num_semanas" value="16">
                                <button type="submit" class="btn btn-sm btn-outline-primary w-100">Programar</button>
                            </form>
                            <form method="POST"
                                  action="{{ route('asistencia.curso.consolidar-duplicados', $curso->curso_programado_id) }}"
                                  class="flex-grow-1"
                                  onsubmit="return confirm('¿Consolidar asistencias duplicadas de este curso?');">
                                {{ csrf_field() }}
                                <input type="hidden" name="curso_programado_type" value="{{ $curso->curso_programado_type }}">
                                <button type="submit" class="btn btn-sm btn-outline-warning w-100">Consolidar</button>
                            </form>
                        </div>
                    @else
                        <span class="small text-muted">Curso hijo</span>
                    @endif
                </div>
            @empty
                <div class="list-group-item text-muted small">No hay cursos para programar.</div>
            @endforelse
        </div>
    </div>
</div>
