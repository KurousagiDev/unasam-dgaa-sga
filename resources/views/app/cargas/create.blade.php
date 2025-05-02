@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Asignar Carga Docente</h1>
    <p1 class="text-light">{{ $departamento->nombre }}</p1>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <div class="panel-control">
                        <input type="hidden"
                               value="{{ route('departamento.carga.imprimir', [$departamento, 'semestre' => $semestre]) }}"
                               id="route-imprimir">
                    </div>
                    <h3 class="panel-title">Listado de cursos en su departamento académico</h3>
                </div>
                <div class="panel-body" id="panel_carga" data-target="#panel_carga">
                    @include('app.cargas.create.filtros')
                    <div class="row">
                        <div class="col-12">
                            @{{ escuela }}</div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-hover table-condensed table-bordered" id="table_teoria"
                                   style="width: 100%; font-size: 11px">
                                <thead>
                                    <tr>
                                        <th style="padding: 15px 10px;">N°</th>
                                        <th style="padding: 15px 10px;">Curso</th>
                                        <th style="padding: 15px 10px;">HT</th>
                                        <th style="padding: 15px 10px;">HP</th>
                                        <th style="padding: 15px 10px;">Cred.</th>
                                        <th style="padding: 15px 10px;">Matri</th>
                                        <th style="padding: 15px 10px;">Ingres.</th>
                                        <th style="padding: 15px 10px;">T</th>
                                        <th style="padding: 15px 10px;">Secciones (T)</th>
                                        <th style="padding: 15px 10px;">I</th>
                                        <th style="padding: 15px 10px;">Grupos (P)</th>
                                        <th style="padding: 15px 10px;">P</th>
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
    <style>
        td {
            vertical-align: middle !important;
        }

        .label {
            font-size: 12px !important;
        }

        .modal-backdrop {
            z-index: 9999;
        }

        .modal-dialog {
            z-index: 10000;
        }

        .modal {
            text-align: center;
            z-index: 9998;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/plugins/select2.css') }}">
@endsection
@section('js')
    <script src="{{ asset('js/plugins/lodash.js') }}"></script>
    <script src="{{ asset('js/plugins/select2.js') }}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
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
                integrados: {
                    cursos: [],
                    disponibles: [],
                    total_padre: 0
                }
            },
            ready: function() {

                $("#panel_carga").niftyOverlay();
                $("#modal_agregar_seccion").niftyOverlay();
                $("#modal_modificar_seccion").niftyOverlay();
                $("#modal_modificar_grupo").niftyOverlay();
                $("#modal_integrar").niftyOverlay();

                this.obtenerCursosDocentes();
            },
            methods: {
                obtenerCursosDocentes: function() {
                    $("#panel_carga").niftyOverlay('show');
                    this.$http.get('/api/departamento/cargas/{{ $departamento->id }}/crear', {
                        semestre: '{{ $semestre }}'
                    }).then(function(response) {
                        this.cursos = response.data.cursos;
                        this.docentes = response.data.docentes;
                        $("#panel_carga").niftyOverlay('hide');
                        Vue.nextTick(function() {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    }).catch(function(response) {
                        swal('Error', response.data.msg, 'error');
                        $("#panel_carga").niftyOverlay('hide');
                    });
                },
                /** Secciones **/
                agregarSeccion: function(curso) {
                    $("#agregar_seccion_modal").modal('show');
                    let secciones = [1, 2, 3, 4, 5, 6, 7, 8, 9];
                    let diferencia = _.map(curso.secciones, function(seccion) {
                        return parseInt(seccion.seccion);
                    });
                    this.secciones = _.difference(secciones, diferencia);
                    this.seccion.Seccion = this.secciones[0];
                    this.seccion.Capacidad = 40;
                    this.curso = curso;
                },
                guardarSeccion: function() {
                    $("#modal_agregar_seccion").niftyOverlay('show');
                    this.$http.post('/api/departamento/cargas/{{ $departamento->id }}', {
                        tipo: 'T',
                        datos: this.seccion,
                        curso_id: this.curso.id,
                        semestre: this.semestre,
                    }).then(function(response) {
                        this.curso.secciones = response.data.secciones;

                        $("#agregar_seccion_modal").modal('hide');
                        $("#modal_agregar_seccion").niftyOverlay('hide');
                    }).catch(function(response) {
                        $("#modal_agregar_seccion").niftyOverlay('hide');
                        swal('Error', 'No se pudo guardar', 'error');
                    });
                },
                modificarSeccion: function(seccion, curso) {
                    
                    this.$http.get('/api/departamento/cargas/' + seccion.curso_programado_id + '/editar', {
                        tipo: 'T'
                    }).then(function(response) {
                        this.seccion = seccion;
                        this.seccion_modificar = seccion;
                        this.secciones_modificar = curso.secciones;
                        this.curso = curso;

                        this.seccion.Trabajador = response.data.seccion.Trabajador;
                        this.seccion.TrabajadorTeoria = response.data.seccion.TrabajadorTeoria;
                        this.seccion.Seccion = response.data.seccion.Seccion;
                        this.seccion.Capacidad = response.data.seccion.Capacidad;
                        this.seccion.Dirigido = response.data.seccion.Dirigido;

                        this.secciones = response.data.secciones;

                        $("#modificar_seccion_modal").modal('show');
                    });
                },
                actualizarSeccion: function() {
                    $("#modal_modificar_seccion").niftyOverlay('show');
                    this.$http.patch('/api/departamento/cargas/' + this.seccion_modificar.curso_programado_id, {
                        tipo: 'T',
                        datos: this.seccion,
                        semestre: this.semestre
                    }).then(function(response) {
                        this.curso.secciones = response.data.secciones;
                        $("#modificar_seccion_modal").modal('hide');
                        $("#modal_modificar_seccion").niftyOverlay('hide');
                    }).catch(function(response) {
                        $("#modal_modificar_seccion").niftyOverlay('hide');
                        //console.log(response);
                        swal('Error', response.data.mensaje, 'error');
                    });
                },
                eliminarSeccion: function() {
                    console.log(this.seccion_modificar);
                    $("#modal_modificar_seccion").niftyOverlay('show');
                    this.$http.delete('/api/departamento/cargas/' + this.seccion_modificar.curso_programado_id, {
                        tipo: 'T'
                    }).then(function(response) {
                        this.secciones_modificar.$remove(this.seccion_modificar);
                        $("#modificar_seccion_modal").modal('hide');
                        $("#modal_modificar_seccion").niftyOverlay('hide');
                        swal('Completado', response.data.msg, 'success');
                    }).catch(function(response) {
                        $("#modal_modificar_seccion").niftyOverlay('hide');
                        swal('Error', response.data.mensaje, 'error');
                    });
                },
                /** Fin Secciones **/
                /** Grupos **/
                agregarGrupo: function(seccion, curso) {
                    $("#agregar_grupo_modal").modal('show');
                    let grupos = [1, 2, 3, 4, 5, 6, 7, 8, 9];
                    let diferencia = _.map(seccion.grupos, function(curso) {
                        return parseInt(curso.grupo);
                    });
                    this.grupos = _.difference(grupos, diferencia);
                    this.grupo.Grupo = this.grupos[0];
                    this.grupo.Seccion = seccion.seccion;
                    this.grupo.Capacidad = 40;
                    this.curso = curso;
                },
                guardarGrupo: function() {
                    $("#modal_agregar_grupo").niftyOverlay('show');
                    this.$http.post('/api/departamento/cargas/{{ $departamento->id }}', {
                        tipo: 'P',
                        datos: this.grupo,
                        curso_id: this.curso.id,
                        semestre: this.semestre
                    }).then(function(response) {
                        this.curso.secciones = response.data.secciones;
                        $("#agregar_grupo_modal").modal('hide');
                        $("#modal_agregar_grupo").niftyOverlay('hide');
                    }).catch(function(response) {
                        $("#modal_agregar_grupo").niftyOverlay('hide');
                        swal('Error', 'No se pudo guardar', 'error');
                    });
                },
                modificarGrupo: function(grupo, seccion, curso) {
                    this.$http.get('/api/departamento/cargas/' + grupo.curso_programado_grupo_id + '/editar', {
                        tipo: 'P'
                    }).then(function(response) {
                        this.grupo_modificar = grupo;
                        this.grupos_modificar = seccion.grupos;
                        this.curso = curso;

                        this.grupo = response.data.grupo;
                        this.grupos = response.data.grupos;
                        $("#modificar_grupo_modal").modal('show');
                    });
                },

                actualizarSeccion: function() {
                    $("#modal_modificar_seccion").niftyOverlay('show');
                    this.$http.patch('/api/departamento/cargas/' + this.seccion_modificar.curso_programado_id, {
                        tipo: 'T',
                        datos: this.seccion,
                        semestre: this.semestre
                    }).then(function(response) {
                        this.curso.secciones = response.data.secciones;
                        $("#modificar_seccion_modal").modal('hide');
                        $("#modal_modificar_seccion").niftyOverlay('hide');
                    }).catch(function(response) {
                        $("#modal_modificar_seccion").niftyOverlay('hide');
                        swal('Error', response.data.mensaje, 'error');
                    });
                },
                actualizarGrupo: function() {
                    $("#modal_modificar_grupo").niftyOverlay('show');
                    this.$http.patch('/api/departamento/cargas/' + this.grupo_modificar.curso_programado_grupo_id, {
                        tipo: 'P',
                        datos: this.grupo,
                        semestre: this.semestre
                    }).then(function(response) {
                        this.curso.secciones = response.data.secciones;
                        $("#modificar_grupo_modal").modal('hide');
                        $("#modal_modificar_grupo").niftyOverlay('hide');
                    }).catch(function(response) {
                        $("#modal_modificar_grupo").niftyOverlay('hide');
                        swal('Error', response.data.mensaje, 'error');
                    });
                },
                eliminarGrupo: function() {
                    $("#modal_modificar_grupo").niftyOverlay('show');
                    this.$http.delete('/api/departamento/cargas/' + this.grupo_modificar.curso_programado_grupo_id, {
                        tipo: 'P'
                    }).then(function(response) {
                        this.grupos_modificar.$remove(this.grupo_modificar);
                        $("#modificar_grupo_modal").modal('hide');
                        $("#modal_modificar_grupo").niftyOverlay('hide');
                        swal('Completado', response.data.msg, 'success');
                    }).catch(function(response) {
                        $("#modal_modificar_grupo").niftyOverlay('hide');
                        swal('Error', response.data.mensaje, 'error');
                    });
                },
                /** Fin Grupos **/
                /** Integraciones **/
                integrarSeccion: function(seccion, curso, mostrar) {
               // console.log(seccion);
                    this.$http.get('/api/departamento/cargas/integrar/' + seccion.curso_programado_id, {
                        tipo: 'T'
                    }).then(function(response) {
                        this.seccion = seccion;
                        this.curso_seleccionado = curso;
                        this.integrados.cursos = response.data.integrados;
                        this.integrados.total_padre = response.data.carga.alumnos_count;
                        if (mostrar) {
                            $("#modal_integrar_seccion").modal('show');
                        }
                    });
                },
                seleccionarEscuelaIntegrar: function(seccion) {
                    $("#modal_integrar").niftyOverlay('show');
                    this.$http.get('/api/departamento/cargas/integrar/' + seccion.curso_programado_id + '/escuelas', {
                        escuela: this.escuela_integrar
                    }).then(function(response) {
                        $("#modal_integrar").niftyOverlay('hide');
                        this.integrados.disponibles = response.data.para_integrar;
                    }).catch(function(response) {
                        $("#modal_integrar").niftyOverlay('hide');
                        swal('Error', 'Compruebe su conexiÃ³n a internet', 'error');
                    });
                },
                agregarIntegracion: function(curso, seccion) {
                    var self = this;
                    $("#modal_integrar").niftyOverlay('show');
                    this.$http.post('/api/departamento/cargas/integrar/' + seccion.curso_programado_id, {
                        curso: curso
                    }).then(function(response) {
                        $("#modal_integrar").niftyOverlay('hide');
                        Vue.nextTick(function() {
                            self.integrarSeccion(seccion, curso, false);
                            self.seleccionarEscuelaIntegrar(seccion);
                        });
                        if (response.data.mensaje) {
                            self.notify('info', '', response.data.mensaje);
                        }
                    }).catch(function(response) {
                        $("#modal_integrar").niftyOverlay('hide');
                        swal('Error', 'Compruebe su conexión a internet', 'error');
                    });
                },
                eliminarIntegracion: function(integrado, seccion) {
                    var self = this;
                    $("#modal_integrar").niftyOverlay('show');
                    this.$http.delete('/api/departamento/cargas/integrar/' + integrado.integracion_id).then(function(response) {
                        $("#modal_integrar").niftyOverlay('hide');
                        Vue.nextTick(function() {
                            self.integrarSeccion(seccion, integrado, false);
                            self.seleccionarEscuelaIntegrar(seccion);
                        });
                        if (response.data.mensaje) {
                            self.notify('info', '', response.data.mensaje);
                        }
                    }).catch(function(response) {
                        $("#modal_integrar").niftyOverlay('hide');
                        swal('Error', 'Compruebe su conexiÃ³n a internet', 'error');
                    });
                },
                convertirEntero: function(numero) {
                    return parseInt(numero);
                },
                obtenerLongitud: function(curso) {
                    var cont = 0;
                    for (var i in curso.secciones) {
                        var seccion = curso.secciones[i];
                        for (var j in seccion.grupos) {
                            cont++;
                        }
                    }
                    return cont == 0 ? 1 : cont;
                },
                random: function() {
                    return Math.floor(Math.random() * 200);
                },
                es_madre: function() {
                    let ran = this.random();
                    return ran === 1;
                },
            },
            computed: {
                ruta_imprimir: function() {
                    var ruta = $("#route-imprimir").val();
                    if (this.cursos_con_carga) {
                        ruta = ruta + "&con_alumnos=1";
                    }
                    ruta = ruta + "&escuela_id=" + this.escuela;
                    return ruta;
                }
            },
            watch: {
                cursos: {
                    handler: function() {
                        Vue.nextTick(function() {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    },
                    deep: true
                }
            }
        });
    </script>
@endsection
