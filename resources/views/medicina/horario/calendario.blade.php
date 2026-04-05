@extends('layouts.nifty4.app')

@section('header')
    <style>
        .horario-grid {
            min-width: 760px;
        }
        .horario-grid table {
            table-layout: fixed;
            width: 100%;
        }
        .horario-grid-time {
            width: 120px;
            background: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }
        .horario-grid-cell {
            cursor: pointer;
            height: 2.6rem;
            transition: background-color .12s ease;
        }
        .horario-grid-cell:hover {
            background: #f3f6ff;
        }
        .horario-grid-cell-occupied {
            font-weight: 600;
        }
        .horario-grid-cell-occupied:hover {
            filter: brightness(0.96);
        }
        .horario-grid-cell-disabled {
            background: #f8f9fa;
            color: #adb5bd;
            cursor: not-allowed;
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
            {{-- Grilla horaria custom --}}
            <div class="col-12 col-lg-8">
                <div class="card border h-100">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <h5 class="m-0">Calendario / Horario</h5>
                    </div>
                    <div class="card-body p-2 overflow-auto">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm" @click="semanaAnterior">
                                <i class="psi-arrow-left"></i> Semana anterior
                            </button>
                            <div class="small fw-semibold text-primary">
                                Semana @{{ semanaSeleccionada }} ( @{{ weekRangeText }} )
                            </div>
                            <button type="button" class="btn btn-outline-secondary btn-sm" @click="semanaSiguiente">
                                Semana siguiente <i class="psi-arrow-right"></i>
                            </button>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="mostrar_todos_horarios" v-model="mostrarTodosHorariosCurso">
                            <label class="form-check-label small" for="mostrar_todos_horarios">
                                Mostrar todos los horarios del curso
                            </label>
                        </div>
                        <div class="horario-grid table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="horario-grid-time text-center">Horario</th>
                                        <th v-for="d in diasSemana" :key="'head-'+d.index" class="text-center">
                                            @{{ d.label }}<br>
                                            <small class="text-muted">@{{ d.fecha }}</small>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="b in horasProgramables" :key="'row-'+b.id">
                                        <td class="horario-grid-time text-center">@{{ b.hora_inicio_alt }} - @{{ b.hora_fin_alt }}</td>
                                        <td
                                            v-for="d in diasSemana"
                                            :key="'c-'+b.id+'-'+d.index"
                                            class="text-center horario-grid-cell"
                                            :class="celdaClass(d.index, b)"
                                            :style="celdaStyle(d.index, b)"
                                            @click="toggleCelda(d.index, b)"
                                        >
                                            <span v-if="sesionEnCelda(d.index, b)" class="small fw-semibold">
                                                @{{ getCeldaOcupadaLabel(sesionEnCelda(d.index, b)) }}
                                            </span>
                                            <span v-else class="text-muted small">—</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="small text-muted mt-2 mb-0">
                            Clic en celda vacía para registrar una sesión. Clic en celda ocupada para eliminarla.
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
                                                  :class="claseBadgeAsignacion(valorSeccionDocente(sec.id, doc.id))">@{{ doc.docente_nombre || '—' }}@{{ doc.es_principal ? ' (Coordinador)' : ' (Apoyo)' }}</span>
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
                        <p class="small text-muted mb-2" v-if="mostrarTodosHorariosCurso">Mostrando todas las sesiones del curso en la semana seleccionada.</p>
                        <p class="small text-muted mb-2" v-else-if="docenteAsignacion">Solo se muestran las del docente seleccionado.</p>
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
    <script>
    (function() {
        var horasProgramables = {!! json_encode($horasProgramables ?? []) !!};
        var two = function(n) { return n < 10 ? '0' + n : '' + n; };
        var slotKeyFn = function(slot) {
            return slot.dia + '-' + two(parseInt(slot.hora, 10)) + ':' + two(parseInt(slot.minuto || 0, 10));
        };
        var normalizeDate = function(value) {
            if (!value) return null;
            if (typeof value === 'string' && value.indexOf(' ') !== -1 && value.indexOf('T') === -1) {
                value = value.replace(' ', 'T');
            }
            var d = new Date(value);
            return isNaN(d.getTime()) ? null : d;
        };
        var blocksForEvent = function(start, end) {
            var s = normalizeDate(start);
            var e = normalizeDate(end);
            if (!s || !e || s >= e) return [];
            var dia = (s.getDay() + 6) % 7;
            var finDia = (e.getDay() + 6) % 7;
            if (dia > 5 || dia !== finDia) return [];
            var minStart = s.getHours() * 60 + s.getMinutes();
            var minEnd = e.getHours() * 60 + e.getMinutes();
            return horasProgramables.filter(function(b) {
                var from = parseInt(b.hora, 10) * 60 + parseInt(b.minuto, 10);
                var to = parseInt(b.fin_hora, 10) * 60 + parseInt(b.fin_minuto, 10);
                return from >= minStart && to <= minEnd;
            }).map(function(b) {
                return {
                    dia: dia,
                    hora: parseInt(b.hora, 10),
                    minuto: parseInt(b.minuto, 10),
                    fin_hora: parseInt(b.fin_hora, 10),
                    fin_minuto: parseInt(b.fin_minuto, 10),
                    block_id: b.id
                };
            });
        };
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
            fechaBaseSemana1: '{{ $fechaBaseSemana1 ?? "2026-04-06" }}',
            semanaCopiarOrigen: '',
            semanasCopiarDestino: [],
            mostrarTodosHorariosCurso: false,
            horasProgramables: horasProgramables,
        };
        Vue.createApp({
            data: function() { return initialData; },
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
                    return null;
                },
                horasAsignadas: function() {
                    var key = this.currentDocenteKey;
                    if (!key) return 0;
                    var set = {};
                    this.horariosGuardados.forEach(function(s) {
                        if (key.tipo === 'seccion' && s.tipo === 'seccion' && s.seccion_id === key.id) set[slotKeyFn(s)] = true;
                        if (key.tipo === 'grupo' && s.tipo === 'grupo' && s.grupo_id === key.id) set[slotKeyFn(s)] = true;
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
                currentFuenteTipo: function() {
                    if (!this.docenteAsignacion) return null;
                    var partes = this.docenteAsignacion.split('-');
                    return partes.length >= 3 ? partes[0] : null;
                },
                currentFuenteRef: function() {
                    if (this.currentFuenteId == null || !this.currentFuenteTipo) return null;
                    return { tipo: this.currentFuenteTipo, id: parseInt(this.currentFuenteId, 10) };
                },
                currentDocenteId: function() {
                    if (!this.docenteAsignacion) return null;
                    var opt = this.opcionesDocente.find(function(o) { return o.valor === this.docenteAsignacion; }.bind(this));
                    if (!opt || opt.docente_id == null) return null;
                    return parseInt(opt.docente_id, 10);
                },
                currentFuenteIdsDelDocente: function() {
                    var docenteId = this.currentDocenteId;
                    if (docenteId == null) return [];
                    return (this.opcionesDocente || [])
                        .filter(function(o) { return o.docente_id != null && parseInt(o.docente_id, 10) === docenteId; })
                        .map(function(o) {
                            var partes = o.valor.split('-');
                            if (partes.length < 3) return null;
                            return { tipo: partes[0], id: parseInt(partes[2], 10) };
                        })
                        .filter(function(v) { return v != null && !isNaN(v.id); });
                },
                sesionesProgramadasFiltradas: function() {
                    if (this.mostrarTodosHorariosCurso) {
                        var semanaActual = parseInt(this.semanaSeleccionada, 10);
                        return (this.sesionesProgramadas || []).filter(function(s) {
                            return parseInt(s.semana, 10) === semanaActual;
                        });
                    }
                    var fuentes = this.currentFuenteIdsDelDocente;
                    if (!fuentes.length) return [];
                    return (this.sesionesProgramadas || []).filter(function(s) {
                        if (s.fuente_id == null) return false;
                        var sid = parseInt(s.fuente_id, 10);
                        var stipo = s.fuente_tipo || null;
                        return fuentes.some(function(f) {
                            if (sid !== f.id) return false;
                            return stipo ? stipo === f.tipo : true;
                        });
                    });
                },
                semanasParaCopiar: function() {
                    var actual = this.semanaSeleccionada;
                    return (this.semanas || []).filter(function(n) { return n !== actual; });
                },
                diasSemana: function() {
                    var base = this.semanaBaseDate ? new Date(this.semanaBaseDate) : null;
                    var labels = [
                        { index: 0, label: 'Lun' },
                        { index: 1, label: 'Mar' },
                        { index: 2, label: 'Mié' },
                        { index: 3, label: 'Jue' },
                        { index: 4, label: 'Vie' },
                        { index: 5, label: 'Sáb' }
                    ];
                    return labels.map(function(item) {
                        var fecha = '—';
                        if (base) {
                            var d = new Date(base);
                            d.setDate(d.getDate() + item.index);
                            fecha = two(d.getDate()) + '/' + two(d.getMonth() + 1);
                        }
                        return Object.assign({}, item, { fecha: fecha });
                    });
                },
                semanaBaseDate: function() {
                    var base = new Date(this.fechaBaseSemana1 + 'T00:00:00');
                    if (isNaN(base.getTime())) return null;
                    base.setDate(base.getDate() + (parseInt(this.semanaSeleccionada, 10) - 1) * 7);
                    return base;
                },
                weekRangeText: function() {
                    if (!this.semanaBaseDate) return '—';
                    var ini = new Date(this.semanaBaseDate);
                    var fin = new Date(this.semanaBaseDate);
                    fin.setDate(fin.getDate() + 5);
                    var fmt = function(d) { return two(d.getDate()) + '/' + two(d.getMonth() + 1); };
                    return fmt(ini) + ' - ' + fmt(fin);
                },
                docenteColorMap: function() {
                    var palette = ['#1d4ed8', '#0f766e', '#7c3aed', '#b45309', '#be123c', '#0369a1', '#4d7c0f', '#6d28d9'];
                    var map = {};
                    var docenteIds = [];
                    (this.opcionesDocente || []).forEach(function(opt) {
                        if (opt.docente_id != null) {
                            docenteIds.push(parseInt(opt.docente_id, 10));
                        }
                    });
                    var unique = Array.from(new Set(docenteIds));
                    unique.forEach(function(docId, idx) {
                        map[docId] = palette[idx % palette.length];
                    });
                    return map;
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
                formatLocalDateTimeForState: function(d) {
                    if (!d || isNaN(d.getTime())) return '';
                    var pad = function(n) { return n < 10 ? '0' + n : n; };
                    return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':00';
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
                semanaAnterior: function() {
                    if (this.semanaSeleccionada > 1) this.semanaSeleccionada--;
                },
                semanaSiguiente: function() {
                    var maxSemana = (this.semanas && this.semanas.length) ? Math.max.apply(Math, this.semanas) : 16;
                    if (this.semanaSeleccionada < maxSemana) this.semanaSeleccionada++;
                },
                getSlotsForEvent: function(ev) {
                    return blocksForEvent(ev.start, ev.end);
                },
                sessionMatchesCurrentFilter: function(s) {
                    var sem = parseInt(this.semanaSeleccionada, 10);
                    if (parseInt(s.semana, 10) !== sem) return false;
                    if (this.mostrarTodosHorariosCurso) return true;
                    var fuentes = this.currentFuenteIdsDelDocente;
                    if (!fuentes.length || s.fuente_id == null) return false;
                    var sid = parseInt(s.fuente_id, 10);
                    var stipo = s.fuente_tipo || null;
                    return fuentes.some(function(f) {
                        if (sid !== f.id) return false;
                        return stipo ? stipo === f.tipo : true;
                    });
                },
                sesionEnCelda: function(dia, bloque) {
                    var self = this;
                    return (this.sesionesProgramadas || []).find(function(s) {
                        if (!self.sessionMatchesCurrentFilter(s)) return false;
                        return self.getSlotsForEvent(s).some(function(slot) {
                            return slot.dia === dia && parseInt(slot.block_id, 10) === parseInt(bloque.id, 10);
                        });
                    }) || null;
                },
                celdaClass: function(dia, bloque) {
                    if (!this.docenteAsignacion || !this.ambiente || !this.semanaSeleccionada) {
                        return 'horario-grid-cell-disabled';
                    }
                    return this.sesionEnCelda(dia, bloque) ? 'horario-grid-cell-occupied' : '';
                },
                getDocenteIdFromFuenteId: function(fuenteId, fuenteTipo) {
                    if (fuenteId == null) return null;
                    var opt = this.opcionesDocente.find(function(o) {
                        var partes = o.valor.split('-');
                        if (partes.length < 3) return false;
                        if (parseInt(partes[2], 10) !== parseInt(fuenteId, 10)) return false;
                        return fuenteTipo ? partes[0] === fuenteTipo : true;
                    });
                    if (!opt) return null;
                    return opt.docente_id != null ? parseInt(opt.docente_id, 10) : null;
                },
                getFuenteEtiquetaById: function(fuenteId, fuenteTipo) {
                    if (fuenteId == null) return '';
                    var opt = this.opcionesDocente.find(function(o) {
                        var partes = o.valor.split('-');
                        if (partes.length < 3) return false;
                        if (parseInt(partes[2], 10) !== parseInt(fuenteId, 10)) return false;
                        return fuenteTipo ? partes[0] === fuenteTipo : true;
                    });
                    return opt && opt.etiqueta ? opt.etiqueta : '';
                },
                getCeldaOcupadaLabel: function(sesion) {
                    if (!sesion) return 'Ocupado';
                    var ambiente = sesion.ambiente || 'Ocupado';
                    var etiqueta = this.getFuenteEtiquetaById(sesion.fuente_id, sesion.fuente_tipo || null);
                    if (!etiqueta) return ambiente;
                    var seccionGrupo = etiqueta.split(' - ')[0] || etiqueta;
                    return ambiente + ' | ' + seccionGrupo;
                },
                celdaStyle: function(dia, bloque) {
                    var sesion = this.sesionEnCelda(dia, bloque);
                    if (!sesion) return {};
                    var docenteId = this.getDocenteIdFromFuenteId(sesion.fuente_id, sesion.fuente_tipo || null);
                    var color = docenteId != null ? this.docenteColorMap[docenteId] : null;
                    if (!color) return {};
                    return {
                        backgroundColor: color + '22',
                        borderColor: color,
                        color: color
                    };
                },
                toggleCelda: function(dia, bloque) {
                    if (!this.docenteAsignacion || !this.ambiente || !this.semanaSeleccionada) {
                        alert('Seleccione ambiente, docente y semana antes de asignar horarios.');
                        return;
                    }
                    var existing = this.sesionEnCelda(dia, bloque);
                    if (existing) {
                        this.eliminarSesion(existing);
                        return;
                    }
                    var self = this;
                    var docenteLabel = '';
                    if (this.opcionesDocente && this.opcionesDocente.length) {
                        var opt = this.opcionesDocente.find(function(o) { return o.valor === self.docenteAsignacion; });
                        if (opt && opt.etiqueta) docenteLabel = opt.etiqueta;
                    }
                    var title = (docenteLabel || 'Horario') + ' - ' + this.ambiente;
                    var fd = new FormData();
                    fd.append('_token', this.csrfToken);
                    fd.append('curso_id', this.cursoId);
                    fd.append('docente_asignacion', this.docenteAsignacion);
                    fd.append('ambiente', this.ambiente);
                    fd.append('semanas[]', this.semanaSeleccionada);
                    fd.append('slots[0][dia]', dia);
                    fd.append('slots[0][hora]', bloque.hora);
                    fd.append('slots[0][minuto]', bloque.minuto);
                    fd.append('slots[0][fin_hora]', bloque.fin_hora);
                    fd.append('slots[0][fin_minuto]', bloque.fin_minuto);
                    fetch(this.storeUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': this.csrfToken, 'Accept': 'application/json' },
                        body: fd
                    }).then(function(r) { return r.json().then(function(j) { return { ok: r.ok, json: j }; }); })
                    .then(function(result) {
                        if (!result.ok || !result.json.ok) {
                            alert((result.json && result.json.message) ? result.json.message : 'Error al guardar.');
                            return;
                        }
                        var base = self.semanaBaseDate ? new Date(self.semanaBaseDate) : null;
                        if (!base) return;
                        base.setDate(base.getDate() + dia);
                        var start = new Date(base);
                        start.setHours(parseInt(bloque.hora, 10), parseInt(bloque.minuto, 10), 0, 0);
                        var end = new Date(base);
                        end.setHours(parseInt(bloque.fin_hora, 10), parseInt(bloque.fin_minuto, 10), 0, 0);
                        var sesionIds = (result.json.sesion_ids && result.json.sesion_ids.length) ? result.json.sesion_ids : [];
                        if (self.horariosGuardados) {
                            self.horariosGuardados.push({
                                tipo: self.currentDocenteKey ? self.currentDocenteKey.tipo : 'seccion',
                                seccion_id: self.currentDocenteKey && self.currentDocenteKey.tipo === 'seccion' ? self.currentDocenteKey.id : null,
                                grupo_id: self.currentDocenteKey && self.currentDocenteKey.tipo === 'grupo' ? self.currentDocenteKey.id : null,
                                dia: dia,
                                hora: parseInt(bloque.hora, 10),
                                minuto: parseInt(bloque.minuto, 10),
                                fin_hora: parseInt(bloque.fin_hora, 10),
                                fin_minuto: parseInt(bloque.fin_minuto, 10)
                            });
                        }
                        if (self.sesionesProgramadas && sesionIds.length) {
                            self.sesionesProgramadas.push({
                                id: sesionIds[0],
                                semana: parseInt(self.semanaSeleccionada, 10),
                                start: self.formatLocalDateTimeForState(start),
                                end: self.formatLocalDateTimeForState(end),
                                title: title,
                                ambiente: self.ambiente,
                                fuente_tipo: self.currentFuenteTipo || null,
                                fuente_id: self.currentFuenteId != null ? parseInt(self.currentFuenteId, 10) : null
                            });
                        }
                    }).catch(function() {
                        alert('Error de conexión.');
                    });
                },
                tieneHorariosEnSemana: function(semana) {
                    return (this.sesionesProgramadas || []).some(function(s) { return s.semana === semana; });
                },
                getDocenteKeyFromFuenteId: function(fuenteId, fuenteTipo) {
                    if (fuenteId == null) return null;
                    var opt = this.opcionesDocente.find(function(o) {
                        var partes = o.valor.split('-');
                        if (partes.length < 3 || parseInt(partes[2], 10) !== parseInt(fuenteId, 10)) return false;
                        return fuenteTipo ? partes[0] === fuenteTipo : true;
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
                        var removedEvents = (self.sesionesProgramadas || []).filter(function(s) { return removed.indexOf(s.id) !== -1; });
                        removedEvents.forEach(function(ev) {
                            var key = self.getDocenteKeyFromFuenteId(ev.fuente_id, ev.fuente_tipo || null);
                            var start = normalizeDate(ev.start);
                            var end = normalizeDate(ev.end);
                            if (key && start && end && !isNaN(start.getTime()) && !isNaN(end.getTime())) {
                                var slotsToRemove = blocksForEvent(start, end);
                                self.horariosGuardados = self.horariosGuardados.filter(function(x) {
                                    var match = slotsToRemove.some(function(slot) { return slotKeyFn(slot) === slotKeyFn(x); });
                                    if (!match) return true;
                                    if (key.tipo === 'seccion') return !(x.tipo === 'seccion' && x.seccion_id === key.id);
                                    if (key.tipo === 'grupo') return !(x.tipo === 'grupo' && x.grupo_id === key.id);
                                    return true;
                                });
                            }
                        });
                        self.sesionesProgramadas = self.sesionesProgramadas.filter(function(s) { return removed.indexOf(s.id) === -1; });
                        created.forEach(function(ev) {
                            self.sesionesProgramadas.push({
                                id: ev.id,
                                semana: ev.semana,
                                start: ev.start,
                                end: ev.end,
                                title: ev.title,
                                ambiente: ev.ambiente || null,
                                fuente_tipo: ev.fuente_tipo || null,
                                fuente_id: ev.fuente_id
                            });
                            var key = self.getDocenteKeyFromFuenteId(ev.fuente_id, ev.fuente_tipo || null);
                            if (key && ev.start && ev.end) {
                                var start = normalizeDate(ev.start);
                                var end = normalizeDate(ev.end);
                                if (!isNaN(start.getTime()) && !isNaN(end.getTime())) {
                                    blocksForEvent(start, end).forEach(function(slot) {
                                        self.horariosGuardados.push({
                                            tipo: key.tipo,
                                            seccion_id: key.tipo === 'seccion' ? key.id : null,
                                            grupo_id: key.tipo === 'grupo' ? key.id : null,
                                            dia: slot.dia,
                                            hora: slot.hora,
                                            minuto: slot.minuto,
                                            fin_hora: slot.fin_hora,
                                            fin_minuto: slot.fin_minuto
                                        });
                                    });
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
                        var removedEvents = (self.sesionesProgramadas || []).filter(function(s) { return removed.indexOf(s.id) !== -1; });
                        removedEvents.forEach(function(ev) {
                            var key = self.getDocenteKeyFromFuenteId(ev.fuente_id, ev.fuente_tipo || null);
                            var start = normalizeDate(ev.start);
                            var end = normalizeDate(ev.end);
                            if (key && start && end && !isNaN(start.getTime()) && !isNaN(end.getTime())) {
                                var slotsToRemove = blocksForEvent(start, end);
                                self.horariosGuardados = self.horariosGuardados.filter(function(x) {
                                    var match = slotsToRemove.some(function(slot) { return slotKeyFn(slot) === slotKeyFn(x); });
                                    if (!match) return true;
                                    if (key.tipo === 'seccion') return !(x.tipo === 'seccion' && x.seccion_id === key.id);
                                    if (key.tipo === 'grupo') return !(x.tipo === 'grupo' && x.grupo_id === key.id);
                                    return true;
                                });
                            }
                        });
                        self.sesionesProgramadas = self.sesionesProgramadas.filter(function(s) { return removed.indexOf(s.id) === -1; });
                        created.forEach(function(ev) {
                            self.sesionesProgramadas.push({
                                id: ev.id,
                                semana: ev.semana,
                                start: ev.start,
                                end: ev.end,
                                title: ev.title,
                                ambiente: ev.ambiente || null,
                                fuente_tipo: ev.fuente_tipo || null,
                                fuente_id: ev.fuente_id
                            });
                            var key = self.getDocenteKeyFromFuenteId(ev.fuente_id, ev.fuente_tipo || null);
                            if (key && ev.start && ev.end) {
                                var start = normalizeDate(ev.start);
                                var end = normalizeDate(ev.end);
                                if (!isNaN(start.getTime()) && !isNaN(end.getTime())) {
                                    blocksForEvent(start, end).forEach(function(slot) {
                                        self.horariosGuardados.push({
                                            tipo: key.tipo,
                                            seccion_id: key.tipo === 'seccion' ? key.id : null,
                                            grupo_id: key.tipo === 'grupo' ? key.id : null,
                                            dia: slot.dia,
                                            hora: slot.hora,
                                            minuto: slot.minuto,
                                            fin_hora: slot.fin_hora,
                                            fin_minuto: slot.fin_minuto
                                        });
                                    });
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
                            if (s.start && s.end && state.horariosGuardados && state.currentDocenteKey) {
                                var key = state.currentDocenteKey;
                                var start = normalizeDate(s.start);
                                var end = normalizeDate(s.end);
                                var slotsToRemove = blocksForEvent(start, end);
                                state.horariosGuardados = state.horariosGuardados.filter(function(x) {
                                    var match = slotsToRemove.some(function(slot) { return slotKeyFn(slot) === slotKeyFn(x); });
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
