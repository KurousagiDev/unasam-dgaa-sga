@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Asignar carga académica</h1>
    <p class="text-light">{{$departamento->nombre}}</p>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <div class="panel-control">
                        <input type="hidden"
                               value="{{route('departamento.carga.imprimir', [$departamento, 'semestre' => $semestre])}}"
                               id="route-imprimir">
                    </div>
                    <h3 class="panel-title">Listado de cursos en su departamento académico</h3>
                </div>
                <div class="panel-body" id="panel_carga" data-target="#panel_carga">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="escuela" class="control-label text-bold">Cambiar departamento
                                    académico</label>
                                <select v-model="departamento" id="departamento" class="form-control">
                                    @foreach(user()->departamentos as $dep)
                                        <option value="{{$dep->id}}">{{$dep->nombre}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="control-label text-bold">&nbsp;</label><br>

                            <a type="submit"
                               :href="'/departamento/'+departamento+'/carga/create?semestre={{$semestre}}'"
                               class="btn btn-bordered-primary btn-hover-primary btn-rounded">
                                <i class="ti-check"> </i> Seleccionar
                            </a>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="escuela" class="control-label text-bold">Escuela</label>
                                <select v-model="escuela" id="escuela" class="form-control" name="escuela_id">
                                    <option value="" selected>Todas las escuelas</option>
                                    @foreach($escuelas as $escuela)
                                        <option value="{{$escuela->escuela_id}}">{{$escuela->nombre}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="control-label text-bold">Filtro de docentes:</label>

                            <div class="checkbox">
                                <input id="cursos_con_carga" class="magic-checkbox" type="checkbox"
                                       v-model="cursos_con_carga">
                                <label for="cursos_con_carga">Ver solo los cursos con alumnos</label>
                            </div>

                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label><br>
                            <a :href="ruta_imprimir"
                               target="_blank"
                               class="btn btn-primary btn-labeled fa fa-print">
                                Imprimir
                            </a>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label><br>
                            <a href="{{route('departamento.integracion.edit', [$departamento, $semestre])}}"
                               target="_blank"
                               class="btn btn-primary btn-labeled fa fa-print">
                                Ver integrados
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h4>Cursos críticos</h4>
                        </div>
                    </div>
                    <div class="row">
                        @include('app.departamento.carga.create.tabla', ['cursos' => 'cursos_criticos'])
                    </div>
                    <div class="row" v-if="cursos_no_criticos.length > 0">
                        <div class="col-md-12">
                            <h4>Otros cursos</h4>
                        </div>
                    </div>
                    <div class="row" v-show="cursos_no_criticos.length > 0">
                        @include('app.departamento.carga.create.tabla', ['cursos' => 'cursos_no_criticos'])
                    </div>
                    <div class="row" v-show="false">
                        <div class="col-md-12">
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
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }

        .label {
            font-size: 12px !important;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                departamento: '{{$departamento->id}}',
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
                semestre: '{{$semestre}}',
                escuela_integrar: 25,
                curso_seleccionado: {},
                integrados: {
                    cursos: [],
                    disponibles: [],
                    total_padre: {}
                },
                porcentaje_dictable: -1
            },
            ready: function () {

                $("#panel_carga").niftyOverlay();
                $("#modal_agregar_seccion").niftyOverlay();
                $("#modal_modificar_seccion").niftyOverlay();
                $("#modal_modificar_grupo").niftyOverlay();
                $("#modal_integrar").niftyOverlay();

                this.fetchData();
            },
            methods: {
                fetchData: function () {
                    $("#panel_carga").niftyOverlay('show');
                    this.$http.get('/api/departamento/{{$departamento->id}}/carga/create', {
                        semestre: '{{$semestre}}'
                    }).then(function (response) {
                        this.cursos = response.data.cursos;
                        this.docentes = response.data.docentes;
                        $("#panel_carga").niftyOverlay('hide');
                        Vue.nextTick(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    }).catch(function (response) {
                        swal('Error', response.data.msg, 'error');
                        $("#panel_carga").niftyOverlay('hide');
                    });
                },
                agregarSeccion: function (secciones_agregar, curso) {
                    $("#agregar_seccion_modal").modal('show');
                    var secciones = [1, 2, 3, 4, 5, 6, 7, 8, 9];
                    var diferencia = _.map(curso.secciones, function (curso) {
                        return parseInt(curso.Seccion);
                    });
                    this.secciones = _.difference(secciones, diferencia);
                    this.seccion.Seccion = this.secciones[0];
                    this.seccion.Capacidad = 40;
                    this.docentes_agregar = secciones_agregar;
                    this.curso = curso;
                },
                guardarSeccion: function () {
                    $("#modal_agregar_seccion").niftyOverlay('show');
                    this.$http.post('/api/departamento/{{$departamento->id}}/carga', {
                        tipo: 'T',
                        seccion: this.seccion,
                        curso: this.curso,
                        semestre: this.semestre
                    }).then(function (response) {
                        this.docentes_agregar.push(response.data.seccion);
                        $("#agregar_seccion_modal").modal('hide');
                        $("#modal_agregar_seccion").niftyOverlay('hide');
                    }).catch(function (response) {
                        $("#modal_agregar_seccion").niftyOverlay('hide');
                        swal('Error', response.data.mensaje, 'error');
                    });
                },
                modificarSeccion: function (seccion, secciones, curso) {
                    this.$http.get('/api/departamento/{{$departamento->id}}/carga/' + seccion.CursoProgramado + '/edit', {
                        tipo: 'T'
                    }).then(function (response) {
                        this.seccion_modificar = seccion;
                        this.secciones_modificar = secciones;
                        this.curso_seleccionado = curso;
                        this.seccion = response.data.seccion;
                        this.secciones = response.data.secciones;
                        $("#modificar_seccion_modal").modal('show');
                    });
                },
                actualizarSeccion: function (seccion) {
                    $("#modal_modificar_seccion").niftyOverlay('show');

                    this.$http.patch('/api/departamento/{{$departamento->id}}/carga/' + seccion.CursoProgramado, {
                        tipo: 'T',
                        seccion: this.seccion,
                        curso: this.curso,
                        semestre: this.semestre
                    }).then(function (response) {
                        this.seccion_modificar.nombre_docente = response.data.seccion.nombre_docente;
                        this.seccion_modificar.Capacidad = response.data.seccion.Capacidad;
                        this.seccion_modificar.Trabajador = response.data.seccion.Trabajador;
                        this.seccion_modificar.TrabajadorTeoria = response.data.seccion.TrabajadorTeoria;
                        this.seccion_modificar.Seccion = response.data.seccion.Seccion;
                        $("#modificar_seccion_modal").modal('hide');
                        $("#modal_modificar_seccion").niftyOverlay('hide');
                    }).catch(function (response) {
                        $("#modal_modificar_seccion").niftyOverlay('hide');
                        swal('Error', response.data.mensaje, 'error');
                    });
                },
                eliminarSeccion: function (seccion) {
                    $("#modal_modificar_seccion").niftyOverlay('show');
                    this.$http.delete('/api/departamento/{{$departamento->id}}/carga/' + seccion.CursoProgramado, {
                        tipo: 'T'
                    }).then(function (response) {
                        this.secciones_modificar.$remove(this.seccion_modificar);
                        $("#modificar_seccion_modal").modal('hide');
                        $("#modal_modificar_seccion").niftyOverlay('hide');
                        swal('Completado', response.data.msg, 'success');
                    }).catch(function (response) {
                        $("#modal_modificar_seccion").niftyOverlay('hide');
                        swal('Error', response.data.mensaje, 'error');
                    });
                }, eliminarGrupo: function (grupo) {

                    $("#modal_modificar_grupo").niftyOverlay('show');
                    this.$http.delete('/api/departamento/{{$departamento->id}}/carga/' + grupo.CursoProgramadoGrupo, {
                        tipo: 'P'
                    }).then(function (response) {
                        this.grupos_modificar.$remove(this.grupo_modificar);
                        $("#modificar_grupo_modal").modal('hide');
                        $("#modal_modificar_grupo").niftyOverlay('hide');
                        swal('Completado', response.data.msg, 'success');
                    }).catch(function (response) {
                        $("#modal_modificar_grupo").niftyOverlay('hide');
                        swal('Error', response.data.mensaje, 'error');
                    });
                },
                agregarGrupo: function (seccion, curso) {
                    $("#agregar_grupo_modal").modal('show');
                    this.docentes_agregar_grupo = seccion.grupos;

                    var grupos = [1, 2, 3, 4, 5, 6, 7, 8, 9];
                    var diferencia = _.map(seccion.grupos, function (curso) {
                        return parseInt(curso.Grupo);
                    });
                    this.grupos = _.difference(grupos, diferencia);
                    this.grupo.Grupo = this.grupos[0];
                    this.grupo.Seccion = seccion.Seccion;
                    this.grupo.Capacidad = 40;

                    this.curso = curso;
                },
                guardarGrupo: function () {
                    $("#modal_agregar_grupo").niftyOverlay('show');
                    this.$http.post('/api/departamento/{{$departamento->id}}/carga', {
                        tipo: 'P',
                        seccion: this.grupo,
                        curso: this.curso,
                        semestre: this.semestre
                    }).then(function (response) {
                        this.docentes_agregar_grupo.push(response.data.grupo);
                        $("#agregar_grupo_modal").modal('hide');
                        $("#modal_agregar_grupo").niftyOverlay('hide');
                    }).catch(function (response) {
                        $("#modal_agregar_grupo").niftyOverlay('hide');
                        swal('Error', 'No se pudo guardar', 'error');
                    });
                },
                modificarGrupo: function (grupo, grupos) {
                    this.$http.get('/api/departamento/{{$departamento->id}}/carga/' + grupo.CursoProgramadoGrupo + '/edit', {
                        tipo: 'P'
                    }).then(function (response) {
                        this.grupo_modificar = grupo;
                        this.grupos_modificar = grupos;

                        this.grupo = response.data.grupo;
                        this.grupos = response.data.grupos;
                        $("#modificar_grupo_modal").modal('show');
                    });
                },
                actualizarGrupo: function (grupo) {
                    $("#modal_modificar_grupo").niftyOverlay('show');

                    this.$http.patch('/api/departamento/{{$departamento->id}}/carga/' + grupo.CursoProgramadoGrupo, {
                        tipo: 'P',
                        grupo: this.grupo,
                        curso: this.curso,
                        semestre: this.semestre
                    }).then(function (response) {
                        this.grupo_modificar.Capacidad = response.data.grupo.Capacidad;
                        this.grupo_modificar.Trabajador = response.data.grupo.Trabajador;
                        this.grupo_modificar.Grupo = response.data.grupo.Grupo;
                        this.grupo_modificar.Nombredocente = response.data.grupo.Nombredocente;
                        $("#modificar_grupo_modal").modal('hide');
                        $("#modal_modificar_grupo").niftyOverlay('hide');
                    }).catch(function (response) {
                        $("#modal_modificar_grupo").niftyOverlay('hide');
                        swal('Error', response.data.mensaje, 'error');
                    });
                }, integrarSeccion: function (seccion, curso, mostrar) {
                    this.$http.get('/api/departamento/{{$departamento->id}}/integrados/' + seccion.CursoProgramado, {
                        tipo: 'T'
                    }).then(function (response) {
                        this.seccion = seccion;
                        this.curso_seleccionado = curso;
                        this.integrados.cursos = response.data.integrados;
                        this.integrados.total_padre = response.data.total_padre;
                        if (mostrar) {
                            $("#modal_integrar_seccion").modal('show');
                        }
                    });
                },
                seleccionarEscuelaIntegrar: function (seccion) {
                    $("#modal_integrar").niftyOverlay('show');
                    this.$http.get('/api/departamento/{{$departamento->id}}/integrados/' + seccion.CursoProgramado + '/edit', {
                        escuela: this.escuela_integrar
                    }).then(function (response) {
                        $("#modal_integrar").niftyOverlay('hide');
                        this.integrados.disponibles = response.data.para_integrar;
                    }).catch(function (response) {
                        $("#modal_integrar").niftyOverlay('hide');
                        swal('Error', 'Compruebe su conexión a internet', 'error');
                    });
                },
                obtenerLongitud: function (curso) {
                    var cont = 0;

                    for (var i in curso.secciones) {
                        var seccion = curso.secciones[i];
                        for (var j in seccion.grupos) {
                            cont++;
                        }
                    }

                    return cont == 0 ? 1 : cont;
                },
                agregarIntegracion: function (curso, seccion) {
                    var self = this;
                    $("#modal_integrar").niftyOverlay('show');
                    this.$http.post('/api/departamento/{{$departamento->id}}/integrados/', {
                        curso: curso,
                        seccion: seccion
                    }).then(function (response) {
                        $("#modal_integrar").niftyOverlay('hide');
                        Vue.nextTick(function () {
                            self.integrarSeccion(seccion, curso, false);
                            self.seleccionarEscuelaIntegrar(seccion);
                        });
                        if (response.data.mensaje) {
                            self.notify('info', '', response.data.mensaje);
                        }
                    }).catch(function (response) {
                        $("#modal_integrar").niftyOverlay('hide');
                        swal('Error', 'Compruebe su conexión a internet', 'error');
                    });
                },
                eliminarIntegracion: function (curso, seccion) {
                    var self = this;
                    $("#modal_integrar").niftyOverlay('show');
                    this.$http.delete('/api/departamento/{{$departamento->id}}/integrados/' + curso.cursointegrado, {}).then(function (response) {
                        $("#modal_integrar").niftyOverlay('hide');
                        Vue.nextTick(function () {
                            self.integrarSeccion(seccion, curso, false);
                            self.seleccionarEscuelaIntegrar(seccion);
                        });
                        if (response.data.mensaje) {
                            self.notify('info', '', response.data.mensaje);
                        }
                    }).catch(function (response) {
                        $("#modal_integrar").niftyOverlay('hide');
                        swal('Error', 'Compruebe su conexión a internet', 'error');
                    });
                },
                convertirEntero: function (numero) {
                    return parseInt(numero);
                }
            },
            computed: {
                totalHorasIntegradas: function () {
                    return 0;
                    /*if(this.integrados.cursos.length <= 0){
                     return 0;
                     }
                     var c = parseInt(this.integrados.total_padre);
                     for (var i = 0; i<=this.integrados.cursos.length; i++){
                     c = c + parseInt(this.integrados.cursos[i].totalhijo?this.integrados.cursos[i].totalhijo:0);
                     }
                     return c;*/
                },
                ruta_imprimir: function () {
                    var ruta = $("#route-imprimir").val();
                    if (this.cursos_con_carga) {
                        ruta = ruta + "&con_alumnos=1";
                    }
                    ruta = ruta + "&escuela_id=" + this.escuela;
                    return ruta;
                },
                cursos_criticos: function () {
                    return _.filter(this.cursos, function (curso) {
                        return curso.critico;
                    });
                },
                cursos_no_criticos: function () {
                    return _.filter(this.cursos, function (curso) {
                        return !curso.critico;
                    });
                },
                cursos_pares: function () {
                    return _.filter(this.cursos, function (curso) {
                        return parseInt(curso.Valor) % 2 === 0 || curso.Valor > 8;
                    });
                },
                cursos_impares: function () {
                    return _.filter(this.cursos, function (curso) {
                        return parseInt(curso.Valor) % 2 !== 0 && curso.Valor <= 8;
                    });
                },
                cursos_impares_programados: function () {
                    return _.filter(this.cursos_impares, function (curso) {
                        return curso.pre_matriculados + curso.ingresantes <= curso.secciones.length * 40
                    });
                },
                suficientes_cursos_impares_programados: function () {
                    return 100 * this.cursos_impares_programados.length / this.cursos_impares.length > this.porcentaje_dictable;
                },
                cursos_pares_programados: function () {
                    return _.filter(this.cursos_pares, function (curso) {
                        return curso.pre_matriculados + curso.ingresantes <= curso.secciones.length * 40
                    });
                },
                suficientes_cursos_pares_programados: function () {
                    return (100 * this.cursos_pares_programados.length / this.cursos_pares.length) > this.porcentaje_dictable;
                }
            },
            watch: {
                cursos: {
                    handler: function () {
                        Vue.nextTick(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    },
                    deep: true
                }
            }
        });
    </script>
@endsection

