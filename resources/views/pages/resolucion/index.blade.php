@extends('layout.principal')
@section('pagetitle', 'Proyeccion de Matricula')

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Registro de resoluciones
            </h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="row">
                    <h4>Datos</h4>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="motivo" class="control-label">Motivo</label>
                            <input type="text" class="form-control" id="motivo" name="motivo" v-model="motivo"
                                   placeholder="Motivo">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="numero_resolucion" class="control-label">Numero de resolucion</label>
                            <input type="text" class="form-control" id="numero_resolucion" name="numero_resolucion"
                                   v-model="numero_resolucion" placeholder="Numero de resolucion">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="fecha_resolucion" class="control-label">Fecha resolucion</label>
                            <input type="text" class="form-control" id="fecha_resolucion" name="fecha_resolucion"
                                   v-model="fecha_resolucion" placeholder="Fecha resolucion">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="motivo" class="control-label">Motivo</label>

                        <select name="motivo" id="motivo" class="form-control">
                            <option value="reincorporacion">Reincorporación</option>
                            <option value="reserva">Reserva</option>
                            <option value="reincorporacion">Reincorporación</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label for="involucrados" class="control-label">Involucrados</label>
                        <textarea name="involucrados" class="form-control" id="involucrados" cols="30"
                                  rows="10"></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group">
                        <button class="btn btn-default btn-hover-purple btn-lg btn-labeled fa fa-save"
                                v-on:click="">
                            Guardar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">
    <link rel="stylesheet" href="{{asset('css/plugins/datatables.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/bootbox.js')}}"></script>
    <script src="{{asset('js/plugins/datatables.js')}}"></script>

    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: [],
                ciclos: [],
                ciclo: 1
            },
            ready: function () {
                var cursos = $("#cursos");

                this.cursos = JSON.parse(cursos.val());

                cursos.remove();

                Vue.nextTick(function () {
                    $("#table_proyeccion").DataTable();
                });
            },
            methods: {
                guardarProyeccion: function () {
                    this.$http.post('', {
                        cursos: this.cursos
                    });
                }
            }

        });
    </script>
@endsection