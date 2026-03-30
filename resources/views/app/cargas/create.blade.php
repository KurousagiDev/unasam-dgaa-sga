@extends('layouts.nifty3.app')

@section('pagetitle', 'Asignar carga docente - ' . $departamento->nombre)

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/departamento') }}" class="text-decoration-none">Departamento</a></li>
            <li class="breadcrumb-item active" aria-current="page">Asignar carga docente — {{ $departamento->nombre }}</li>
        </ol>
    </nav>
    <h1 class="page-title mb-1 mt-3 display-6 fw-bold">Asignar carga docente</h1>
    <p class="lead">{{ $departamento->nombre }} — Semestre {{ $semestre }}</p>
@endsection

@section('content')
    <style>
        td { vertical-align: middle !important; }
        .label, .badge { font-size: 12px !important; }
    </style>
    <div class="row" id="app">
        <div class="col-12">
            <input type="hidden" id="route-imprimir" value="{{ route('departamento.carga.imprimir', [$departamento, 'semestre' => $semestre]) }}">
            <div class="card border">
                <div class="card-header">
                    <h5 class="card-title mb-0">Listado de cursos en su departamento académico</h5>
                </div>
                <div class="card-body" id="panel_carga">
                    @include('app.cargas.create.filtros')
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-hover table-sm table-bordered" id="table_teoria" style="width: 100%; font-size: 11px">
                                <thead>
                                    <tr>
                                        <th class="p-2">N°</th>
                                        <th class="p-2">Curso</th>
                                        <th class="p-2 text-center">HT</th>
                                        <th class="p-2 text-center">HP</th>
                                        <th class="p-2 text-center">Cred.</th>
                                        <th class="p-2 text-center">Matri</th>
                                        <th class="p-2">T</th>
                                        <th class="p-2">Secciones (T)</th>
                                        <th class="p-2 text-center">I</th>
                                        <th class="p-2">Grupos (P)</th>
                                        <th class="p-2">P</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @include('app.cargas.create.tabla')
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('app.cargas.create.modal_agregar_seccion')
        @include('app.cargas.create.modal_modificar_seccion')
        @include('app.cargas.create.modal_agregar_grupo')
        @include('app.cargas.create.modal_modificar_grupo')
        @include('app.cargas.create.modal_integrar_seccion')
    </div>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/plugins/select2.css') }}">
@endsection

