@extends('layout.principal')

@section('content')
    <div class="row" id="app">
        <div class="col-md-6">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Registrar Tema de Sesión de Clases</h3>
                </div>
                <div class="panel-body">
                    <div class="form-inline">
                        <div class="form-group">
                            <label for="demo-inline-inputmail" class="sr-only">Ingrese tema lectiva</label>
                            <input type="text" v-model='tema' placeholder="Ingresa tema lectiva"
                                   class="form-control col-sm-9" required="">
                        </div>
                        <button class="btn btn-primary" type="submit"
                                v-on:click="registrarTema('{{$trabajador->Trabajador}}','{{$tipo_hora}}')">
                            Registrar
                        </button>
                        <br>

                        <div v-show="mensaje"><label style="color: red; font-family: cursive;">Debes ingresar el
                                tema</label></div>
                    </div>
                    <!--===================================================-->
                    <!-- End Inline Form  -->

                </div>
            </div>
        </div>
        <!--Sort & Format Column-->
        <!--===================================================-->
        <div ng-show="list" class="col-md-6">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">ASISTENCIA</h3>
                </div>
                <div class="panel-body">Buscar: <input type="text" ng-model="filtro"></div>
                <div class="panel-body table-responsive">
                    <table class="table table-condensed table-striped">
                        <thead>
                        <tr>
                            <th>CODIGO</th>
                            <th>ESTUDIANTE</th>
                            <th>ASISTIO</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for='a in alumnos'>
                            <th data-sortable="true" data-formatter="invoiceFormatter">@{{a.cod}}</th>
                            <th data-sortable="true" data-formatter="invoiceFormatter">@{{a.est}}</th>
                            <th data-sortable="true" data-formatter="invoiceFormatter" v-if="a.status == 1">
                                <button data-original-title="Asistió" data-toggle="tooltip"
                                        class="add-tooltip btn btn-info btn-icon btn-circle"
                                        v-on:click="change(a.id,'0','{{$trabajador->Trabajador}}')"><i
                                            class="demo-pli-checked-user icon-lg"></i></button>
                            </th>
                            <th data-sortable="true" data-formatter="invoiceFormatter" v-if="a.status == 0">
                                <button data-original-title="No Asistió" data-toggle="tooltip"
                                        class="add-tooltip btn btn-danger btn-icon btn-circle"
                                        v-on:-click="change(a.id,'1','{{$trabajador->Trabajador}}')"><i
                                            class="demo-pli-remove-user icon-lg"></i></button>
                            </th>
                        </tr>
                        </tbody>
                    </table>
                    <!--button data-target="#validate" data-toggle="modal"  class="btn btn-warning">Validar Delegado</button-->
                </div>
                <div class="panel-body demo-nifty-btn">
                    <a class="btn btn-lg btn-default btn-hover-primary" href="logout">Cerrar Asistencia</a>
                </div>
            </div>
        </div>
    </div>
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
                mensaje: false
            },
            ready: function () {
            },
            methods: {
                registrarTema: function (trab_id, tipohora) {

                    if (this.tema.length == 0) {
                        this.mensaje = true;
                        return;
                    }
                    this.listarAlumnos(trab_id, tipohora);
                    /*
                     this.$http.post({
                     method: 'POST',
                     url: 'topic',
                     data: {
                     'trab_id': trab_id,
                     'tema': $scope.name
                     }
                     }).success(function (data, status, headers, config) {
                     $scope.listar(trab_id, tipohora);
                     $scope.list = true;
                     $scope.theme = false;
                     $scope.mensaje = false;
                     });
                     */
                },
                listarAlumnos: function (trabajador, tipohora) {
                    this.$http.get('/asistencia/curso/' + trabajador + '/edit', {
                        tipohora: tipohora
                    }).success(function (data) {
                        this.alumnos = data;
                        setTimeout(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                        }, 10);
                    })
                }
            }
        })
    </script>
@endsection