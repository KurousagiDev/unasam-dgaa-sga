@extends('layouts.nifty3.app')
@section('pagetitle', 'Preactas no validadas - ' . $escuela->nombre)

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('escuelas.preactas_pendientes.index', ['semestre' => $semestre]) }}">Preactas no validadas</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ $escuela->nombre }}</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Preactas no validadas</h1>
    <p class="lead mb-0">
        Cursos programados sin preacta validada — {{ $escuela->nombre }} · semestre {{ $semestre }}
    </p>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/plugins/datatables.css') }}">
    <style>
        #table_preactas th {
            text-align: center;
            vertical-align: middle;
        }

        body > .modal { z-index: 1055; }
        body > .modal-backdrop { z-index: 1050; }
    </style>
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-md-5">
                            <label for="escuela_id" class="form-label">Escuela</label>
                            <select class="form-select" id="escuela_id" v-model="escuelaId">
                                @foreach ($escuelas as $e)
                                    <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="semestre" class="form-label">Semestre</label>
                            <select class="form-select" id="semestre" v-model="semestre">
                                @if (!$semestres->contains('Semestre', $semestre))
                                    <option value="{{ $semestre }}">{{ $semestre }}</option>
                                @endif
                                @foreach ($semestres as $item)
                                    <option value="{{ $item->Semestre }}">{{ $item->nombre_completo }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <a :href="'/escuela/' + escuelaId + '/preactas-pendientes?semestre=' + encodeURIComponent(semestre)"
                               class="btn btn-secondary w-100">
                                Filtrar
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('escuelas.preactas_pendientes.index', ['semestre' => $semestre]) }}"
                               class="btn btn-outline-secondary w-100">
                                Consolidado
                            </a>
                        </div>
                    </div>

                    <div v-if="!cursos.length" class="alert alert-info mb-0">
                        No hay preactas pendientes de validación en esta escuela y semestre.
                    </div>

                    <div class="table-responsive" v-else>
                        <table class="table table-bordered table-hover table-sm align-middle" id="table_preactas"
                               style="font-size: 12px" data-page-length="15">
                            <thead class="table-light">
                            <tr>
                                <th>Curricula</th>
                                <th>Curso</th>
                                <th>Ciclo</th>
                                <th>Mat</th>
                                <th>Tipo</th>
                                <th>Nombre</th>
                                <th>Dep.</th>
                                <th>Docente</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="curso in cursos" :key="curso.CursoProgramado">
                                <td>@{{ curso.curricula }}</td>
                                <td>@{{ curso.curso }}</td>
                                <td>@{{ curso.ciclo }}</td>
                                <td>@{{ curso.Matriculado }}</td>
                                <td>@{{ curso.tipo }}</td>
                                <td>
                                    <a v-if="curso.acta && curso.acta.codigo"
                                       class="btn-link"
                                       :href="'/res/actas/' + curso.acta.codigo + '.pdf'"
                                       target="_blank">@{{ curso.nombre }}</a>
                                    <span v-else>@{{ curso.nombre }}</span>
                                </td>
                                <td>@{{ curso.departamento_academico }}</td>
                                <td>@{{ curso.docente }}</td>
                                <td class="text-center">
                                    <span v-if="curso.autorizada" class="badge bg-success">Autorizada</span>
                                    <span v-else class="badge bg-secondary">Sin autorizar</span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-sm btn-primary"
                                            v-on:click="abrirModal(curso)">
                                        Datos
                                    </button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalPreacta" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            Preacta
                            <span v-if="cursoActivo" class="d-block small text-muted fw-normal"
                                  v-text="cursoActivo.nombre"></span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body" v-if="cursoActivo">
                        <dl class="row small mb-3">
                            <dt class="col-4 text-muted">Curso</dt>
                            <dd class="col-8 mb-1" v-text="cursoActivo.curso + ' · ' + cursoActivo.nombre"></dd>
                            <dt class="col-4 text-muted">Docente</dt>
                            <dd class="col-8 mb-1" v-text="cursoActivo.docente"></dd>
                            <dt class="col-4 text-muted">Dep.</dt>
                            <dd class="col-8 mb-1" v-text="cursoActivo.departamento_academico"></dd>
                            <dt class="col-4 text-muted">Validación</dt>
                            <dd class="col-8 mb-0">
                                <span v-if="cursoActivo.autorizada" class="badge bg-success">Autorizada</span>
                                <span v-else class="badge bg-secondary">Sin autorizar</span>
                                <span v-if="cursoActivo.autorizacion && cursoActivo.autorizacion.created_at"
                                      class="d-block text-muted mt-1"
                                      v-text="'Desde ' + cursoActivo.autorizacion.created_at"></span>
                            </dd>
                        </dl>
                        <div v-if="cursoActivo.autorizacion && cursoActivo.autorizacion.justificacion"
                             class="alert alert-success small">
                            <div class="fw-semibold mb-1">Justificación</div>
                            <div v-text="cursoActivo.autorizacion.justificacion"></div>
                        </div>
                        <div class="list-group mb-3">
                            <a class="list-group-item list-group-item-action list-group-item-info d-flex align-items-center"
                               :href="'/trabajador/' + cursoActivo.TrabajadorTeoria"
                               target="_blank">
                                <i class="pli-professor fs-4 me-2"></i>
                                Perfil docente
                            </a>
                            <a class="list-group-item list-group-item-action list-group-item-primary d-flex align-items-center"
                               :href="'/trabajador/' + cursoActivo.TrabajadorTeoria + '/nota/' + cursoActivo.CursoProgramado + '/edit'"
                               target="_blank">
                                <i class="pli-pen-2 fs-4 me-2"></i>
                                Notas
                            </a>
                            <a class="list-group-item list-group-item-action list-group-item-success d-flex align-items-center"
                               :href="'/trabajador/' + cursoActivo.TrabajadorTeoria + '/nota/' + cursoActivo.CursoProgramado"
                               target="_blank">
                                <i class="pli-diploma-2 fs-4 me-2"></i>
                                Acta
                            </a>
                            <a class="list-group-item list-group-item-action list-group-item-warning d-flex align-items-center"
                               :href="'/actas/' + cursoActivo.CursoProgramado + '/edit'"
                               target="_blank">
                                <i class="pli-check fs-4 me-2"></i>
                                Validación
                            </a>
                        </div>
                        <div v-if="esAdmin">
                            <div v-if="!cursoActivo.autorizada">
                                <label class="form-label" for="justificacion_autorizacion">
                                    Justificación <span class="text-danger">*</span>
                                </label>
                                <textarea id="justificacion_autorizacion" class="form-control" rows="3"
                                          v-model="justificacion"
                                          placeholder="Motivo por el que se autoriza la validación"></textarea>
                                <p class="small text-muted mb-0 mt-2">
                                    El docente de teoría podrá validar esta preacta aunque el periodo esté cerrado.
                                    La autorización vale hasta que se valide o se revoque.
                                </p>
                            </div>
                            <div v-else class="alert alert-warning small mb-0">
                                Puede revocar la autorización. Si el periodo de validación está cerrado, el docente
                                dejará de poder validar esta preacta.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button v-if="esAdmin && cursoActivo && !cursoActivo.autorizada"
                                type="button"
                                class="btn btn-success"
                                :disabled="guardando"
                                @click="autorizar">
                            <span v-if="guardando">Guardando…</span>
                            <span v-else>Autorizar validación</span>
                        </button>
                        <button v-if="esAdmin && cursoActivo && cursoActivo.autorizada"
                                type="button"
                                class="btn btn-outline-danger"
                                :disabled="guardando"
                                @click="revocar">
                            <span v-if="guardando">Guardando…</span>
                            <span v-else>Revocar autorización</span>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <link
        href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-1.13.6/b-2.4.1/b-colvis-2.4.1/b-html5-2.4.1/datatables.min.css"
        rel="stylesheet">
    <script
        src="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-1.13.6/b-2.4.1/b-colvis-2.4.1/b-html5-2.4.1/datatables.min.js">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script>
        var token = document.head.querySelector('meta[name="token"]');
        if (token) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('value');
        }
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

        function iniciarTablaPreactas() {
            if (!document.getElementById('table_preactas') || typeof DataTable === 'undefined') {
                return;
            }
            if (window.tablaPreactas) {
                window.tablaPreactas.destroy();
                window.tablaPreactas = null;
            }
            window.tablaPreactas = new DataTable('#table_preactas', {
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                },
                buttons: [
                    'copy', 'excelHtml5', 'pdf'
                ],
                columnDefs: [
                    { orderable: false, searchable: false, targets: -1 }
                ],
                dom: 'lBfrtip',
            });
        }

        Vue.createApp({
            data: function () {
                return {
                    escuelaId: {{ (int) $escuela->id }},
                    semestre: {!! json_encode($semestre) !!},
                    cursos: {!! json_encode(array_values($filas)) !!},
                    esAdmin: {{ $esAdmin ? 'true' : 'false' }},
                    modal: null,
                    cursoActivo: null,
                    justificacion: '',
                    guardando: false
                };
            },
            mounted: function () {
                var el = document.getElementById('modalPreacta');
                if (el && window.bootstrap) {
                    if (el.parentNode !== document.body) {
                        document.body.appendChild(el);
                    }
                    this.modal = new bootstrap.Modal(el);
                }
                this.$nextTick(function () {
                    iniciarTablaPreactas();
                });
            },
            methods: {
                abrirModal: function (curso) {
                    this.cursoActivo = curso;
                    this.justificacion = '';
                    if (this.modal) {
                        this.modal.show();
                    }
                },
                mensajeError: function (error, fallback) {
                    var message = fallback;
                    if (error.response && error.response.data) {
                        if (error.response.data.message) {
                            message = error.response.data.message;
                        } else if (error.response.data.justificacion) {
                            message = error.response.data.justificacion[0];
                        } else if (error.response.data.semestre) {
                            message = error.response.data.semestre[0];
                        }
                    }
                    return message;
                },
                aplicarEstado: function (autorizada, autorizacion) {
                    var self = this;
                    if (!this.cursoActivo) {
                        return;
                    }
                    this.cursoActivo.autorizada = autorizada;
                    this.cursoActivo.autorizacion = autorizacion;
                    this.cursos.forEach(function (curso) {
                        if (curso.CursoProgramado === self.cursoActivo.CursoProgramado) {
                            curso.autorizada = autorizada;
                            curso.autorizacion = autorizacion;
                        }
                    });
                    this.justificacion = '';
                    this.$nextTick(function () {
                        iniciarTablaPreactas();
                    });
                },
                autorizar: function () {
                    var self = this;
                    if (!this.cursoActivo) {
                        return;
                    }
                    if (!this.justificacion || this.justificacion.trim().length < 10) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Justificación',
                            text: 'Ingrese una justificación (mínimo 10 caracteres).'
                        });
                        return;
                    }
                    this.guardando = true;
                    axios.post(
                        '/escuela/' + this.escuelaId + '/preactas-pendientes/' + this.cursoActivo.CursoProgramado + '/autorizar',
                        {
                            semestre: this.semestre,
                            justificacion: this.justificacion.trim()
                        }
                    ).then(function (response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Autorizada',
                            text: response.data.message,
                            timer: 2500,
                            showConfirmButton: false
                        });
                        self.aplicarEstado(true, response.data.autorizacion);
                    }).catch(function (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: self.mensajeError(error, 'No se pudo autorizar la validación')
                        });
                    }).finally(function () {
                        self.guardando = false;
                    });
                },
                revocar: function () {
                    var self = this;
                    if (!this.cursoActivo) {
                        return;
                    }
                    Swal.fire({
                        icon: 'warning',
                        title: 'Revocar autorización',
                        text: 'El docente dejará de poder validar esta preacta si el periodo está cerrado.',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, revocar',
                        cancelButtonText: 'Cancelar'
                    }).then(function (result) {
                        if (!result.isConfirmed) {
                            return;
                        }
                        self.guardando = true;
                        axios.delete(
                            '/escuela/' + self.escuelaId + '/preactas-pendientes/' + self.cursoActivo.CursoProgramado + '/autorizar',
                            { data: { semestre: self.semestre } }
                        ).then(function (response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Revocada',
                                text: response.data.message,
                                timer: 2500,
                                showConfirmButton: false
                            });
                            self.aplicarEstado(false, null);
                        }).catch(function (error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: self.mensajeError(error, 'No se pudo revocar la autorización')
                            });
                        }).finally(function () {
                            self.guardando = false;
                        });
                    });
                }
            }
        }).mount('#app');
    </script>
@endsection
