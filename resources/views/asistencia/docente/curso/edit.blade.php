@extends('layout.principal')

@section('content')
    <div class="row" id="app">
        <div class="col-md-6" v-if="alumnos.length <= 0">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Registrar Tema de Sesión de Clases</h3>
                </div>
                <div class="panel-body">
                    <div class="form-inline">
                        <div class="form-group" :class="{'has-error' : tema.length <= 0 && tema_modificado}">
                            <label for="demo-inline-inputmail" class="sr-only">Ingrese tema lectiva</label>
                            <input type="text" v-model='tema' placeholder="Ingresa tema lectiva"
                                   class="form-control col-sm-9" required="">
                        </div>
                        <button class="btn btn-primary" type="submit"
                                v-on:click="registrarTema('{{$trabajador->Trabajador}}','{{$tipo_hora}}', {{$clase_id}})">
                            Registrar
                        </button>
                        <br>

                        <span v-show="tema.length <= 0 && tema_modificado" class="text-danger">Debes ingresar el
                                tema</span>
                    </div>
                    <!--===================================================-->
                    <!-- End Inline Form  -->

                </div>
            </div>
        </div>
        <!--Sort & Format Column-->
        <!--===================================================-->
        <div v-if="alumnos.length > 0" class="col-md-6">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">ASISTENCIA</h3>
                </div>
                <div class="panel-body">Buscar: <input type="text"></div>
                <div class="panel-body table-responsive">
                    <table class="table table-condensed table-striped" style="font-size: 11px">
                        <thead>
                        <tr>
                            <th></th>
                            <th>CODIGO</th>
                            <th>ESTUDIANTE</th>
                            <th>ASISTIÓ</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for='(index, a) in alumnos'>
                            <td>@{{ index + 1 }}</td>
                            <td>@{{a.cod}}</td>
                            <td>@{{a.est}}</td>
                            <td>
                                <button data-original-title="Asistió" data-toggle="tooltip"
                                        class="add-tooltip btn btn-info btn-icon btn-circle btn-xs"
                                        v-on:click="cambiarAsistencia(a)"
                                        v-if="a.estado">
                                    <i class="pli-checked-user icon-lg"></i></button>
                                <button data-original-title="No Asistió" data-toggle="tooltip"
                                        class="add-tooltip btn btn-danger btn-icon btn-circle btn-xs"
                                        v-on:click="cambiarAsistencia(a)"
                                        v-else>
                                    <i class="pli-remove-user icon-lg"></i></button>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="panel-body demo-nifty-btn">
                    <a class="btn btn-lg btn-default btn-hover-primary" href="logout">Cerrar Asistencia</a>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                tema: '',
                alumnos: [],
                cursos: [],
                list: false,
                theme: true,
                tema_modificado: false
            },
            ready: function () {
            },
            methods: {
                registrarTema: function (trab_id, tipohora, curso_programado) {
                    this.tema_modificado = true;
                    if (this.tema.length == 0) {
                        this.mensaje = true;
                        return;
                    }
                    this.listarAlumnos(trab_id, tipohora, curso_programado);
                    /*
                     this.$http.post({
                     method: 'POST',
                     url: 'topic',
                     data: {
                     'trab_id': trab_id,
                     'tema': $scope.name
                     }
                     }).then(function (data, status, headers, config) {
                     $scope.listar(trab_id, tipohora);
                     $scope.list = true;
                     $scope.theme = false;
                     $scope.mensaje = false;
                     });
                     */
                },
                listarAlumnos: function (trabajador, tipohora, curso_programado) {
                    this.$http.get('/asistencia/curso/' + trabajador + '/edit', {
                        tipohora: tipohora,
                        curso_programado: curso_programado
                    }).then(function (response) {
                        this.alumnos = response.data.alumnos;
                        setTimeout(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                        }, 10);
                    })
                },
                cambiarAsistencia: function (a) {
                    this.$http.put('/asistencia/asistencia/' + a.id, {
                        estado: !a.estado
                    }).then(function (data) {
                        a.estado = !a.estado
                    });
                }
            }
        })
    </script>
@endsection