@section('js')
    <script src="{{ asset('js/plugins/lodash.js') }}"></script>
    <script src="{{ asset('js/plugins/select2.js') }}"></script>  <!-- DATATABLES -->
    <link
        href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-1.13.6/b-2.4.1/b-colvis-2.4.1/b-html5-2.4.1/datatables.min.css"
        rel="stylesheet">
    <script
        src="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-1.13.6/b-2.4.1/b-colvis-2.4.1/b-html5-2.4.1/datatables.min.js">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script>
        // Function to export data
        function exportData() {
            new DataTable('#table_teoria', {
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                },
                buttons: [
                    'copy', 'excelHtml5', 'pdf'
                ],
                dom: 'lBfrtip',
            });
        }
    </script>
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
                        capacidad: 50,
                        modalSeccion: false,
                        secciones: [1, 2, 3, 4, 5, 6, 7, 8, 9],
                        grupos: [1, 2, 3, 4, 5, 6, 7, 8, 9],
                        seccion: {
                            Trabajador: '',
                            TrabajadorTeoria: '',
                            Seccion: 1,
                            Capacidad: 50,
                            Dirigido: false
                        },
                        grupo: {
                            Trabajador: '',
                            Grupo: 1,
                            Capacidad: 50
                        },
                        semestre: '{{ $semestre }}',
                        escuela_integrar: 25,
                        curso_seleccionado: {},
                        integrados: { cursos: [], disponibles: [], total_padre: 0 }
                    };
                },
                mounted() {
                    this.obtenerCursosDocentes();
                },
                methods: {
                    obtenerCursosDocentes() {
                        const vm = this;
                        axios.get('/api/departamento/cargas/{{ $departamento->id }}/crear', { params: { semestre: this.semestre } })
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
                    agregarSeccion(curso) {
                        const secciones = [1, 2, 3, 4, 5, 6, 7, 8, 9];
                        const diferencia = (curso.secciones || []).map(function(s) { return parseInt(s.seccion, 10); });
                        this.secciones = _.difference(secciones, diferencia);
                        this.seccion.Seccion = this.secciones[0] || 1;
                        this.seccion.Capacidad = 40;
                        this.curso = curso;
                        modalShow('agregar_seccion_modal');
                    },
                    guardarSeccion() {
                        const vm = this;
                        axios.post('/api/departamento/cargas/{{ $departamento->id }}', {
                            tipo: 'T',
                            datos: this.seccion,
                            curso_id: this.curso.id,
                            semestre: this.semestre
                        }).then(function(response) {
                            vm.curso.secciones = response.data.secciones;
                            modalHide('agregar_seccion_modal');
                        }).catch(function(response) {
                            if (typeof swal !== 'undefined') swal('Error', 'No se pudo guardar', 'error');
                        });
                    },
                    modificarSeccion(seccion, curso) {
                        const vm = this;
                        axios.get('/api/departamento/cargas/' + seccion.curso_programado_id + '/editar', { params: { tipo: 'T' } })
                            .then(function(response) {
                                vm.seccion = seccion;
                                vm.seccion_modificar = seccion;
                                vm.secciones_modificar = curso.secciones;
                                vm.curso = curso;
                                vm.seccion.Trabajador = response.data.seccion.Trabajador;
                                vm.seccion.TrabajadorTeoria = response.data.seccion.TrabajadorTeoria;
                                vm.seccion.Seccion = response.data.seccion.Seccion;
                                vm.seccion.Capacidad = response.data.seccion.Capacidad;
                                vm.seccion.Dirigido = response.data.seccion.Dirigido;
                                vm.secciones = response.data.secciones;
                                modalShow('modificar_seccion_modal');
                            });
                    },
                    actualizarSeccion() {
                        const vm = this;
                        axios.patch('/api/departamento/cargas/' + this.seccion_modificar.curso_programado_id, {
                            tipo: 'T',
                            datos: this.seccion,
                            semestre: this.semestre
                        }).then(function(response) {
                            vm.curso.secciones = response.data.secciones;
                            modalHide('modificar_seccion_modal');
                        }).catch(function(response) {
                            if (typeof swal !== 'undefined') swal('Error', response.data && response.data.mensaje ? response.data.mensaje : 'Error', 'error');
                        });
                    },
                    eliminarSeccion() {
                        const vm = this;
                        axios.delete('/api/departamento/cargas/' + this.seccion_modificar.curso_programado_id, { params: { tipo: 'T' } })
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
                    agregarGrupo(seccion, curso) {
                        const grupos = [1, 2, 3, 4, 5, 6, 7, 8, 9];
                        const diferencia = (seccion.grupos || []).map(function(g) { return parseInt(g.grupo, 10); });
                        this.grupos = _.difference(grupos, diferencia);
                        this.grupo.Grupo = this.grupos[0] || 1;
                        this.grupo.Seccion = seccion.seccion;
                        this.grupo.Capacidad = 40;
                        this.curso = curso;
                        modalShow('agregar_grupo_modal');
                    },
                    guardarGrupo() {
                        const vm = this;
                        axios.post('/api/departamento/cargas/{{ $departamento->id }}', {
                            tipo: 'P',
                            datos: this.grupo,
                            curso_id: this.curso.id,
                            semestre: this.semestre
                        }).then(function(response) {
                            vm.curso.secciones = response.data.secciones;
                            modalHide('agregar_grupo_modal');
                        }).catch(function(response) {
                            if (typeof swal !== 'undefined') swal('Error', 'No se pudo guardar', 'error');
                        });
                    },
                    modificarGrupo(grupo, seccion, curso) {
                        const vm = this;
                        axios.get('/api/departamento/cargas/' + grupo.curso_programado_grupo_id + '/editar', { params: { tipo: 'P' } })
                            .then(function(response) {
                                vm.grupo_modificar = grupo;
                                vm.grupos_modificar = seccion.grupos;
                                vm.curso = curso;
                                vm.grupo = response.data.grupo;
                                vm.grupos = response.data.grupos;
                                modalShow('modificar_grupo_modal');
                            });
                    },
                    actualizarGrupo() {
                        const vm = this;
                        axios.patch('/api/departamento/cargas/' + this.grupo_modificar.curso_programado_grupo_id, {
                            tipo: 'P',
                            datos: this.grupo,
                            semestre: this.semestre
                        }).then(function(response) {
                            vm.curso.secciones = response.data.secciones;
                            modalHide('modificar_grupo_modal');
                        }).catch(function(response) {
                            if (typeof swal !== 'undefined') swal('Error', response.data && response.data.mensaje ? response.data.mensaje : 'Error', 'error');
                        });
                    },
                    eliminarGrupo() {
                        const vm = this;
                        axios.delete('/api/departamento/cargas/' + this.grupo_modificar.curso_programado_grupo_id, { params: { tipo: 'P' } })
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
                    integrarSeccion(seccion, curso, mostrar) {
                        const vm = this;
                        axios.get('/api/departamento/cargas/integrar/' + seccion.curso_programado_id, { params: { tipo: 'T' } })
                            .then(function(response) {
                                vm.seccion = seccion;
                                vm.curso_seleccionado = curso;
                                vm.integrados.cursos = response.data.integrados;
                                vm.integrados.total_padre = response.data.carga && response.data.carga.alumnos_count ? response.data.carga.alumnos_count : 0;
                                if (mostrar) modalShow('modal_integrar_seccion');
                            });
                    },
                    seleccionarEscuelaIntegrar(seccion) {
                        const vm = this;
                        axios.get('/api/departamento/cargas/integrar/' + seccion.curso_programado_id + '/escuelas', { params: { escuela: this.escuela_integrar } })
                            .then(function(response) {
                                vm.integrados.disponibles = response.data.para_integrar;
                            })
                            .catch(function(response) {
                                if (typeof swal !== 'undefined') swal('Error', 'Compruebe su conexión a internet', 'error');
                            });
                    },
                    agregarIntegracion(curso, seccion) {
                        const vm = this;
                        axios.post('/api/departamento/cargas/integrar/' + seccion.curso_programado_id, { curso: curso })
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
                    eliminarIntegracion(integrado, seccion) {
                        const vm = this;
                        axios.delete('/api/departamento/cargas/integrar/' + integrado.integracion_id)
                            .then(function(response) {
                                vm.$nextTick(function() {
                                    vm.integrarSeccion(seccion, integrado, false);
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
                    },
                    obtenerLongitud(curso) {
                        let cont = 0;
                        for (let i in (curso.secciones || [])) {
                            const g = (curso.secciones[i].grupos || []).length;
                            cont += g || 1;
                        }
                        return cont === 0 ? 1 : cont;
                    },
                    random() {
                        return Math.floor(Math.random() * 200);
                    },
                    es_madre() {
                        return this.random() === 1;
                    }
                },
                computed: {
                    cursosFiltrados() {
                        if (!this.escuela) return this.cursos;
                        return this.cursos.filter(function(c) {
                            const id = (c.escuela && c.escuela.id) || c.escuela_id || '';
                            return String(id) === String(this.escuela);
                        }.bind(this));
                    },
                    ruta_imprimir() {
                        const el = document.getElementById('route-imprimir');
                        let ruta = el ? el.value : '';
                        if (this.cursos_con_carga) ruta += '&con_alumnos=1';
                        ruta += '&escuela_id=' + (this.escuela || '');
                        return ruta;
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
    <style>
        .modal-backdrop {
            z-index: 98;
        }
    </style>   
@endsection
