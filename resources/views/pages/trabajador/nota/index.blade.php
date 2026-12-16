@extends('layouts.nifty3.app')
@section('pagetitle', 'Ingreso de notas')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('trabajador.show', $trabajador) }}">{{ encode($trabajador->NombreCompleto) }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Notas</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Ingreso de notas</h1>
    <p class="lead">
        Seleccione un curso para ver la preacta o registrar notas
    </p>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="semestres" class="form-label">Semestre</label>
                        <select class="form-select" id="semestres" v-model="semestre" @change="showCursos(semestre)">
                            <option value="{{ config('settings.semestre') }}">{{ config('settings.semestre') }}</option>
                            @foreach($semestres as $sem)
                                @if(config('settings.semestre') != $sem)
                                    <option value="{{ $sem }}">{{ $sem }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="list-group list-group-flush nota-curso-list">
                        <a v-for="item in cursos" :key="item.curso_programado_id"
                           href="#"
                           class="list-group-item list-group-item-action"
                           :class="{ active: curso && curso.curso_programado_id === item.curso_programado_id }"
                           @click.prevent="showCurso(item)">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-semibold" v-text="item.nombre_curso + ' — Sección ' + item.seccion"></div>
                                    <small class="text-muted" v-text="item.nombre_escuela"></small>
                                </div>
                                <div class="text-end">
                                    <span v-if="!item.notas.length && item.tiene_acta != 2"
                                          class="badge bg-danger">Faltan notas</span>
                                    <span v-if="!item.variables.length && item.tiene_acta != 2"
                                          class="badge bg-warning text-dark">Falta fórmula</span>
                                    <span v-if="item.notas.length && item.tiene_acta != 2"
                                          class="badge bg-success">Notas ingresadas</span>
                                    <span v-if="item.tiene_acta == 2" class="badge bg-info">Validado</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8" v-if="curso && curso.curso_programado_id">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-1" v-text="curso.nombre_escuela"></h5>
                    <p class="text-muted mb-3" v-text="curso.nombre_curso + ' — Sección ' + curso.seccion"></p>

                    <div class="nota-acciones">
                        <section class="nota-acciones__grupo">
                            <h6 class="nota-acciones__titulo">Ingreso de notas</h6>
                            <div class="d-flex flex-wrap gap-2">
                                <a v-if="curso.tiene_acta != 2"
                                   :href="notaBaseUrl + '/' + curso.curso_programado_id + '/edit'"
                                   class="btn btn-primary">
                                    <i class="pli-pen-2 me-1"></i>
                                    Ingresar notas
                                </a>
                                @if(user()->administrador())
                                <a v-if="curso.tiene_acta != 2"
                                   :href="'/sustitorio/' + curso.curso_programado_id + '/edit'"
                                   target="_blank"
                                   class="btn btn-outline-primary">
                                    <i class="pli-recycling me-1"></i>
                                    Sustitutorios y aplazados
                                </a>
                                @endif
                                <p v-if="curso.tiene_acta == 2" class="text-muted small mb-0">
                                    El acta está validada; el ingreso está bloqueado.
                                </p>
                            </div>
                        </section>

                        <section class="nota-acciones__grupo">
                            <h6 class="nota-acciones__titulo">Reportes</h6>
                            <div class="d-flex flex-wrap gap-2">
                                <a :href="notaBaseUrl + '/' + curso.curso_programado_id"
                                   target="_blank"
                                   class="btn btn-outline-success">
                                    <i class="pli-printer me-1"></i>
                                    Ver mi Preacta
                                </a>
                            </div>
                        </section>

                        <section class="nota-acciones__grupo">
                            <h6 class="nota-acciones__titulo">Validación</h6>
                            <div class="d-flex flex-wrap gap-2">
                                <a v-if="curso.tiene_acta != 2"
                                   :href="'/actas/' + curso.curso_programado_id + '/edit'"
                                   target="_blank"
                                   class="btn btn-success">
                                    <i class="pli-yes me-1"></i>
                                    Validación de actas
                                </a>
                                @if(user()->administrador())
                                    <a v-if="curso.tiene_acta == 2"
                                       :href="'/actas/' + curso.curso_programado_id + '/edit'"
                                       target="_blank"
                                       class="btn btn-outline-success">
                                        <i class="pli-yes me-1"></i>
                                        Revalidación de actas
                                    </a>
                                    <button v-if="curso.tiene_acta == 2 && curso.acta"
                                            type="button"
                                            class="btn btn-outline-danger"
                                            @click.prevent="quitarValidacion(curso.acta.id)">
                                        <i class="pli-trash me-1"></i>
                                        Quitar validación
                                    </button>
                                @endif
                                @unless(user()->administrador())
                                    <p v-if="curso.tiene_acta == 2" class="text-muted small mb-0">
                                        Acta validada.
                                    </p>
                                @endunless
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8" v-else>
            <div class="card">
                <div class="card-body text-muted">
                    Seleccione un curso del listado para continuar.
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        .nota-curso-list {
            max-height: 520px;
            overflow-y: auto;
        }
        .nota-acciones__grupo + .nota-acciones__grupo {
            margin-top: 1.25rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--bs-border-color, #dee2e6);
        }
        .nota-acciones__titulo {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--bs-secondary-color, #6c757d);
            margin-bottom: 0.65rem;
        }
    </style>
@endsection

@section('js')
    <script>
        var notaBaseUrl = '{{ url("trabajador/" . $trabajador->Trabajador . "/nota") }}';
        var token = document.head.querySelector('meta[name="token"]');
        if (token) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('value');
        }
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

        Vue.createApp({
            data: function () {
                return {
                    cursos: {!! $cursos->values()->toJson() !!},
                    semestre: {!! json_encode(config('settings')->semestre) !!},
                    curso: null,
                    notaBaseUrl: notaBaseUrl
                };
            },
            methods: {
                notify: function (icon, title, text) {
                    Swal.fire({
                        icon: icon === 'danger' ? 'error' : icon,
                        title: title,
                        text: text,
                        timer: icon === 'success' ? 2500 : undefined,
                        showConfirmButton: icon !== 'success'
                    });
                },
                showCursos: function (semestre) {
                    var self = this;
                    axios.get(self.notaBaseUrl, { params: { semestre: semestre } })
                        .then(function (response) {
                            self.cursos = response.data;
                            self.curso = null;
                        })
                        .catch(function () {
                            self.notify('error', 'Error', 'No se pudieron cargar los cursos');
                        });
                },
                showCurso: function (curso) {
                    if (!curso.variables || !curso.variables.length) {
                        this.notify('warning', 'Cuidado', 'Falta ingresar la fórmula de este curso');
                        return;
                    }
                    this.curso = curso;
                },
                quitarValidacion: function (actaId) {
                    var self = this;
                    Swal.fire({
                        title: '¿Quitar validación de actas?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, quitar',
                        cancelButtonText: 'Cancelar'
                    }).then(function (result) {
                        if (!result.isConfirmed) {
                            return;
                        }
                        axios.delete('/actas/' + actaId)
                            .then(function () {
                                self.showCursos(self.semestre);
                                self.notify('success', 'Listo', 'Validación eliminada');
                            })
                            .catch(function () {
                                self.notify('error', 'Error', 'No se pudo quitar la validación');
                            });
                    });
                }
            }
        }).mount('#app');
    </script>
@endsection
