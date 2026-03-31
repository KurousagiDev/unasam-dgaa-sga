@extends('layouts.nifty4.app')

@section('header')
    <link rel="stylesheet" href="{{ asset('vendor/nifty3/vendors/fullcalendar/fullcalendar.min.css') }}">
    <style>
        /* Mayor altura de celdas en la vista semanal del calendario */
        #medicina-horario-calendario-el .fc-time-grid .fc-slots td.fc-time-grid-slot,
        #medicina-horario-calendario-el .fc-time-grid .fc-slots td.fc-time-grid-slot-minor {
            height: 4rem !important;
            min-height: 4rem !important;
        }
        #medicina-horario-calendario-el .fc-time-grid .fc-day-grid .fc-day-body .fc-widget-content {
            min-height: 4rem !important;
        }

        .fc .fc-timegrid-slot {
            height: 2.5em !important;
        }
        /* Franja 1–2 PM: no disponible (receso) */
        #medicina-horario-calendario-el .fc-slot-no-disponible,
        #medicina-horario-calendario-el .fc-slot-no-disponible .fc-timegrid-slot-lane {
            background: repeating-linear-gradient(
                -45deg,
                #f8f9fa,
                #f8f9fa 4px,
                #e9ecef 4px,
                #e9ecef 8px
            ) !important;
            opacity: 0.85;
        }
        #medicina-horario-calendario-el .fc-slot-no-disponible .fc-timegrid-slot-label {
            color: #6c757d !important;
        }
    </style>
    <div class="content__wrap py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('medicina.carga.index') }}" class="text-decoration-none">Medicina - Carga</a></li>
                <li class="breadcrumb-item active" aria-current="page">Horarios (Calendario)</li>
            </ol>
        </nav>
        <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Programación de horarios (Calendario)</h1>
        <p class="lead">Seleccione escuela, semestre y curso. Vista con calendario.</p>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-secondary mb-2 border-2">
                <div class="card-header toolbar">
                    <div class="toolbar-start">
                        <h5 class="m-0">Filtros</h5>
                    </div>
                    <div class="toolbar-end">
                        <button type="button" class="btn btn-icon btn-secondary btn-xs" data-bs-toggle="collapse" data-bs-target="#medicina-horario-cal-filtros" aria-expanded="true" aria-controls="medicina-horario-cal-filtros">
                            <i class="psi-min"></i>
                        </button>
                    </div>
                </div>
                <div id="medicina-horario-cal-filtros" class="collapse show">
                    <div class="card-body">
                        <form action="{{ route('medicina.horario.calendario.index') }}" method="GET" class="row g-2 align-items-end">
                            <div class="col-12 col-md-6 col-lg-3">
                                <label for="escuela" class="form-label">Escuela</label>
                                <select name="escuela" id="escuela" class="form-select" onchange="this.form.submit()">
                                    @foreach ($escuelas as $esc)
                                        <option value="{{ $esc->escuela_id }}" {{ (string) $esc->escuela_id === (string) $escuela ? 'selected' : '' }}>
                                            {{ $esc->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 col-lg-3">
                                <label for="semestre" class="form-label">Semestre</label>
                                <select name="semestre" id="semestre" class="form-select" onchange="this.form.submit()">
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->Semestre }}" {{ (string) $s->Semestre === (string) $semestre ? 'selected' : '' }}>
                                            {{ $s->nombre ?? $s->Semestre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4">
                                <label for="curso_id" class="form-label">Curso</label>
                                <select name="curso_id" id="curso_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">-- Seleccione un curso --</option>
                                    @foreach ($cursos as $c)
                                        <option value="{{ $c->id }}" {{ (string) $c->id === (string) $curso_id ? 'selected' : '' }}>
                                            {{ $c->Curso }} - {{ $c->Nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-lg-2">
                                <button type="submit" class="btn btn-primary">Aplicar</button>
                            </div>
                        </form>

                        @if($cursos->isEmpty())
                            <div class="alert alert-info mt-3 mb-0">
                                No hay cursos con cátedra compartida para la escuela y semestre seleccionados. Utilice <a href="{{ route('medicina.carga.index') }}?escuela={{ $escuela }}&semestre={{ urlencode($semestre) }}">Carga</a> para configurarlos.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($curso)
        <div id="app-horario-calendario" class="row g-3">
            {{-- Calendario (FullCalendar) --}}
            <div class="col-12 col-lg-8">
                <div class="card border h-100">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <h5 class="m-0">Calendario / Horario</h5>
                    </div>
                    <div class="card-body p-2 overflow-auto">
                        <div id="medicina-horario-calendario-el"></div>
                        <p class="small text-muted mt-2 mb-0">
                            Vista de calendario. Seleccione docente, semanas y ambiente en el panel de la derecha para asignar horarios.
                        </p>
                        <hr class="my-3">
                        <h6 class="text-uppercase text-muted small mb-2">Copiar horarios entre semanas</h6>
                        <p class="small text-muted mb-2">Puede copiar desde otra semana hacia la actual, o desde la semana actual (Semana @{{ semanaSeleccionada }}) hacia otra. Si la semana de destino ya tiene horarios, se reemplazarán.</p>
                        <div class="border rounded p-2 mb-2 bg-light bg-opacity-25">
                            <div class="small fw-semibold text-primary mb-1">Opción 1: Copiar hacia la semana actual</div>
                            <div class="row g-2 align-items-end">
                                <div class="col-12 col-sm-7">
                                    <label for="semana-copiar-origen" class="form-label small mb-0">Desde otra semana → Semana actual</label>
                                    <select id="semana-copiar-origen" class="form-select form-select-sm" v-model="semanaCopiarOrigen">
                                        <option value="">-- Seleccione semana origen --</option>
                                        <option v-for="n in semanasParaCopiar" :key="'origen-'+n" :value="n">Semana @{{ n }}@{{ tieneHorariosEnSemana(n) ? ' - Tiene horarios programados' : '' }}</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-5">
                                    <button type="button" class="btn btn-outline-primary btn-sm w-100" :disabled="!semanaCopiarOrigen" @click="copiarHorarios">
                                        <i class="psi-file-import me-1"></i> Copiar
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center my-2">
                            <div class="flex-grow-1"><hr class="my-0"></div>
                            <span class="px-2 small text-muted">o</span>
                            <div class="flex-grow-1"><hr class="my-0"></div>
                        </div>
                        <div class="border rounded p-2 bg-light bg-opacity-25">
                            <div class="small fw-semibold text-primary mb-1">Opción 2: Copiar desde la semana actual</div>
                            <div class="row g-2 align-items-end">
                                <div class="col-12 col-sm-7">
                                    <label for="semana-copiar-destino" class="form-label small mb-0">Desde semana actual → Hacia (múltiple)</label>
                                    <select id="semana-copiar-destino" class="form-select form-select-sm" v-model="semanasCopiarDestino" multiple size="5">
                                        <option v-for="n in semanasParaCopiar" :key="'destino-'+n" :value="n">Semana @{{ n }}@{{ tieneHorariosEnSemana(n) ? ' - Tiene horarios programados' : '' }}</option>
                                    </select>
                                    <small class="text-muted d-block mt-1">Use Ctrl/Cmd + clic para seleccionar varias semanas.</small>
                                </div>
                                <div class="col-12 col-sm-5">
                                    <button type="button" class="btn btn-outline-primary btn-sm w-100" :disabled="!semanasCopiarDestino || semanasCopiarDestino.length === 0" @click="copiarHorariosHacia">
                                        <i class="psi-file-export me-1"></i> Copiar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Detalles (Vue) --}}
            <div class="col-12 col-lg-4">
                <div class="card border">
                    <div class="card-header">
                        <h5 class="m-0">Detalles</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="text-uppercase text-muted small mb-2">Datos del curso</h6>
                        <ul class="list-unstyled small mb-3">
                            <li><strong>Nombre:</strong> @{{ curso.Nombre }}</li>
                            <li><strong>Horas:</strong> @{{ horasCursoTexto }}</li>
                            <li><strong>Créditos:</strong> @{{ curso.NumeroCreditos ?? '—' }}</li>
                        </ul>

                        <h6 class="text-uppercase text-muted small mb-2">Ambiente</h6>
                        <select class="form-select form-select-sm mb-4" v-model="ambiente">
                            <option value="">-- Seleccione ambiente --</option>
                            <option v-for="a in ambientes" :key="a.Ambiente" :value="a.Ambiente">@{{ a.Ambiente }} - @{{ a.Descripcion }}</option>
                        </select>

                        <h6 class="text-uppercase text-muted small mb-1">Asignar horario a</h6>
                        <p class="small text-muted mb-2">Seleccione el docente (sección o grupo).</p>
                        <template v-if="opcionesDocente.length">
                            <select class="form-select form-select-sm mb-2" v-model="docenteAsignacion">
                                <option value="">-- Seleccione docente --</option>
                                <option v-for="opt in opcionesDocente" :key="opt.valor" :value="opt.valor">@{{ opt.etiqueta }}</option>
                            </select>
                            <p class="small mb-2" :class="horasRestantesTextoClase">
                                <strong>@{{ horasRestantesTexto }}</strong>
                            </p>
                            <p class="small mb-3 text-muted">
                                Horas programadas (semana @{{ semanaSeleccionada }}): <strong>@{{ horasAsignadasEnSemana }} de @{{ horasMaximas != null ? horasMaximas : '—' }}</strong>
                            </p>
                        </template>
                        <p v-else class="small text-muted mb-3">No hay secciones ni grupos con docentes. Configure la carga del curso primero.</p>

                        <h6 class="text-uppercase text-muted small mb-2">Secciones y grupos</h6>
                        <template v-if="secciones.length">
                            <div class="border rounded mb-3 p-2 bg-light bg-opacity-50" v-for="sec in secciones" :key="sec.id">
                                <div class="fw-semibold small mb-2">
                                    <span class="badge bg-secondary">Sección @{{ sec.codigo }}</span>
                                </div>
                                <div class="small">
                                    <div class="mb-2">
                                        <span class="text-muted">Teoría:</span>
                                        <template v-if="sec.docentes && sec.docentes.length">
                                            <span v-for="doc in sec.docentes" :key="doc.id" class="badge border ms-1"
                                                  :class="claseBadgeAsignacion(valorSeccionDocente(sec.id, doc.id))">@{{ doc.docente_nombre || '—' }}@{{ doc.es_principal ? ' (Principal)' : ' (Auxiliar)' }}</span>
                                        </template>
                                        <span v-else class="text-muted">—</span>
                                    </div>
                                    <div v-if="sec.grupos && sec.grupos.length">
                                        <span class="text-muted">Grupos:</span>
                                        <ul class="list-unstyled mb-0 mt-1 ps-2">
                                            <li class="mb-1" v-for="gr in sec.grupos" :key="gr.id">
                                                <span class="badge bg-primary">G@{{ gr.codigo }}</span>
                                                <span v-for="doc in gr.docentes" :key="doc.id" class="badge border ms-1"
                                                      :class="claseBadgeAsignacion(valorGrupoDocente(gr.id, doc.id))">@{{ doc.docente_nombre || '—' }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <p v-else class="small text-muted mb-0">Sin secciones configuradas.</p>

                        <hr>

                        <h6 class="text-uppercase text-muted small mb-2">Semana</h6>
                        <p class="small text-muted mb-2">Seleccione la semana que se muestra en el calendario.</p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <template v-for="num in semanas" :key="num">
                                <input type="radio" class="btn-check" name="semana_cal" :value="num" v-model.number="semanaSeleccionada" :id="'semana_cal_' + num" autocomplete="off">
                                <label class="btn btn-outline-primary btn-sm" :for="'semana_cal_' + num">@{{ num }}</label>
                            </template>
                        </div>

                        <h6 class="text-uppercase text-muted small mb-2 mt-3">Sesiones programadas</h6>
                        <p class="small text-muted mb-2" v-if="docenteAsignacion">Solo se muestran las del docente seleccionado.</p>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Semana</th>
                                        <th>Inicio</th>
                                        <th>Fin</th>
                                        <th>Descripción</th>
                                        <th style="width: 2.5rem;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="s in sesionesProgramadasFiltradas" :key="s.id || (s.semana + '-' + s.start)">
                                        <td>@{{ s.semana }}</td>
                                        <td>@{{ formatDateTime(s.start) }}</td>
                                        <td>@{{ formatDateTime(s.end) }}</td>
                                        <td>@{{ s.title }}</td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-outline-danger btn-sm py-0 px-1" title="Eliminar sesión" @click="eliminarSesion(s)">
                                                <i class="psi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="!sesionesProgramadasFiltradas.length">
                                        <td colspan="5" class="text-muted text-center py-2">@{{ docenteAsignacion ? 'Sin sesiones para este docente' : 'Seleccione un docente' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="alert alert-light border text-center py-5">
                    <p class="text-muted mb-0">Seleccione un curso para programar horarios.</p>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('js')
    @if(isset($curso) && $curso)
    {{-- FullCalendar 5 --}}
    <script src="{{ asset('vendor/nifty3/vendors/fullcalendar/main.min.js') }}"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('medicina-horario-calendario-el');
        if (!calendarEl) return;
        var fechaBase = '{{ $fechaBaseSemana1 ?? "2026-03-02" }}';
        var fechaFin = '{{ $fechaFinSemanas ?? "2026-06-22" }}';
        var eventosIniciales = {!! json_encode($eventosCalendario ?? []) !!};
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridWeek',
            initialDate: fechaBase,
            validRange: { start: fechaBase, end: fechaFin },
            locale: 'es',
            slotDuration: '01:00:00',
            slotMinTime: '07:00:00',
            slotMaxTime: '22:00:00',
            slotMinHeight: 64,
            allDaySlot: false,
            hiddenDays: [0],
            slotLabelContent: function(arg) {
                var start = arg.date;
                var end = new Date(start.getTime() + 60 * 60 * 1000);
                var fmt = function(d) {
                    var h = d.getHours();
                    var ampm = h >= 12 ? 'pm' : 'am';
                    h = h % 12; if (h === 0) h = 12;
                    return h + ampm;
                };
                return fmt(start) + ' - ' + fmt(end);
            },
            selectAllow: function(selectInfo) {
                var d = new Date(selectInfo.start);
                var end = new Date(selectInfo.end);
                while (d < end) {
                    if (d.getHours() === 13) return false;
                    d.setHours(d.getHours() + 1);
                }
                return true;
            },
            slotLaneClassNames: function(arg) {
                if (arg.date && arg.date.getHours() === 13) {
                    return ['fc-slot-no-disponible'];
                }
                return [];
            },
            selectable: true,
            selectMirror: true,
            selectOverlap: false,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: eventosIniciales,
            height: 'auto',
            select: function(info) {
                var state = window.medicinaHorarioCalendarioState || null;
                if (!state || !state.docenteAsignacion || !state.ambiente || !state.semanaSeleccionada) {
                    alert('Seleccione ambiente, docente y semana antes de asignar horarios.');
                    return;
                }

                var slots = [];
                var d = new Date(info.start);
                var end = new Date(info.end);
                while (d < end) {
                    var day = (d.getDay() + 6) % 7;
                    if (day <= 5) {
                        slots.push({ dia: day, hora: d.getHours() });
                    }
                    d.setHours(d.getHours() + 1);
                }
                if (slots.length === 0) return;

                var docenteLabel = '';
                if (state.opcionesDocente && state.opcionesDocente.length) {
                    var opt = state.opcionesDocente.find(function(o) { return o.valor === state.docenteAsignacion; });
                    if (opt && opt.etiqueta) docenteLabel = opt.etiqueta;
                }
                var title = (docenteLabel || 'Horario') + ' - ' + state.ambiente;

                var fd = new FormData();
                fd.append('_token', state.csrfToken);
                fd.append('curso_id', state.cursoId);
                fd.append('docente_asignacion', state.docenteAsignacion);
                fd.append('ambiente', state.ambiente);
                fd.append('semanas[]', state.semanaSeleccionada);
                for (var i = 0; i < slots.length; i++) {
                    fd.append('slots[' + i + '][dia]', slots[i].dia);
                    fd.append('slots[' + i + '][hora]', slots[i].hora);
                }

                fetch(state.storeUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': state.csrfToken, 'Accept': 'application/json' },
                    body: fd
                }).then(function(r) { return r.json().then(function(j) { return { ok: r.ok, json: j }; }); })
                .then(function(result) {
                    if (result.ok && result.json.ok) {
                        var sesionIds = (result.json.sesion_ids && result.json.sesion_ids.length) ? result.json.sesion_ids : [];
                        calendar.addEvent({
                            title: title,
                            start: info.start,
                            end: info.end,
                            allDay: false,
                            extendedProps: { slots: slots, sesion_ids: sesionIds }
                        });
                        if (state.horariosGuardados) {
                            slots.forEach(function(s) {
                                state.horariosGuardados.push({
                                    tipo: state.currentDocenteKey ? state.currentDocenteKey.tipo : 'seccion',
                                    seccion_id: state.currentDocenteKey && state.currentDocenteKey.tipo === 'seccion' ? state.currentDocenteKey.id : null,
                                    grupo_id: state.currentDocenteKey && state.currentDocenteKey.tipo === 'grupo' ? state.currentDocenteKey.id : null,
                                    dia: s.dia,
                                    hora: s.hora
                                });
                            });
                        }
                        if (state.sesionesProgramadas && sesionIds.length) {
                            var startStr = info.start && info.start.toISOString ? info.start.toISOString().slice(0, 16) : '';
                            var endStr = info.end && info.end.toISOString ? info.end.toISOString().slice(0, 16) : '';
                            var fid = state.currentFuenteId != null ? state.currentFuenteId : null;
                            state.sesionesProgramadas.push({
                                id: sesionIds[0],
                                semana: state.semanaSeleccionada,
                                start: startStr,
                                end: endStr,
                                title: title,
                                fuente_id: fid
                            });
                        }
                    } else {
                        alert((result.json && result.json.message) ? result.json.message : 'Error al guardar.');
                    }
                }).catch(function() {
                    alert('Error de conexión.');
                });
            },
            eventClick: function(info) {
                if (!confirm('¿Eliminar este horario del calendario?')) return;
                var state = window.medicinaHorarioCalendarioState || null;
                var sesionIds = (info.event.extendedProps && info.event.extendedProps.sesion_ids) || (info.event.id ? [info.event.id] : []);
                var slots = info.event.extendedProps && info.event.extendedProps.slots;
                if (sesionIds.length) {
                    var fd = new FormData();
                    fd.append('_token', state.csrfToken);
                    fd.append('_method', 'DELETE');
                    sesionIds.forEach(function(id) { fd.append('sesion_ids[]', id); });
                    fetch(state.destroyUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': state.csrfToken, 'Accept': 'application/json' },
                        body: fd
                    }).then(function(r) { return r.json(); }).then(function(res) {
                        if (res && res.ok) {
                            info.event.remove();
                            if (state.horariosGuardados && slots && slots.length && state.currentDocenteKey) {
                                var key = state.currentDocenteKey;
                                state.horariosGuardados = state.horariosGuardados.filter(function(s) {
                                    var slotMatch = slots.some(function(slot) { return s.dia === slot.dia && s.hora === slot.hora; });
                                    if (!slotMatch) return true;
                                    if (key.tipo === 'seccion') return !(s.tipo === 'seccion' && s.seccion_id === key.id);
                                    if (key.tipo === 'grupo') return !(s.tipo === 'grupo' && s.grupo_id === key.id);
                                    return true;
                                });
                            }
                            if (state.sesionesProgramadas && sesionIds.length) {
                                state.sesionesProgramadas = state.sesionesProgramadas.filter(function(s) {
                                    return sesionIds.indexOf(s.id) === -1;
                                });
                            }
                        }
                    }).catch(function() { alert('Error al eliminar.'); });
                    return;
                }
                if (!slots || !slots.length) {
                    var start = info.event.start;
                    if (start) { var day = (start.getDay() + 6) % 7; if (day <= 5) slots = [{ dia: day, hora: start.getHours() }]; }
                }
                info.event.remove();
                if (state.horariosGuardados && slots && slots.length && state.currentDocenteKey) {
                    var key = state.currentDocenteKey;
                    state.horariosGuardados = state.horariosGuardados.filter(function(s) {
                        var slotMatch = slots.some(function(slot) { return s.dia === slot.dia && s.hora === slot.hora; });
                        if (!slotMatch) return true;
                        if (key.tipo === 'seccion') return !(s.tipo === 'seccion' && s.seccion_id === key.id);
                        if (key.tipo === 'grupo') return !(s.tipo === 'grupo' && s.grupo_id === key.id);
                        return true;
                    });
                }
            }
        });
        window.medicinaHorarioCalendario = calendar;
        calendar.render();
    });
    </script>
    <script>
    (function() {
        var initialData = {
            curso: {!! json_encode([
                'Nombre' => $curso->Nombre,
                'NumeroCreditos' => isset($curso->NumeroCreditos) ? $curso->NumeroCreditos : null,
                'HorasTeoria' => isset($curso->HorasTeoria) ? $curso->HorasTeoria : null,
                'HorasPractica' => isset($curso->HorasPractica) ? $curso->HorasPractica : null,
            ]) !!},
            secciones: {!! json_encode(isset($secciones) ? $secciones : []) !!},
            opcionesDocente: {!! json_encode(isset($opcionesDocente) ? $opcionesDocente : []) !!},
            semanas: {!! json_encode(isset($semanas) ? $semanas : []) !!},
            ambientes: {!! json_encode($ambientes ? $ambientes->toArray() : []) !!},
            docenteAsignacion: '',
            semanaSeleccionada: 1,
            ambiente: '',
            horariosGuardados: {!! json_encode(isset($horariosGuardados) ? $horariosGuardados : []) !!},
            sesionesProgramadas: {!! json_encode(isset($eventosCalendario) ? $eventosCalendario : []) !!},
            cursoId: {{ (int) $curso_id }},
            semestre: '{{ $semestre ?? '' }}',
            storeUrl: '{{ route("medicina.horario.calendario.store") }}',
            destroyUrl: '{{ route("medicina.horario.calendario.destroy") }}',
            copyWeekUrl: '{{ route("medicina.horario.calendario.copy-week") }}',
            csrfToken: '{{ csrf_token() }}',
            fechaBaseSemana1: '{{ $fechaBaseSemana1 ?? "2026-03-02" }}',
            semanaCopiarOrigen: '',
            semanasCopiarDestino: [],
        };
        Vue.createApp({
            data: function() { return initialData; },
            watch: {
                semanaSeleccionada: function(n) {
                    var cal = window.medicinaHorarioCalendario;
                    if (!cal || !n) return;
                    var base = new Date(this.fechaBaseSemana1 + 'T00:00:00');
                    if (isNaN(base.getTime())) return;
                    base.setDate(base.getDate() + (n - 1) * 7);
                    cal.gotoDate(base);
                }
            },
            computed: {
                horasCursoTexto: function() {
                    var t = this.curso.HorasTeoria;
                    var p = this.curso.HorasPractica;
                    if (t == null && p == null) return '—';
                    var parts = [];
                    if (t != null) parts.push(t + ' (teoría)');
                    if (p != null) parts.push(p + ' (práctica)');
                    return parts.join(' + ') || '—';
                },
                horasMaximas: function() {
                    var key = this.currentDocenteKey;
                    if (!key) return null;
                    if (key.tipo === 'seccion') return this.curso.HorasTeoria != null ? this.curso.HorasTeoria : null;
                    if (key.tipo === 'grupo') return this.curso.HorasPractica != null ? this.curso.HorasPractica : null;
                    return null;
                },
                horasAsignadas: function() {
                    var key = this.currentDocenteKey;
                    if (!key) return 0;
                    var set = {};
                    this.horariosGuardados.forEach(function(s) {
                        if (key.tipo === 'seccion' && s.tipo === 'seccion' && s.seccion_id === key.id) set[s.dia + '-' + s.hora] = true;
                        if (key.tipo === 'grupo' && s.tipo === 'grupo' && s.grupo_id === key.id) set[s.dia + '-' + s.hora] = true;
                    });
                    return Object.keys(set).length;
                },
                horasAsignadasEnSemana: function() {
                    var sem = this.semanaSeleccionada;
                    var list = (this.sesionesProgramadasFiltradas || []).filter(function(s) { return s.semana === sem; });
                    var total = 0;
                    list.forEach(function(s) {
                        var start = s.start ? new Date(typeof s.start === 'string' && s.start.indexOf(' ') !== -1 ? s.start.replace(' ', 'T') : s.start) : null;
                        var end = s.end ? new Date(typeof s.end === 'string' && s.end.indexOf(' ') !== -1 ? s.end.replace(' ', 'T') : s.end) : null;
                        if (start && end && !isNaN(start.getTime()) && !isNaN(end.getTime())) {
                            total += (end.getTime() - start.getTime()) / (60 * 60 * 1000);
                        }
                    });
                    return Math.round(total * 10) / 10;
                },
                horasRestantes: function() {
                    var max = this.horasMaximas;
                    if (max == null) return null;
                    return Math.max(0, max - this.horasAsignadasEnSemana);
                },
                horasRestantesTexto: function() {
                    var max = this.horasMaximas;
                    if (max == null) return 'Sin límite de horas para esta semana.';
                    var rest = this.horasRestantes;
                    var tipo = this.currentDocenteKey && this.currentDocenteKey.tipo === 'grupo' ? 'práctica' : 'teoría';
                    return 'Quedan ' + rest + ' hora(s) de ' + tipo + ' para esta semana (máx. ' + max + ').';
                },
                horasRestantesTextoClase: function() {
                    var rest = this.horasRestantes;
                    if (rest === null) return 'text-muted';
                    if (rest === 0) return 'text-danger';
                    return 'text-success';
                },
                currentDocenteKey: function() {
                    if (!this.docenteAsignacion) return null;
                    var opt = this.opcionesDocente.find(function(o) { return o.valor === this.docenteAsignacion; }.bind(this));
                    if (!opt) return null;
                    if (opt.tipo === 'seccion') return { tipo: 'seccion', id: opt.seccion_id };
                    if (opt.tipo === 'grupo') return { tipo: 'grupo', id: opt.grupo_id };
                    return null;
                },
                currentFuenteId: function() {
                    if (!this.docenteAsignacion) return null;
                    var partes = this.docenteAsignacion.split('-');
                    return partes.length >= 3 ? parseInt(partes[2], 10) : null;
                },
                sesionesProgramadasFiltradas: function() {
                    var fid = this.currentFuenteId;
                    if (fid == null) return [];
                    return (this.sesionesProgramadas || []).filter(function(s) {
                        return s.fuente_id != null && s.fuente_id === fid;
                    });
                },
                semanasParaCopiar: function() {
                    var actual = this.semanaSeleccionada;
                    return (this.semanas || []).filter(function(n) { return n !== actual; });
                }
            },
            mounted: function() {
                window.medicinaHorarioCalendarioState = this;
            },
            methods: {
                formatDateTime: function(str) {
                    if (!str) return '—';
                    if (typeof str === 'string' && str.indexOf(' ') !== -1 && str.indexOf('T') === -1) {
                        str = str.replace(' ', 'T');
                    }
                    var d = new Date(str);
                    if (isNaN(d.getTime())) return str;
                    var pad = function(n) { return n < 10 ? '0' + n : n; };
                    return pad(d.getDate()) + '/' + pad(d.getMonth() + 1) + ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes());
                },
                valorSeccionDocente: function(seccionId, docId) {
                    return 'seccion-' + seccionId + '-' + docId;
                },
                valorGrupoDocente: function(grupoId, docId) {
                    return 'grupo-' + grupoId + '-' + docId;
                },
                claseBadgeAsignacion: function(valor) {
                    return this.docenteAsignacion === valor
                        ? 'border-info border-2 bg-info text-white'
                        : 'bg-light text-dark';
                },
                tieneHorariosEnSemana: function(semana) {
                    return (this.sesionesProgramadas || []).some(function(s) { return s.semana === semana; });
                },
                getDocenteKeyFromFuenteId: function(fuenteId) {
                    if (fuenteId == null) return null;
                    var opt = this.opcionesDocente.find(function(o) {
                        var partes = o.valor.split('-');
                        return partes.length >= 3 && parseInt(partes[2], 10) === fuenteId;
                    });
                    if (!opt) return null;
                    if (opt.tipo === 'seccion') return { tipo: 'seccion', id: opt.seccion_id };
                    if (opt.tipo === 'grupo') return { tipo: 'grupo', id: opt.grupo_id };
                    return null;
                },
                copiarHorarios: function() {
                    var self = this;
                    if (!this.semanaCopiarOrigen) return;
                    var destino = this.semanaSeleccionada;
                    if (!confirm('¿Copiar el horario de la Semana ' + this.semanaCopiarOrigen + ' a la Semana ' + destino + '? Los horarios actuales de la semana ' + destino + ' se eliminarán.')) return;
                    var fd = new FormData();
                    fd.append('_token', this.csrfToken);
                    fd.append('curso_id', this.cursoId);
                    fd.append('semestre', this.semestre);
                    fd.append('semana_origen', this.semanaCopiarOrigen);
                    fd.append('semana_destino', destino);
                    fetch(this.copyWeekUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': this.csrfToken, 'Accept': 'application/json' },
                        body: fd
                    }).then(function(r) { return r.json().then(function(j) { return { ok: r.ok, json: j }; }); }).then(function(result) {
                        if (!result.ok || !result.json.ok) {
                            alert((result.json && result.json.message) ? result.json.message : 'Error al copiar.');
                            return;
                        }
                        var removed = result.json.removed_sesion_ids || [];
                        var created = result.json.created_events || [];
                        var cal = window.medicinaHorarioCalendario;
                        var removedEvents = (self.sesionesProgramadas || []).filter(function(s) { return removed.indexOf(s.id) !== -1; });
                        removedEvents.forEach(function(ev) {
                            var key = self.getDocenteKeyFromFuenteId(ev.fuente_id);
                            var start = ev.start ? new Date(typeof ev.start === 'string' && ev.start.indexOf(' ') !== -1 ? ev.start.replace(' ', 'T') : ev.start) : null;
                            var end = ev.end ? new Date(typeof ev.end === 'string' && ev.end.indexOf(' ') !== -1 ? ev.end.replace(' ', 'T') : ev.end) : null;
                            if (key && start && end && !isNaN(start.getTime()) && !isNaN(end.getTime())) {
                                for (var d = new Date(start); d < end; d.setHours(d.getHours() + 1)) {
                                    var day = (d.getDay() + 6) % 7;
                                    if (day <= 5) {
                                        self.horariosGuardados = self.horariosGuardados.filter(function(x) {
                                            if (x.dia !== day || x.hora !== d.getHours()) return true;
                                            if (key.tipo === 'seccion') return !(x.tipo === 'seccion' && x.seccion_id === key.id);
                                            if (key.tipo === 'grupo') return !(x.tipo === 'grupo' && x.grupo_id === key.id);
                                            return true;
                                        });
                                    }
                                }
                            }
                        });
                        self.sesionesProgramadas = self.sesionesProgramadas.filter(function(s) { return removed.indexOf(s.id) === -1; });
                        removed.forEach(function(id) {
                            if (cal) { var e = cal.getEventById(String(id)); if (e) e.remove(); }
                        });
                        created.forEach(function(ev) {
                            self.sesionesProgramadas.push({
                                id: ev.id,
                                semana: ev.semana,
                                start: ev.start,
                                end: ev.end,
                                title: ev.title,
                                fuente_id: ev.fuente_id
                            });
                            if (cal) {
                                cal.addEvent({ id: String(ev.id), title: ev.title, start: ev.start, end: ev.end, allDay: false });
                            }
                            var key = self.getDocenteKeyFromFuenteId(ev.fuente_id);
                            if (key && ev.start && ev.end) {
                                var start = new Date(typeof ev.start === 'string' && ev.start.indexOf(' ') !== -1 ? ev.start.replace(' ', 'T') : ev.start);
                                var end = new Date(typeof ev.end === 'string' && ev.end.indexOf(' ') !== -1 ? ev.end.replace(' ', 'T') : ev.end);
                                if (!isNaN(start.getTime()) && !isNaN(end.getTime())) {
                                    for (var d = new Date(start); d < end; d.setHours(d.getHours() + 1)) {
                                        var day = (d.getDay() + 6) % 7;
                                        if (day <= 5) {
                                            self.horariosGuardados.push({
                                                tipo: key.tipo,
                                                seccion_id: key.tipo === 'seccion' ? key.id : null,
                                                grupo_id: key.tipo === 'grupo' ? key.id : null,
                                                dia: day,
                                                hora: d.getHours()
                                            });
                                        }
                                    }
                                }
                            }
                        });
                        self.semanaCopiarOrigen = '';
                    }).catch(function() { alert('Error de conexión.'); });
                },
                copiarHorariosHacia: function() {
                    var self = this;
                    if (!this.semanasCopiarDestino || !this.semanasCopiarDestino.length) return;
                    var origen = this.semanaSeleccionada;
                    var destinos = (this.semanasCopiarDestino || []).map(function(n) { return parseInt(n, 10); }).filter(function(n) { return !isNaN(n); });
                    if (!destinos.length) return;
                    var destinosTexto = destinos.join(', ');
                    if (!confirm('¿Copiar el horario de la Semana ' + origen + ' (actual) a las semanas: ' + destinosTexto + '? Los horarios actuales de esas semanas se eliminarán.')) return;
                    var fd = new FormData();
                    fd.append('_token', this.csrfToken);
                    fd.append('curso_id', this.cursoId);
                    fd.append('semestre', this.semestre);
                    fd.append('semana_origen', origen);
                    destinos.forEach(function(n) {
                        fd.append('semana_destinos[]', n);
                    });
                    fetch(this.copyWeekUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': this.csrfToken, 'Accept': 'application/json' },
                        body: fd
                    }).then(function(r) { return r.json().then(function(j) { return { ok: r.ok, json: j }; }); }).then(function(result) {
                        if (!result.ok || !result.json.ok) {
                            alert((result.json && result.json.message) ? result.json.message : 'Error al copiar.');
                            return;
                        }
                        var removed = result.json.removed_sesion_ids || [];
                        var created = result.json.created_events || [];
                        var cal = window.medicinaHorarioCalendario;
                        var removedEvents = (self.sesionesProgramadas || []).filter(function(s) { return removed.indexOf(s.id) !== -1; });
                        removedEvents.forEach(function(ev) {
                            var key = self.getDocenteKeyFromFuenteId(ev.fuente_id);
                            var start = ev.start ? new Date(typeof ev.start === 'string' && ev.start.indexOf(' ') !== -1 ? ev.start.replace(' ', 'T') : ev.start) : null;
                            var end = ev.end ? new Date(typeof ev.end === 'string' && ev.end.indexOf(' ') !== -1 ? ev.end.replace(' ', 'T') : ev.end) : null;
                            if (key && start && end && !isNaN(start.getTime()) && !isNaN(end.getTime())) {
                                for (var d = new Date(start); d < end; d.setHours(d.getHours() + 1)) {
                                    var day = (d.getDay() + 6) % 7;
                                    if (day <= 5) {
                                        self.horariosGuardados = self.horariosGuardados.filter(function(x) {
                                            if (x.dia !== day || x.hora !== d.getHours()) return true;
                                            if (key.tipo === 'seccion') return !(x.tipo === 'seccion' && x.seccion_id === key.id);
                                            if (key.tipo === 'grupo') return !(x.tipo === 'grupo' && x.grupo_id === key.id);
                                            return true;
                                        });
                                    }
                                }
                            }
                        });
                        self.sesionesProgramadas = self.sesionesProgramadas.filter(function(s) { return removed.indexOf(s.id) === -1; });
                        removed.forEach(function(id) {
                            if (cal) { var e = cal.getEventById(String(id)); if (e) e.remove(); }
                        });
                        created.forEach(function(ev) {
                            self.sesionesProgramadas.push({
                                id: ev.id,
                                semana: ev.semana,
                                start: ev.start,
                                end: ev.end,
                                title: ev.title,
                                fuente_id: ev.fuente_id
                            });
                            if (cal) {
                                cal.addEvent({ id: String(ev.id), title: ev.title, start: ev.start, end: ev.end, allDay: false });
                            }
                            var key = self.getDocenteKeyFromFuenteId(ev.fuente_id);
                            if (key && ev.start && ev.end) {
                                var start = new Date(typeof ev.start === 'string' && ev.start.indexOf(' ') !== -1 ? ev.start.replace(' ', 'T') : ev.start);
                                var end = new Date(typeof ev.end === 'string' && ev.end.indexOf(' ') !== -1 ? ev.end.replace(' ', 'T') : ev.end);
                                if (!isNaN(start.getTime()) && !isNaN(end.getTime())) {
                                    for (var d = new Date(start); d < end; d.setHours(d.getHours() + 1)) {
                                        var day = (d.getDay() + 6) % 7;
                                        if (day <= 5) {
                                            self.horariosGuardados.push({
                                                tipo: key.tipo,
                                                seccion_id: key.tipo === 'seccion' ? key.id : null,
                                                grupo_id: key.tipo === 'grupo' ? key.id : null,
                                                dia: day,
                                                hora: d.getHours()
                                            });
                                        }
                                    }
                                }
                            }
                        });
                        self.semanasCopiarDestino = [];
                    }).catch(function() { alert('Error de conexión.'); });
                },
                eliminarSesion: function(s) {
                    if (!s || !s.id) return;
                    if (!confirm('¿Eliminar esta sesión?')) return;
                    var state = this;
                    var fd = new FormData();
                    fd.append('_token', state.csrfToken);
                    fd.append('_method', 'DELETE');
                    fd.append('sesion_ids[]', s.id);
                    fetch(state.destroyUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': state.csrfToken, 'Accept': 'application/json' },
                        body: fd
                    }).then(function(r) { return r.json(); }).then(function(res) {
                        if (res && res.ok) {
                            state.sesionesProgramadas = state.sesionesProgramadas.filter(function(x) { return x.id !== s.id; });
                            var cal = window.medicinaHorarioCalendario;
                            if (cal) {
                                var ev = cal.getEventById(String(s.id));
                                if (ev) ev.remove();
                            }
                            if (s.start && s.end && state.horariosGuardados && state.currentDocenteKey) {
                                var key = state.currentDocenteKey;
                                var start = new Date(typeof s.start === 'string' && s.start.indexOf(' ') !== -1 ? s.start.replace(' ', 'T') : s.start);
                                var end = new Date(typeof s.end === 'string' && s.end.indexOf(' ') !== -1 ? s.end.replace(' ', 'T') : s.end);
                                var slotsToRemove = [];
                                for (var d = new Date(start); d < end; d.setHours(d.getHours() + 1)) {
                                    var day = (d.getDay() + 6) % 7;
                                    if (day <= 5) slotsToRemove.push({ dia: day, hora: d.getHours() });
                                }
                                state.horariosGuardados = state.horariosGuardados.filter(function(x) {
                                    var match = slotsToRemove.some(function(slot) { return x.dia === slot.dia && x.hora === slot.hora; });
                                    if (!match) return true;
                                    if (key.tipo === 'seccion') return !(x.tipo === 'seccion' && x.seccion_id === key.id);
                                    if (key.tipo === 'grupo') return !(x.tipo === 'grupo' && x.grupo_id === key.id);
                                    return true;
                                });
                            }
                        }
                    }).catch(function() { alert('Error al eliminar.'); });
                }
            }
        }).mount('#app-horario-calendario');
    })();
    </script>
    @endif
@endsection
