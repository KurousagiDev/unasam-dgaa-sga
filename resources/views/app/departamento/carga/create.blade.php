@extends('layouts.nifty4.app')

@section('header')
    <div class="content__wrap py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/departamento') }}" class="text-decoration-none">Departamento</a></li>
                <li class="breadcrumb-item active" aria-current="page">Asignar carga académica — {{ $departamento->nombre }}</li>
            </ol>
        </nav>
        <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Asignar carga académica</h1>
        <p class="lead">{{ $departamento->nombre }} — Semestre {{ $semestre }}</p>
    </div>
@endsection

@section('content')
    <style>
        td { vertical-align: middle !important; }
        .label, .badge { font-size: 12px !important; }
    </style>
    <div class="row" id="app">
        <div class="col-12">
            <input type="hidden" value="{{ route('departamento.carga.imprimir', [$departamento, 'semestre' => $semestre]) }}" id="route-imprimir">
            <div class="card border">
                <div class="card-header">
                    <h5 class="card-title mb-0">Listado de cursos en su departamento académico</h5>
                </div>
                <div class="card-body" id="panel_carga">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-md-4">
                            <label for="departamento" class="form-label fw-bold">Cambiar departamento académico</label>
                            <select v-model="departamento" id="departamento" class="form-select">
                                @foreach(user()->departamentos as $dep)
                                    <option value="{{ $dep->id }}">{{ $dep->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <a :href="'/departamento/'+departamento+'/carga/create?semestre={{ $semestre }}'"
                               class="btn btn-primary">
                                <i class="ti-check"></i> Seleccionar
                            </a>
                        </div>
                    </div>
                    <hr>
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-md-4">
                            <label for="escuela" class="form-label fw-bold">Escuela</label>
                            <select v-model="escuela" id="escuela" class="form-select" name="escuela_id">
                                <option value="" selected>Todas las escuelas</option>
                                @foreach($escuelas as $escuela)
                                    <option value="{{ $escuela->escuela_id }}">{{ $escuela->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input id="cursos_con_carga" class="form-check-input" type="checkbox" v-model="cursos_con_carga">
                                <label class="form-check-label fw-bold" for="cursos_con_carga">Ver solo los cursos con alumnos</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <a :href="ruta_imprimir" target="_blank" class="btn btn-primary btn-sm">
                                <i class="pli-printer"></i> Imprimir
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('departamento.integracion.edit', [$departamento, $semestre]) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="pli-printer"></i> Ver integrados
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <h5 class="fw-bold">Cursos críticos</h5>
                        </div>
                    </div>
                    <div class="row">
                        @include('app.departamento.carga.create.tabla', ['cursos' => 'cursos_criticos_filtrados'])
                    </div>
                    <div class="row" v-if="cursos_no_criticos.length > 0">
                        <div class="col-12">
                            <h5 class="fw-bold mt-3">Otros cursos</h5>
                        </div>
                    </div>
                    <div class="row" v-show="cursos_no_criticos.length > 0">
                        @include('app.departamento.carga.create.tabla', ['cursos' => 'cursos_no_criticos_filtrados'])
                    </div>
                    <div class="row" v-show="false">
                        <div class="col-12">
                            <div class="alert alert-info">
                                Debe asignar primero la carga de los ciclos <b>pares</b> para poder asignar la carga de los cursos críticos.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('app.departamento.carga.create.modal_agregar_seccion')
        @include('app.departamento.carga.create.modal_modificar_seccion')
        @include('app.departamento.carga.create.modal_agregar_grupo')
        @include('app.departamento.carga.create.modal_modificar_grupo')
        @include('app.departamento.carga.create.modal_integrar_seccion')
    </div>
@endsection
@section('js')
    <script src="{{ asset('js/plugins/lodash.js') }}"></script>
    <script src="{{ asset('js/plugins/select2.js') }}"></script>
    <script>
        (function() {
            const token = document.head.querySelector('meta[name="csrf-token"]');
            if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

            function modalShow(id) {
                const el = document.getElementById(id);
                if (el && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    bootstrap.Modal.getOrCreateInstance(el).show();
                }
            }
            function modalHide(id) {
                const el = document.getElementById(id);
                if (el && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const inst = bootstrap.Modal.getInstance(el);
                    if (inst) inst.hide();
                }
            }

            Vue.createApp({
                data() {
                    return {
                        departamento: '{{ $departamento->id }}',
                        cursos: [],
                        docentes: [],
                        docentes_agregar: [],
                        docentes_agregar_grupo: [],
                        secciones_modificar: [],
                        grupos_modificar: [],
                        grupo_modificar: [],
                        seccion_modificar: {},
                        agregandoGrupoNuevo: false,
                        docente: {},
                        docente_actas: {},
                        escuela: '',
                        curso: {},
                        cursos_con_carga: false,
                        capacidad: 40,
                        modalSeccion: false,
                        secciones: [1, 2, 3, 4, 5, 6, 7, 8, 9],
                        grupos: [1, 2, 3, 4, 5, 6, 7, 8, 9],
                        seccion: {
                            Trabajador: '',
                            TrabajadorTeoria: '',
                            Seccion: 1,
                            Capacidad: 40,
                            Dirigido: false
                        },
                        grupo: {
                            Trabajador: '',
                            Grupo: 1,
                            Capacidad: 40
                        },
                        semestre: '{{ $semestre }}',
                        escuela_integrar: 25,
                        curso_seleccionado: {},
                        integrados: { cursos: [], disponibles: [], total_padre: {} },
                        porcentaje_dictable: -1
                    };
                },
                mounted() {
                    this.fetchData();
                },
                methods: {
                    fetchData() {
                        const vm = this;
                        axios.get('/api/departamento/{{ $departamento->id }}/carga/create', { params: { semestre: '{{ $semestre }}' } })
                            .then(function(response) {
                                vm.cursos = response.data.cursos;
                                vm.docentes = response.data.docentes;
                                vm.$nextTick(function() {
                                    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                                        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(node) {
                                            new bootstrap.Tooltip(node);
                                        });
                                    }
                                });
                            })
                            .catch(function(response) {
                                if (typeof swal !== 'undefined') swal('Error', response.data && response.data.msg ? response.data.msg : 'Error', 'error');
                            });
                    },
                    agregarSeccion(secciones_agregar, curso) {
                        const secciones = [1, 2, 3, 4, 5, 6, 7, 8, 9];
                        const diferencia = (curso.secciones || []).map(function(s) { return parseInt(s.Seccion); });
                        this.secciones = _.difference(secciones, diferencia);
                        this.seccion.Seccion = this.secciones[0] || 1;
                        this.seccion.Capacidad = 40;
                        this.docentes_agregar = secciones_agregar;
                        this.curso = curso;
                        modalShow('agregar_seccion_modal');
                    },
                    guardarSeccion() {
                        const vm = this;
                        axios.post('/api/departamento/{{ $departamento->id }}/carga', {
                            tipo: 'T',
                            seccion: this.seccion,
                            curso: this.curso,
                            semestre: this.semestre
                        }).then(function(response) {
                            vm.docentes_agregar.push(response.data.seccion);
                            modalHide('agregar_seccion_modal');
                        }).catch(function(response) {
                            if (typeof swal !== 'undefined') swal('Error', response.data && response.data.mensaje ? response.data.mensaje : 'Error', 'error');
                        });
                    },
                    modificarSeccion(seccion, secciones, curso) {
                        const vm = this;
                        axios.get('/api/departamento/{{ $departamento->id }}/carga/' + seccion.CursoProgramado + '/edit', { params: { tipo: 'T' } })
                            .then(function(response) {
                                vm.seccion_modificar = seccion;
                                vm.secciones_modificar = secciones;
                                vm.curso_seleccionado = curso;
                                vm.seccion = response.data.seccion;
                                vm.secciones = response.data.secciones;
                                modalShow('modificar_seccion_modal');
                            });
                    },
                    actualizarSeccion(seccion) {
                        const vm = this;
                        axios.patch('/api/departamento/{{ $departamento->id }}/carga/' + seccion.CursoProgramado, {
                            tipo: 'T',
                            seccion: this.seccion,
                            curso: this.curso,
                            semestre: this.semestre
                        }).then(function(response) {
                            vm.seccion_modificar.nombre_docente = response.data.seccion.nombre_docente;
                            vm.seccion_modificar.Capacidad = response.data.seccion.Capacidad;
                            vm.seccion_modificar.Trabajador = response.data.seccion.Trabajador;
                            vm.seccion_modificar.TrabajadorTeoria = response.data.seccion.TrabajadorTeoria;
                            vm.seccion_modificar.Seccion = response.data.seccion.Seccion;
                            modalHide('modificar_seccion_modal');
                        }).catch(function(response) {
                            if (typeof swal !== 'undefined') swal('Error', response.data && response.data.mensaje ? response.data.mensaje : 'Error', 'error');
                        });
                    },
                    eliminarSeccion(seccion) {
                        const vm = this;
                        axios.delete('/api/departamento/{{ $departamento->id }}/carga/' + seccion.CursoProgramado, { params: { tipo: 'T' } })
                            .then(function(response) {
                                const idx = vm.secciones_modificar.indexOf(vm.seccion_modificar);
                                if (idx !== -1) vm.secciones_modificar.splice(idx, 1);
                                modalHide('modificar_seccion_modal');
                                if (typeof swal !== 'undefined') swal('Completado', response.data.msg, 'success');
                            })
                            .catch(function(response) {
                                if (typeof swal !== 'undefined') swal('Error', response.data && response.data.mensaje ? response.data.mensaje : 'Error', 'error');
                            });
                    },
                    eliminarGrupo(grupo) {
                        const vm = this;
                        axios.delete('/api/departamento/{{ $departamento->id }}/carga/' + grupo.CursoProgramadoGrupo, { params: { tipo: 'P' } })
                            .then(function(response) {
                                const idx = vm.grupos_modificar.indexOf(vm.grupo_modificar);
                                if (idx !== -1) vm.grupos_modificar.splice(idx, 1);
                                modalHide('modificar_grupo_modal');
                                if (typeof swal !== 'undefined') swal('Completado', response.data.msg, 'success');
                            })
                            .catch(function(response) {
                                if (typeof swal !== 'undefined') swal('Error', response.data && response.data.mensaje ? response.data.mensaje : 'Error', 'error');
                            });
                    },
                    agregarGrupo(seccion, curso) {
                        this.docentes_agregar_grupo = seccion.grupos || [];
                        const grupos = [1, 2, 3, 4, 5, 6, 7, 8, 9];
                        const diferencia = (seccion.grupos || []).map(function(g) { return parseInt(g.Grupo); });
                        this.grupos = _.difference(grupos, diferencia);
                        this.grupo.Grupo = this.grupos[0] || 1;
                        this.grupo.Seccion = seccion.Seccion;
                        this.grupo.Capacidad = 40;
                        this.curso = curso;
                        modalShow('agregar_grupo_modal');
                    },
                    guardarGrupo() {
                        const vm = this;
                        axios.post('/api/departamento/{{ $departamento->id }}/carga', {
                            tipo: 'P',
                            seccion: this.grupo,
                            curso: this.curso,
                            semestre: this.semestre
                        }).then(function(response) {
                            vm.docentes_agregar_grupo.push(response.data.grupo);
                            modalHide('agregar_grupo_modal');
                        }).catch(function(response) {
                            if (typeof swal !== 'undefined') swal('Error', 'No se pudo guardar', 'error');
                        });
                    },
                    modificarGrupo(grupo, grupos) {
                        const vm = this;
                        axios.get('/api/departamento/{{ $departamento->id }}/carga/' + grupo.CursoProgramadoGrupo + '/edit', { params: { tipo: 'P' } })
                            .then(function(response) {
                                vm.grupo_modificar = grupo;
                                vm.grupos_modificar = grupos;
                                vm.grupo = response.data.grupo;
                                vm.grupos = response.data.grupos;
                                modalShow('modificar_grupo_modal');
                            });
                    },
                    actualizarGrupo(grupo) {
                        const vm = this;
                        axios.patch('/api/departamento/{{ $departamento->id }}/carga/' + grupo.CursoProgramadoGrupo, {
                            tipo: 'P',
                            grupo: this.grupo,
                            curso: this.curso,
                            semestre: this.semestre
                        }).then(function(response) {
                            vm.grupo_modificar.Capacidad = response.data.grupo.Capacidad;
                            vm.grupo_modificar.Trabajador = response.data.grupo.Trabajador;
                            vm.grupo_modificar.Grupo = response.data.grupo.Grupo;
                            vm.grupo_modificar.Nombredocente = response.data.grupo.Nombredocente;
                            modalHide('modificar_grupo_modal');
                        }).catch(function(response) {
                            if (typeof swal !== 'undefined') swal('Error', response.data && response.data.mensaje ? response.data.mensaje : 'Error', 'error');
                        });
                    },
                    integrarSeccion(seccion, curso, mostrar) {
                        const vm = this;
                        axios.get('/api/departamento/{{ $departamento->id }}/integrados/' + seccion.CursoProgramado, { params: { tipo: 'T' } })
                            .then(function(response) {
                                vm.seccion = seccion;
                                vm.curso_seleccionado = curso;
                                vm.integrados.cursos = response.data.integrados;
                                vm.integrados.total_padre = response.data.total_padre;
                                if (mostrar) modalShow('modal_integrar_seccion');
                            });
                    },
                    seleccionarEscuelaIntegrar(seccion) {
                        const vm = this;
                        axios.get('/api/departamento/{{ $departamento->id }}/integrados/' + seccion.CursoProgramado + '/edit', { params: { escuela: this.escuela_integrar } })
                            .then(function(response) {
                                vm.integrados.disponibles = response.data.para_integrar;
                            })
                            .catch(function(response) {
                                if (typeof swal !== 'undefined') swal('Error', 'Compruebe su conexión a internet', 'error');
                            });
                    },
                    obtenerLongitud(curso) {
                        let cont = 0;
                        for (let i in (curso.secciones || [])) {
                            const g = (curso.secciones[i].grupos || []).length;
                            cont += g || 1;
                        }
                        return cont === 0 ? 1 : cont;
                    },
                    agregarIntegracion(curso, seccion) {
                        const vm = this;
                        axios.post('/api/departamento/{{ $departamento->id }}/integrados/', { curso: curso, seccion: seccion })
                            .then(function(response) {
                                vm.$nextTick(function() {
                                    vm.integrarSeccion(seccion, curso, false);
                                    vm.seleccionarEscuelaIntegrar(seccion);
                                });
                                if (response.data.mensaje && typeof vm.notify === 'function') vm.notify('info', '', response.data.mensaje);
                            })
                            .catch(function(response) {
                                if (typeof swal !== 'undefined') swal('Error', 'Compruebe su conexión a internet', 'error');
                            });
                    },
                    eliminarIntegracion(curso, seccion) {
                        const vm = this;
                        axios.delete('/api/departamento/{{ $departamento->id }}/integrados/' + curso.cursointegrado)
                            .then(function(response) {
                                vm.$nextTick(function() {
                                    vm.integrarSeccion(seccion, curso, false);
                                    vm.seleccionarEscuelaIntegrar(seccion);
                                });
                                if (response.data.mensaje && typeof vm.notify === 'function') vm.notify('info', '', response.data.mensaje);
                            })
                            .catch(function(response) {
                                if (typeof swal !== 'undefined') swal('Error', 'Compruebe su conexión a internet', 'error');
                            });
                    },
                    convertirEntero(numero) {
                        return parseInt(numero, 10);
                    }
                },
                computed: {
                    totalHorasIntegradas() { return 0; },
                    ruta_imprimir() {
                        const el = document.getElementById('route-imprimir');
                        let ruta = el ? el.value : '';
                        if (this.cursos_con_carga) ruta += '&con_alumnos=1';
                        ruta += '&escuela_id=' + (this.escuela || '');
                        return ruta;
                    },
                    cursos_criticos() {
                        return _.filter(this.cursos, function(c) { return c.critico; });
                    },
                    cursos_no_criticos() {
                        return _.filter(this.cursos, function(c) { return !c.critico; });
                    },
                    cursos_criticos_filtrados() {
                        if (!this.escuela) return this.cursos_criticos;
                        return this.cursos_criticos.filter(function(c) { return String(c.Escuela || c.escuela_id || '') === String(this.escuela); }.bind(this));
                    },
                    cursos_no_criticos_filtrados() {
                        if (!this.escuela) return this.cursos_no_criticos;
                        return this.cursos_no_criticos.filter(function(c) { return String(c.Escuela || c.escuela_id || '') === String(this.escuela); }.bind(this));
                    },
                    cursos_pares() {
                        return _.filter(this.cursos, function(c) { return parseInt(c.Valor, 10) % 2 === 0 || c.Valor > 8; });
                    },
                    cursos_impares() {
                        return _.filter(this.cursos, function(c) { return parseInt(c.Valor, 10) % 2 !== 0 && c.Valor <= 8; });
                    },
                    cursos_impares_programados() {
                        return _.filter(this.cursos_impares, function(c) { return (c.pre_matriculados || 0) + (c.ingresantes || 0) <= (c.secciones || []).length * 40; });
                    },
                    suficientes_cursos_impares_programados() {
                        return this.cursos_impares.length && (100 * this.cursos_impares_programados.length / this.cursos_impares.length > this.porcentaje_dictable);
                    },
                    cursos_pares_programados() {
                        return _.filter(this.cursos_pares, function(c) { return (c.pre_matriculados || 0) + (c.ingresantes || 0) <= (c.secciones || []).length * 40; });
                    },
                    suficientes_cursos_pares_programados() {
                        return this.cursos_pares.length && (100 * this.cursos_pares_programados.length / this.cursos_pares.length > this.porcentaje_dictable);
                    }
                },
                watch: {
                    cursos: {
                        handler() {
                            const vm = this;
                            this.$nextTick(function() {
                                if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                                    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(node) {
                                        new bootstrap.Tooltip(node);
                                    });
                                }
                            });
                        },
                        deep: true
                    }
                }
            }).mount('#app');
        })();
    </script>
@endsection

