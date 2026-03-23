@extends('layouts.nifty4.app')

@section('header')
    <div class="content__wrap py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('medicina.carga.index') }}" class="text-decoration-none">Medicina - Carga</a></li>
                <li class="breadcrumb-item active" aria-current="page">Horarios</li>
            </ol>
        </nav>
        <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Programación de horarios</h1>
        <p class="lead">Seleccione departamento académico, semestre y curso.</p>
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
                        <button type="button" class="btn btn-icon btn-secondary btn-xs" data-bs-toggle="collapse" data-bs-target="#medicina-horario-filtros" aria-expanded="true" aria-controls="medicina-horario-filtros">
                            <i class="psi-min"></i>
                        </button>
                    </div>
                </div>
                <div id="medicina-horario-filtros" class="collapse show">
                    <div class="card-body">
                        <form action="{{ route('medicina.horario.index') }}" method="GET" class="row g-2 align-items-end">
                            <div class="col-12 col-md-6 col-lg-3">
                                <label for="departamento" class="form-label">Departamento académico</label>
                                <select name="departamento" id="departamento" class="form-select" onchange="this.form.submit()">
                                    @foreach ($departamentos as $dep)
                                        <option value="{{ $dep->id }}" {{ (string) $dep->id === (string) $departamento ? 'selected' : '' }}>
                                            {{ $dep->nombre }}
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
                                No hay cursos con múltiples docentes para el departamento y semestre seleccionados. Utilice <a href="{{ route('medicina.carga.index') }}?departamento={{ $departamento }}&semestre={{ urlencode($semestre) }}">Carga</a> para configurarlos.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($curso)
        <style>
            .calendario-horario .celda-slot:hover { background-color: rgba(13, 110, 253, 0.15) !important; }
        </style>
        <div id="app-horario" class="row g-3">
            {{-- Calendario --}}
            <div class="col-12 col-lg-8">
                <div class="card border h-100">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <h5 class="m-0">Calendario / Horario</h5>
                        <span v-if="slotSeleccionadoTexto" class="badge bg-primary">@{{ slotSeleccionadoTexto }}</span>
                    </div>
                    <div class="card-body p-2 overflow-auto">
                        <table class="table table-bordered table-sm mb-0 calendario-horario">
                            <thead>
                                <tr>
                                    <th class="bg-light text-center" style="width: 4rem;">Hora</th>
                                    <th v-for="(d, i) in diasCalendario" :key="i" class="bg-light text-center">@{{ d }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="h in horasCalendario" :key="h">
                                    <td class="text-end text-muted small pe-2">@{{ formatoHora(h) }}</td>
                                    <td v-for="(d, di) in diasCalendario" :key="di"
                                        class="celda-slot text-center p-1"
                                        :class="[
                                            { 'bg-success bg-opacity-25': isSlotOcupado(di, h) },
                                            { 'bg-primary bg-opacity-25 border-primary border-2': isSlotSeleccionado(di, h) },
                                            { 'celda-deshabilitada': !puedeSeleccionarSlot }
                                        ]"
                                        :style="puedeSeleccionarSlot ? 'min-width: 2.5rem; cursor: pointer;' : 'min-width: 2.5rem; cursor: not-allowed; opacity: 0.7;'"
                                        @click="onClickSlot(di, h)">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <p class="small text-muted mt-2 mb-0">
                            <span v-if="!puedeSeleccionarSlot">Seleccione docente, al menos una semana y un ambiente para asignar horarios.</span>
                            <span v-else>Haga clic en una celda vacía para asignar; en una celda ocupada (verde) para eliminar ese horario.</span>
                        </p>
                        <div v-if="mensajeGuardado" class="alert alert-success alert-sm mt-2 mb-0 py-2">@{{ mensajeGuardado }}</div>
                        <div v-if="mensajeError" class="alert alert-danger alert-sm mt-2 mb-0 py-2">@{{ mensajeError }}</div>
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
                        {{-- Datos del curso --}}
                        <h6 class="text-uppercase text-muted small mb-2">Datos del curso</h6>
                        <ul class="list-unstyled small mb-3">
                            <li><strong>Nombre:</strong> @{{ curso.Nombre }}</li>
                            <li><strong>Horas:</strong> @{{ horasCursoTexto }}</li>
                            <li><strong>Créditos:</strong> @{{ curso.NumeroCreditos ?? '—' }}</li>
                        </ul>


                        {{-- Ambiente --}}
                        <h6 class="text-uppercase text-muted small mb-2">Ambiente</h6>
                        <select class="form-select form-select-sm mb-4" v-model="ambiente">
                            <option value="">-- Seleccione ambiente --</option>
                            <option v-for="a in ambientes" :key="a.Ambiente" :value="a.Ambiente">@{{ a.Ambiente }}</option>
                        </select>
                        
                        {{-- Asignar horario a --}}
                        <h6 class="text-uppercase text-muted small mb-1">Asignar horario a</h6>
                        <p class="small text-muted mb-2">Seleccione el docente (sección o grupo) al que se le asignará el horario.</p>
                        <template v-if="opcionesDocente.length">
                            <select class="form-select form-select-sm mb-2" v-model="docenteAsignacion">
                                <option value="">-- Seleccione docente --</option>
                                <option v-for="opt in opcionesDocente" :key="opt.valor" :value="opt.valor">@{{ opt.etiqueta }}</option>
                            </select>
                            <p class="small mb-3" :class="horasRestantesTextoClase">
                                <strong>@{{ horasRestantesTexto }}</strong>
                            </p>
                        </template>
                        <p v-else class="small text-muted mb-3">No hay secciones ni grupos con docentes. Configure la carga del curso primero.</p>

                        {{-- Secciones y grupos --}}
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

                        {{-- Semanas --}}
                        <h6 class="text-uppercase text-muted small mb-2">Semanas</h6>
                        <p class="small text-muted mb-2">Seleccione una o más semanas.</p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <template v-for="num in semanas" :key="num">
                                <input type="checkbox" class="btn-check" :value="num" v-model="semanasSeleccionadas" :id="'semana_' + num" autocomplete="off">
                                <label class="btn btn-outline-primary btn-sm" :for="'semana_' + num">@{{ num }}</label>
                            </template>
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
        var horasArr = [];
        for (var h = 7; h <= 21; h++) horasArr.push(h);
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
            semanasSeleccionadas: [],
            ambiente: '',
            diasCalendario: ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
            horasCalendario: horasArr,
            slotSeleccionado: null,
            cursoId: {{ (int) $curso_id }},
            storeUrl: '{{ route("medicina.horario.store") }}',
            destroyUrl: '{{ route("medicina.horario.destroy") }}',
            csrfToken: '{{ csrf_token() }}',
            horariosGuardados: {!! json_encode(isset($horariosGuardados) ? $horariosGuardados : []) !!},
            mensajeGuardado: '',
            mensajeError: ''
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
                slotSeleccionadoTexto: function() {
                    if (!this.slotSeleccionado) return '';
                    var d = this.diasCalendario[this.slotSeleccionado.dia];
                    var h = this.formatoHora(this.slotSeleccionado.hora);
                    return d + ' ' + h;
                },
                puedeSeleccionarSlot: function() {
                    if (!this.ambiente || this.semanasSeleccionadas.length === 0 || !this.docenteAsignacion) return false;
                    var rest = this.horasRestantes;
                    return rest === null || rest > 0;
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
                horasRestantes: function() {
                    var max = this.horasMaximas;
                    if (max == null) return null;
                    return Math.max(0, max - this.horasAsignadas);
                },
                horasRestantesTexto: function() {
                    var max = this.horasMaximas;
                    if (max == null) return 'Sin límite de horas.';
                    var rest = this.horasRestantes;
                    var tipo = this.currentDocenteKey && this.currentDocenteKey.tipo === 'grupo' ? 'práctica' : 'teoría';
                    return 'Quedan ' + rest + ' hora(s) de ' + tipo + ' (máx. ' + max + ').';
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
                }
            },
            methods: {
                formatoHora: function(h) {
                    return (h < 10 ? '0' : '') + h + ':00';
                },
                isSlotSeleccionado: function(diaIndex, hora) {
                    return this.slotSeleccionado &&
                        this.slotSeleccionado.dia === diaIndex &&
                        this.slotSeleccionado.hora === hora;
                },
                isSlotOcupado: function(diaIndex, hora) {
                    var key = this.currentDocenteKey;
                    if (!key) return false;
                    return this.horariosGuardados.some(function(s) {
                        return s.dia === diaIndex && s.hora === hora &&
                            ((key.tipo === 'seccion' && s.tipo === 'seccion' && s.seccion_id === key.id) ||
                             (key.tipo === 'grupo' && s.tipo === 'grupo' && s.grupo_id === key.id));
                    });
                },
                onClickSlot: function(diaIndex, hora) {
                    if (!this.docenteAsignacion) return;
                    if (this.isSlotOcupado(diaIndex, hora)) {
                        this.eliminarSlot(diaIndex, hora);
                        return;
                    }
                    if (!this.puedeSeleccionarSlot) return;
                    this.asignarSlot(diaIndex, hora);
                },
                eliminarSlot: function(diaIndex, hora) {
                    var self = this;
                    self.mensajeGuardado = '';
                    self.mensajeError = '';
                    var fd = new FormData();
                    fd.append('_token', self.csrfToken);
                    fd.append('_method', 'DELETE');
                    fd.append('curso_id', self.cursoId);
                    fd.append('docente_asignacion', self.docenteAsignacion);
                    fd.append('dia', diaIndex);
                    fd.append('hora', hora);
                    fetch(self.destroyUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': self.csrfToken, 'Accept': 'application/json' },
                        body: fd
                    }).then(function(r) { return r.json().then(function(j) { return { ok: r.ok, status: r.status, json: j }; }); })
                    .then(function(result) {
                        if (result.ok && result.json.ok) {
                            var key = self.currentDocenteKey;
                            if (key) {
                                self.horariosGuardados = self.horariosGuardados.filter(function(s) {
                                    if (key.tipo === 'seccion') return !(s.tipo === 'seccion' && s.seccion_id === key.id && s.dia === diaIndex && s.hora === hora);
                                    if (key.tipo === 'grupo') return !(s.tipo === 'grupo' && s.grupo_id === key.id && s.dia === diaIndex && s.hora === hora);
                                    return true;
                                });
                            }
                            self.mensajeGuardado = 'Horario eliminado.';
                            self.slotSeleccionado = null;
                            setTimeout(function() { self.mensajeGuardado = ''; }, 3000);
                        } else {
                            self.mensajeError = (result.json && result.json.message) ? result.json.message : 'Error al eliminar.';
                        }
                    }).catch(function() {
                        self.mensajeError = 'Error de conexión.';
                    });
                },
                asignarSlot: function(diaIndex, hora) {
                    if (!this.puedeSeleccionarSlot) return;
                    var self = this;
                    self.mensajeGuardado = '';
                    self.mensajeError = '';
                    var fd = new FormData();
                    fd.append('_token', self.csrfToken);
                    fd.append('curso_id', self.cursoId);
                    fd.append('docente_asignacion', self.docenteAsignacion);
                    self.semanasSeleccionadas.forEach(function(s) { fd.append('semanas[]', s); });
                    fd.append('ambiente', self.ambiente);
                    fd.append('dia', diaIndex);
                    fd.append('hora', hora);
                    fetch(self.storeUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': self.csrfToken, 'Accept': 'application/json' },
                        body: fd
                    }).then(function(r) { return r.json().then(function(j) { return { ok: r.ok, status: r.status, json: j }; }); })
                    .then(function(result) {
                        if (result.ok && result.json.ok) {
                            var key = self.currentDocenteKey;
                            if (key) {
                                var slot = { dia: diaIndex, hora: hora };
                                if (key.tipo === 'seccion') { slot.tipo = 'seccion'; slot.seccion_id = key.id; }
                                if (key.tipo === 'grupo') { slot.tipo = 'grupo'; slot.grupo_id = key.id; }
                                self.horariosGuardados.push(slot);
                            }
                            self.mensajeGuardado = 'Horario guardado.';
                            self.slotSeleccionado = { dia: diaIndex, hora: hora };
                            setTimeout(function() { self.mensajeGuardado = ''; }, 3000);
                        } else {
                            self.mensajeError = (result.json && result.json.message) ? result.json.message : 'Error al guardar.';
                        }
                    }).catch(function() {
                        self.mensajeError = 'Error de conexión.';
                    });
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
                }
            }
        }).mount('#app-horario');
    })();
    </script>
    @endif
@endsection
