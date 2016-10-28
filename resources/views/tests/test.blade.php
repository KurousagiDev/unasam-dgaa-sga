@extends('layout.principal')
@section('pagetitle', 'Test')

{{--Content--}}
@section('content')

    <div class="row">
        <div class="panel panel-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Test</h3>
                <input type="hidden" id="alumnos" value="">
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="codigo" class="control-label">Codigo</label>
                            <input type="text" class="form-control" id="codigo" name="codigo" v-model="alumno.alumno"
                                   placeholder="Codigo">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="alumno" class="control-label">Alumno</label>
                            <input type="text" class="form-control" id="alumno" name="alumno"
                                   v-model="alumno.NombreCompleto" placeholder="Alumno">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary" v-on:click="pushAlumno()">Añadir</button>
                    </div>
                </div>
                <hr>
                <!--table class="table table-hover table-condensed" id="table">
                    <thead>
                    <tr>
                        <th>N°</th>
                        <th>Código</th>
                        <th>Alumno</th>
                        <th>Escuela</th>
                        <th>Curricula</th>
                        <th>Sexo</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="(key,alumno) in alumnos">
                        <td>@{{key + 1}}</td>
                        <td>@{{alumno.alumno}}</td>
                        <td>@{{alumno.NombreCompleto}}</td>
                        <td>@{{alumno.escuela.nombre}}</td>
                        <td>@{{alumno.Curricula}}</td>
                        <td>@{{alumno.Varon?'M':'F'}}</td>
                    </tr>
                    </tbody>
                </table-->
                <hr>
                <datatable :table-data="alumnos"></datatable>
            </div>
        </div>
    </div>
    {{--
      @foreach($alumnos as $key=>$alumno)
                        <tr>
                            <td>{{$key + 1}}</td>
                            <td>{{$alumno->alumno}}</td>
                            <td>{{$alumno->NombreCompleto}}</td>
                            <td>{{$alumno->escuela->nombre}}</td>
                            <td>{{$alumno->Curricula}}</td>
                            <td>{{$alumno->Varon?'M':'F'}}</td>
                        </tr>
                    @endforeach
    --}}
@endsection
{{--Custom Imports--}}
@section('css')

@endsection
@section('js')
    <script>
        Vue.component('datatable', {
            props: ['tableData'],
            template: '<table id="table-id" class="table table-hover table-condensed"></table>',
            data: function () {
                return {
                    rows: [],
                    headers: [
                        {title: 'Código', data: 'alumno'},
                        {title: 'Alumno', data: 'NombreCompleto'}
                    ],
                    dtHandle: null
                }
            },
            watch: {
                tableData: function (val, oldVal) {
                    let vm = this;
                    vm.rows = [];
                    val.forEach(function (item) {
                        let row = [];
                        for (var property in item) {
                            if (item.hasOwnProperty(property)) {
                                //console.log(property);
                                row[property] = item[property]
                            }
                        }
                        vm.rows.push(row);
                    });

                    // This is where the "magic" happens...
                    vm.dtHandle.clear();
                    vm.dtHandle.rows.add(vm.rows);
                    vm.dtHandle.draw();
                }
            },
            ready: function () {
                this.dtHandle = $(this.$el).DataTable({
                    columns: this.headers,
                    data: this.rows
                });

                // Prepend the buttons to the wrapper so they appear above the table:
                this.dtHandle.buttons()
                        .container()
                        .appendTo('#table-id_wrapper');
            }
        });
        new Vue({
            el: "#app",
            data: {
                alumnos: [],
                alumno: {}
            },
            components: ['datatable'],
            ready: function () {
                //     var alumnos = $("#alumnos");
                //     this.alumnos = JSON.parse(alumnos.val());
                //    alumnos.remove();
            },
            created: function () {
                this.$http.get('/api/test').then(function (response) {
                    this.alumnos = response.data;
                    swal('Completado', 'Alumnos cargados', 'success');
                }).catch(function (response) {
                    swal('Error', response.data.message, 'error');
                });
            },
            methods: {
                pushAlumno: function () {
                    this.alumnos.push(this.alumno);
                    this.alumno = {};
                }
            }

        });
    </script>
@endsection