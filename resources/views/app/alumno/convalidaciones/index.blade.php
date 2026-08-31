@extends('layouts.nifty3.app')
@section('pagetitle', 'Convalidaciones de alumnos')

@section('title')
    <h1 class="page-title">Convalidaciones de alumnos</h1>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/plugins/select2.css') }}">
@endsection

@section('content')
    <div class="row g-3" id="app">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Alumno</h5>
                    <div class="row g-2 align-items-end">
                        <div class="col-12 col-md-7">
                            <label class="form-label">Buscar alumno (codigo, DNI o nombre)</label>
                            <input type="text" class="form-control" v-model="q" @keyup.enter="buscarAlumnos">
                        </div>
                        <div class="col-12 col-md-2">
                            <button class="btn btn-primary w-100" @click="buscarAlumnos" :disabled="buscando || q.length < 3">
                                Buscar
                            </button>
                        </div>
                        <div class="col-12 col-md-3 text-muted">
                            <small v-if="alumnoSeleccionado">Seleccionado: <strong>@{{ alumnoSeleccionado.codigo }}</strong> - @{{ alumnoSeleccionado.nombres }}</small>
                        </div>
                    </div>
                    <div class="table-responsive mt-3" v-if="alumnos.length">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Codigo</th>
                                    <th>Alumno</th>
                                    <th>Escuela</th>
                                    <th>Curricula</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="alumno in alumnos" :key="alumno.codigo">
                                    <td>@{{ alumno.codigo }}</td>
                                    <td>@{{ alumno.nombres }}</td>
                                    <td>@{{ alumno.escuela_id }}</td>
                                    <td>@{{ alumno.curricula }}</td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-primary" @click="seleccionarAlumno(alumno)">Seleccionar</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12" v-if="alumnoSeleccionado">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Registro de convalidacion</h5>
                    <div class="row g-3">
                        <div class="col-12 col-md-2">
                            <label class="form-label">Tipo</label>
                            <select class="form-select" v-model="form.tipo_equivalencia">
                                <option value="I">Interna</option>
                                <option value="X">Externa</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label">Semestre</label>
                            <select class="form-select" v-model="form.semestre">
                                @foreach ($semestres as $semestre)
                                    <option value="{{ $semestre->Semestre }}">{{ $semestre->Semestre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Numero de resolucion</label>
                            <input type="text" class="form-control" v-model="form.resolucion">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Tipo de resolucion</label>
                            <select class="form-select" v-model="form.tipo_resolucion">
                                <option value="TI">TI - Traslado Interno</option>
                                <option value="TX">TX - Traslado Externo</option>
                                <option value="CX">CX - Convalidacion Externa</option>
                            </select>
                        </div>
                    </div>

                    <hr>
                    <h6>Curso convalidado (destino)</h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label">Escuela</label>
                            <input type="text" class="form-control" :value="form.hasta.escuela" disabled>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Curricula</label>
                            <input type="text" class="form-control" :value="form.hasta.curricula" disabled>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Curso</label>
                            <select class="form-select" ref="selectCursoHasta" v-model="form.hasta.curso">
                                <option value="">Seleccione</option>
                                <option v-for="curso in catalogos.hasta.cursos" :key="curso.id" :value="curso.codigo">
                                    @{{ curso.codigo + ' - ' + curso.nombre }}
                                </option>
                            </select>
                        </div>
                        <div class="col-12 col-md-8"></div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Promedio</label>
                            <input type="number" class="form-control" min="0" max="20" step="0.01" v-model="form.promedio">
                        </div>
                    </div>

                    <div v-if="form.tipo_equivalencia === 'I'">
                        <hr>
                        <h6>Curso origen (maximo 2)</h6>
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label">Escuela</label>
                                <select class="form-select" v-model="desdeEscuela" @change="cargarCurriculas('desde')">
                                    <option value="">Seleccione</option>
                                    @foreach ($escuelas as $escuela)
                                        <option value="{{ $escuela->codigo }}">{{ $escuela->codigo }} - {{ $escuela->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label">Curricula</label>
                                <select class="form-select" v-model="desdeCurricula" @change="cargarCursos('desde')">
                                    <option value="">Seleccione</option>
                                    <option v-for="c in catalogos.desde.curriculas" :key="c.Curricula" :value="c.Curricula">@{{ c.Curricula }}</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label">Cursos origen</label>
                                <select class="form-select" ref="selectCursosOrigen" multiple size="5" v-model="desdeCursosSeleccionados">
                                    <option v-for="curso in catalogos.desde.cursos" :key="curso.id" :value="curso.codigo">
                                        @{{ curso.codigo + ' - ' + curso.nombre }}
                                    </option>
                                </select>
                                <small class="text-muted">Selecciona 1 o 2 cursos.</small>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-12">
                            <label class="form-label">Observaciones</label>
                            <textarea class="form-control" rows="2" v-model="form.observaciones"></textarea>
                        </div>
                    </div>
                    <div class="mt-3 text-end">
                        <button class="btn btn-success" :disabled="guardando" @click="guardar">
                            Guardar convalidacion
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12" v-if="alumnoSeleccionado">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Historial de convalidaciones</h5>
                    <div v-if="cargandoHistorial" class="text-muted">
                        Cargando historial...
                    </div>
                    <div v-else-if="historial.length === 0" class="alert alert-info mb-0">
                        No hay convalidaciones registradas para este alumno.
                    </div>
                    <div v-else class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Semestre</th>
                                    <th>Tipo</th>
                                    <th>Resolucion</th>
                                    <th>Curso convalidado</th>
                                    <th>Promedio</th>
                                    <th>Curso origen</th>
                                    <th>Usuario</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in historial" :key="item.id">
                                    <td>@{{ item.fecha_registro || '-' }}</td>
                                    <td>@{{ item.semestre }}</td>
                                    <td class="text-center">
                                        @{{ item.tipo_equivalencia }} / @{{ item.tipo_resolucion }}
                                    </td>
                                    <td>@{{ item.resolucion }}</td>
                                    <td>
                                        <span v-if="item.curso_hasta_nombre" class="fw-bold">@{{ item.curso_hasta_nombre }}</span> <br>
                                        <span class="fs-10 text-muted">@{{ item.escuela_hasta }}-@{{ item.curricula_hasta }}-@{{ item.curso_hasta }}</span>
                                    </td>
                                    <td class="text-center">@{{ item.promedio }}</td>
                                    <td>    
                                        <span v-if="item.curso_desde_1">
                                            <span class="fw-bold" v-if="item.curso_desde_1_nombre">@{{ item.curso_desde_1_nombre }}</span> <br>
                                            <span class="fs-10 text-muted">@{{ item.escuela_desde_1 }}-@{{ item.curricula_desde_1 }}-@{{ item.curso_desde_1 }}</span>
                                        </span>
                                        <span v-if="item.curso_desde_2" class="ms-1">
                                            <br>
                                            <span class="fw-bold" v-if="item.curso_desde_2_nombre">@{{ item.curso_desde_2_nombre }}</span> <br>
                                            <span class="fs-10 text-muted">@{{ item.escuela_desde_2 }}-@{{ item.curricula_desde_2 }}-@{{ item.curso_desde_2 }}</span>
                                        </span>
                                    </td>
                                    <td>@{{ item.usuario_registro }}</td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-primary me-1" @click="editarRegistro(item)">
                                            Editar
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" @click="eliminarConvalidacion(item)">
                                            Eliminar
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/select2.js') }}"></script>
    <script>
        Vue.createApp({
            data() {
                return {
                    q: '',
                    buscando: false,
                    guardando: false,
                    alumnos: [],
                    alumnoSeleccionado: null,
                    historial: [],
                    cargandoHistorial: false,
                    desdeEscuela: '',
                    desdeCurricula: '',
                    desdeCursosSeleccionados: [],
                    form: {
                        alumno: '',
                        tipo_equivalencia: 'I',
                        semestre: '{{ $semestres->first() ? $semestres->first()->Semestre : config('settings.semestre') }}',
                        resolucion: '',
                        tipo_resolucion: 'TI',
                        promedio: 0,
                        observaciones: '',
                        hasta: {
                            escuela: '',
                            curricula: '',
                            curso: '',
                        },
                    },
                    catalogos: {
                        hasta: { curriculas: [], cursos: [] },
                        desde: { curriculas: [], cursos: [] },
                    },
                    semestres: {!! !empty($semestres) ? $semestres->pluck('Semestre')->values() : [] !!},
                };
            },
            watch: {
                desdeCursosSeleccionados(value) {
                    if (value.length > 2) {
                        this.desdeCursosSeleccionados = value.slice(0, 2);
                    }
                },
                'form.tipo_equivalencia'(tipo) {
                    if (tipo === 'X') {
                        this.desdeEscuela = '';
                        this.desdeCurricula = '';
                        this.desdeCursosSeleccionados = [];
                        this.$nextTick(() => this.inicializarSelect2());
                    }
                    if (tipo === 'I') {
                        this.$nextTick(() => this.inicializarSelect2());
                    }
                },
                'catalogos.hasta.cursos'() {
                    this.$nextTick(() => this.refrescarSelect2CursoHasta());
                },
                'catalogos.desde.cursos'() {
                    this.$nextTick(() => this.refrescarSelect2CursosOrigen());
                },
            },
            mounted() {
                this.$nextTick(() => {
                    this.inicializarSelect2();
                });
            },
            methods: {
                inicializarSelect2() {
                    if (typeof $ === 'undefined' || !$.fn || !$.fn.select2) return;

                    if (!this.$refs.selectCursoHasta || !this.$refs.selectCursosOrigen) return;

                    const $cursoHasta = $(this.$refs.selectCursoHasta);
                    if ($cursoHasta.hasClass('select2-hidden-accessible')) {
                        $cursoHasta.off('change').select2('destroy');
                    }
                    $cursoHasta.select2({
                        width: '100%',
                        placeholder: 'Seleccione curso convalidado',
                    });
                    $cursoHasta.on('change', () => {
                        this.form.hasta.curso = $cursoHasta.val() || '';
                    });

                    const $cursosOrigen = $(this.$refs.selectCursosOrigen);
                    if ($cursosOrigen.hasClass('select2-hidden-accessible')) {
                        $cursosOrigen.off('change').select2('destroy');
                    }
                    $cursosOrigen.select2({
                        width: '100%',
                        placeholder: 'Seleccione 1 o 2 cursos origen',
                    });
                    $cursosOrigen.on('change', () => {
                        const valores = $cursosOrigen.val() || [];
                        this.desdeCursosSeleccionados = valores.slice(0, 2);
                        if (valores.length > 2) {
                            $cursosOrigen.val(this.desdeCursosSeleccionados).trigger('change.select2');
                        }
                    });
                },
                refrescarSelect2CursoHasta() {
                    if (typeof $ === 'undefined' || !$.fn || !$.fn.select2 || !this.$refs.selectCursoHasta) return;
                    const $cursoHasta = $(this.$refs.selectCursoHasta);
                    $cursoHasta.trigger('change.select2');
                },
                refrescarSelect2CursosOrigen() {
                    if (typeof $ === 'undefined' || !$.fn || !$.fn.select2 || !this.$refs.selectCursosOrigen) return;
                    const $cursosOrigen = $(this.$refs.selectCursosOrigen);
                    $cursosOrigen.trigger('change.select2');
                },
                buscarAlumnos() {
                    this.buscando = true;
                    axios.get('/api/alumnos', { params: { q: this.q } })
                        .then((response) => {
                            this.alumnos = response.data.alumnos || [];
                        })
                        .catch(() => {
                            Swal.fire('Error', 'No se pudo buscar alumnos.', 'error');
                        })
                        .then(() => {
                            this.buscando = false;
                        });
                },
                seleccionarAlumno(alumno) {
                    this.alumnoSeleccionado = alumno;
                    this.form.alumno = alumno.codigo;
                    this.form.hasta.escuela = alumno.escuela_id;
                    this.form.hasta.curricula = alumno.curricula;
                    this.form.hasta.curso = '';
                    this.catalogos.hasta.curriculas = [];
                    this.cargarCursos('hasta');
                    this.cargarHistorial();
                    this.$nextTick(() => this.inicializarSelect2());
                },
                cargarHistorial() {
                    if (!this.form.alumno) return;
                    this.cargandoHistorial = true;
                    axios.get('/api/alumno-convalidaciones/historial', { params: { alumno: this.form.alumno } })
                        .then((response) => {
                            this.historial = response.data || [];
                        })
                        .catch(() => {
                            this.historial = [];
                            Swal.fire('Error', 'No se pudo cargar el historial.', 'error');
                        })
                        .then(() => {
                            this.cargandoHistorial = false;
                        });
                },
                cargarCurriculas(bloque) {
                    const escuela = bloque === 'hasta' ? this.form.hasta.escuela : this.desdeEscuela;
                    if (!escuela) return;
                    axios.get('/api/alumno-convalidaciones/curriculas', { params: { escuela } })
                        .then((response) => {
                            this.catalogos[bloque].curriculas = response.data || [];
                            this.catalogos[bloque].cursos = [];
                            if (bloque === 'hasta') {
                                this.form.hasta.curricula = '';
                                this.form.hasta.curso = '';
                            } else {
                                this.desdeCurricula = '';
                                this.desdeCursosSeleccionados = [];
                            }
                        })
                        .catch(() => {
                            Swal.fire('Error', 'No se pudo cargar curriculas.', 'error');
                        });
                },
                cargarCursos(bloque) {
                    const escuela = bloque === 'hasta' ? this.form.hasta.escuela : this.desdeEscuela;
                    const curricula = bloque === 'hasta' ? this.form.hasta.curricula : this.desdeCurricula;
                    if (!escuela || !curricula) return;
                    axios.get('/api/alumno-convalidaciones/cursos', { params: { escuela, curricula } })
                        .then((response) => {
                            this.catalogos[bloque].cursos = response.data || [];
                            if (bloque === 'hasta') this.form.hasta.curso = '';
                            if (bloque === 'desde') this.desdeCursosSeleccionados = [];
                        })
                        .catch(() => {
                            Swal.fire('Error', 'No se pudo cargar cursos.', 'error');
                        });
                },
                guardar() {
                    if (!this.alumnoSeleccionado) {
                        Swal.fire('Validacion', 'Debe seleccionar un alumno.', 'warning');
                        return;
                    }

                    let desdePayload = [];
                    if (this.form.tipo_equivalencia === 'I') {
                        desdePayload = this.desdeCursosSeleccionados.map((curso) => {
                            return {
                                escuela: this.desdeEscuela,
                                curricula: this.desdeCurricula,
                                curso: curso,
                            };
                        });
                    }

                    this.guardando = true;
                    const payload = JSON.parse(JSON.stringify(this.form));
                    payload.desde = desdePayload;

                    axios.post('/api/alumno-convalidaciones', payload)
                    .then((response) => {
                        Swal.fire('Correcto', response.data.message, 'success');
                        this.cargarHistorial();
                    }).catch((error) => {
                        let message = 'No se pudo guardar.';
                        if (error && error.response && error.response.data && error.response.data.message) {
                            message = error.response.data.message;
                        }
                        Swal.fire('Error', message, 'error');
                    }).then(() => {
                        this.guardando = false;
                    });
                },
                eliminarConvalidacion(item) {
                    Swal.fire({
                        title: 'Eliminar convalidacion',
                        text: 'Esta accion eliminara el registro y su rendimiento asociado.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Si, eliminar',
                        cancelButtonText: 'Cancelar',
                    }).then((result) => {
                        if (!result.isConfirmed) return;

                        axios.delete('/api/alumno-convalidaciones/' + item.id)
                            .then((response) => {
                                Swal.fire('Correcto', response.data.message, 'success');
                                this.cargarHistorial();
                            })
                            .catch((error) => {
                                let message = 'No se pudo eliminar.';
                                if (error && error.response && error.response.data && error.response.data.message) {
                                    message = error.response.data.message;
                                }
                                Swal.fire('Error', message, 'error');
                            });
                    });
                },
                editarRegistro(item) {
                    const semestresOptions = this.semestres.map((semestre) => {
                        const selected = semestre === item.semestre ? ' selected' : '';
                        return '<option value="' + semestre + '"' + selected + '>' + semestre + '</option>';
                    }).join('');

                    Swal.fire({
                        title: 'Editar promedio, resolucion y semestre',
                        html:
                            '<div class="text-start mb-2">Semestre</div>' +
                            '<select id="swal-semestre" class="swal2-input">' + semestresOptions + '</select>' +
                            '<div class="text-start mb-2">Promedio</div>' +
                            '<input id="swal-promedio" type="number" class="swal2-input" min="0" max="20" step="0.01" value="' + (item.promedio ?? 0) + '">' +
                            '<div class="text-start mb-2">Numero de resolucion</div>' +
                            '<input id="swal-resolucion" type="text" class="swal2-input" value="' + (item.resolucion || '') + '">',
                        showCancelButton: true,
                        confirmButtonText: 'Guardar',
                        cancelButtonText: 'Cancelar',
                        preConfirm: () => {
                            const semestreValor = document.getElementById('swal-semestre').value;
                            const promedioValor = document.getElementById('swal-promedio').value;
                            const resolucionValor = document.getElementById('swal-resolucion').value;
                            const numero = parseFloat(promedioValor);
                            if (!semestreValor) {
                                Swal.showValidationMessage('Seleccione un semestre');
                                return false;
                            }
                            if (isNaN(numero) || numero < 0 || numero > 20) {
                                Swal.showValidationMessage('Ingrese un promedio valido entre 0 y 20');
                                return false;
                            }
                            if (!resolucionValor || resolucionValor.trim().length === 0) {
                                Swal.showValidationMessage('Ingrese el numero de resolucion');
                                return false;
                            }
                            return {
                                semestre: semestreValor,
                                promedio: numero,
                                resolucion: resolucionValor.trim(),
                            };
                        }
                    }).then((result) => {
                        if (!result.isConfirmed) return;

                        axios.patch('/api/alumno-convalidaciones/' + item.id + '/promedio', {
                            semestre: result.value.semestre,
                            promedio: result.value.promedio,
                            resolucion: result.value.resolucion,
                        }).then((response) => {
                            Swal.fire('Correcto', response.data.message, 'success');
                            this.cargarHistorial();
                        }).catch((error) => {
                            let message = 'No se pudo actualizar el registro.';
                            if (error && error.response && error.response.data && error.response.data.message) {
                                message = error.response.data.message;
                            }
                            Swal.fire('Error', message, 'error');
                        });
                    });
                },
            },
        }).mount('#app');
    </script>
@endsection
