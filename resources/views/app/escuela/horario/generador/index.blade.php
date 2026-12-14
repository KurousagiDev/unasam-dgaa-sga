@extends('layouts.nifty3.app')

@section('pagetitle', 'Generador de horarios - ' . $escuela->abreviatura)

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/escuela') }}" class="text-decoration-none">Escuela</a></li>
            <li class="breadcrumb-item">
                <a href="{{ url('/escuela/' . $escuela->id) }}" class="text-decoration-none">{{ $escuela->nombre }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Generador de horarios</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Generación de horarios</h1>
    <p class="lead">{{ $escuela->nombre }}</p>
@endsection

@section('content')
    @if(user()->administrador())
        <div class="row" id="app">
            <div class="col-lg-8">
                <div class="card border">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Generación de horarios</h5>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-md-8">
                                <p class="mb-2">
                                    Está a punto de generar horarios según el siguiente detalle, por favor revise si
                                    todos los datos son correctos:
                                </p>
                                <h5 class="mb-0">Por favor <strong>NO CIERRE</strong> esta página hasta que el proceso termine.</h5>
                            </div>
                            <div class="col-md-4 text-md-center">
                                <button type="button"
                                        class="btn btn-outline-success rounded-pill"
                                        @click="iniciarProgramacion()">
                                    Iniciar Programación
                                </button>
                            </div>
                            <input type="hidden" id="cursos" value='{!! json_encode($cursos) !!}'>
                        </div>

                        <hr>

                        <h5 class="mb-3">Cursos</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle" style="font-size: 11px">
                                <thead class="table-light">
                                <tr>
                                    <th>Código</th>
                                    <th>Curso</th>
                                    <th>Ciclo</th>
                                    <th>Sec.</th>
                                    <th>Gru.</th>
                                    <th>Tipo Hora</th>
                                    <th>Ambientes</th>
                                    <th>Estado</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(curso, key) in cursos" :key="key">
                                    <td>@{{ curso.curso_id }}</td>
                                    <td>@{{ curso.curso }}</td>
                                    <td>@{{ curso.ciclo }}</td>
                                    <td>@{{ curso.seccion }}</td>
                                    <td>@{{ curso.grupo }}</td>
                                    <td>@{{ curso.tipo_hora }}</td>
                                    <td>
                                        <span class="badge bg-danger"
                                              role="button"
                                              @click="verAmbientes(curso)"
                                              v-if="curso.ambientes && curso.enforzar_ambiente">@{{ curso.ambientes }}</span>
                                        <span class="badge bg-success"
                                              role="button"
                                              @click="verAmbientes(curso)"
                                              v-if="curso.ambientes && !curso.enforzar_ambiente">@{{ curso.ambientes }}</span>
                                        <span class="badge bg-info"
                                              v-if="!curso.ambientes">Sin restricción</span>
                                    </td>
                                    <td>
                                        <span v-if="curso.estado" class="badge bg-success">Programado</span>
                                        <span v-else class="badge bg-danger">No programado</span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-success rounded-pill"
                                                v-if="!curso.estado"
                                                @click="programarIndividual(key)"
                                                :disabled="programando !== ''">
                                            Programar
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            Generación automática de horarios
                            <small class="text-muted d-block">{{ $escuela->nombre }}</small>
                        </h5>
                    </div>
                    <div class="card-body">
                        <h5 class="mb-3">Sobre la generación de horarios</h5>
                        <p>
                            Este horario autogenerado solo será válido y apto para su publicación, si usted
                            concluye satisfactoriamente con el proceso de la validación de horarios. Siendo esta
                            una propuesta opcional que los directores de escuela pueden optar para evitar
                            inconvenientes a la hora de programar los horarios.
                        </p>
                        <p class="fw-bold text-uppercase mb-2">Atención</p>
                        <h5>
                            La función de generación de horarios es experimental y OPCIONAL, al aceptar la
                            generación de horarios usted acepta tener conocimiento de estas restricciones.
                        </h5>
                        <hr>
                        @if(user()->administrador())
                            <div class="mb-3">
                                <label for="ciclo" class="form-label">Ciclo</label>
                                <input type="text" class="form-control" id="ciclo" v-model="ciclo"
                                       placeholder="Ciclo">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <teleport to="body">
                @include('app.escuela.horario.generador.index.modal_ambientes')
            </teleport>
        </div>
    @else
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border">
                    <div class="card-body">
                        <div class="alert alert-warning mb-0" role="alert">
                            <strong>La programación de horarios ha terminado</strong>, ya no puede hacer uso de esta opción.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/plugins/select2.css') }}">
@endsection

@section('js')
    @if(user()->administrador())
    <script src="{{ asset('js/plugins/select2.js') }}"></script>
    <script>
        (function () {
            if (!document.getElementById('app')) {
                return;
            }

            const token = document.head.querySelector('meta[name="csrf-token"]');
            if (token) {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
            }
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

            const escuelaId = {{ $escuela->id }};

            Vue.createApp({
                data() {
                    return {
                        cursos: [],
                        curso: {},
                        ciclo: 0,
                        programando: '',
                        progreso: 0,
                        ambientes: [],
                        ambientes_programados: []
                    };
                },
                mounted() {
                    const cursosEl = document.getElementById('cursos');
                    if (cursosEl && cursosEl.value) {
                        try {
                            this.cursos = JSON.parse(cursosEl.value);
                        } catch (e) {
                            this.cursos = [];
                        }
                        cursosEl.remove();
                    }
                },
                methods: {
                    iniciarProgramacion() {
                        this.programa(Number(this.ciclo) || 0);
                    },
                    programarIndividual(index) {
                        if (this.programando !== '') {
                            return;
                        }
                        this.programando = index;
                        axios.post('/escuela/' + escuelaId + '/generador', {
                            curso: this.cursos[index]
                        }).then(() => {
                            this.cursos[index].estado = true;
                            this.programando = '';
                        }).catch(() => {
                            this.programando = '';
                            alert('Falló');
                        });
                    },
                    programa(curso) {
                        if (curso >= this.cursos.length) {
                            return;
                        }
                        axios.post('/escuela/' + escuelaId + '/generador', {
                            curso: this.cursos[curso]
                        }).then(() => {
                            this.cursos[curso].estado = true;
                            this.$nextTick(() => {
                                this.programa(curso + 1);
                            });
                        }).catch(() => {
                            alert('Falló');
                        });
                    },
                    getProgreso() {
                        return this.cursos.filter(function (curso) {
                            return !!curso.estado;
                        }).length;
                    },
                    initSelectAmbientes() {
                        const $sel = $('#ambientes_programados');
                        if ($sel.hasClass('select2-hidden-accessible')) {
                            $sel.off('change.vue').select2('destroy');
                        }
                        $sel.select2({
                            width: '100%',
                            dropdownParent: $('#agregar_ambiente_modal')
                        });
                        $sel.val(this.ambientes_programados).trigger('change');
                        $sel.off('change.vue').on('change.vue', () => {
                            this.ambientes_programados = $sel.val() || [];
                        });
                    },
                    verAmbientes(curso) {
                        axios.get('/escuela/' + escuelaId + '/generador/' + curso.id + '/edit')
                            .then((response) => {
                                this.ambientes = response.data.ambientes;
                                this.ambientes_programados = response.data.ambientes_programados;
                                this.curso = curso;
                                this.$nextTick(() => {
                                    this.initSelectAmbientes();
                                    bootstrap.Modal.getOrCreateInstance(
                                        document.getElementById('agregar_ambiente_modal')
                                    ).show();
                                });
                            });
                    },
                    guardarAmbientes(curso) {
                        axios.put('/escuela/' + escuelaId + '/generador/' + curso.id, {
                            ambientes: this.ambientes_programados
                        }).then(() => {
                            bootstrap.Modal.getOrCreateInstance(
                                document.getElementById('agregar_ambiente_modal')
                            ).hide();
                            curso.ambientes = this.ambientes_programados;
                        });
                    }
                }
            }).mount('#app');
        })();
    </script>
    @endif
@endsection
