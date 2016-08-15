@extends('layout.principal')
@section('pagetitle', 'Malla Curricular')

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <input type="hidden" id="cursos" value="{{$cursos}}">
        <input type="hidden" id="ciclos" value="{{$ciclos}}">

        <div class="panel-heading">
            <h3 class="panel-title">
                Adecuación del Plan Curricular
            </h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="form-group">
                    <select v-model="ciclo" class="form-control">
                        <option :value="ciclo.Valor" v-for="ciclo in ciclos">@{{ ciclo.Ciclo }}</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="row">
                    <h4>Datos generales</h4>
                </div>
                <div class="row">
                    <div class="col-md-4">

                    </div>
                </div>
                <table class="table table-bordered table-condensed">
                    <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Ciclo</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="curso in cursos | filterBy ciclo in 'ciclo'">
                        <td>@{{ curso.Nombre }}</td>
                        <td>@{{ curso.valor }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/bootbox.js')}}"></script>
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
                var ciclos = $("#ciclos");

                this.ciclos = JSON.parse(ciclos.val());
                this.cursos = JSON.parse(cursos.val());

                ciclos.remove();
                cursos.remove();
            }

        });
    </script>
@endsection