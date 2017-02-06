@extends('layout.principal')
@section('pagetitle', 'Formulas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Registrar variables sustituibles
        <small>Variables que pueden ser cambiadas en el examen sustitutorio</small>
    </h1>
@endsection
{{--Content--}}
@section('content')
    <div class="col-md-8 col-md-offset-2">
        <div class="panel panel-bordered-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">
                    Variables
                </h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <p class="text-danger">El sistema no pudo identificar sus variables designadas para el examen
                        parcial o el examen
                        final</p>

                    <p>Por favor seleccione de la siguiente lista las variables que corresponden a su <b>EXAMEN PARCIAL
                            O EXAMEN FINAL</b>
                    </p>
                </div>
                <hr>
                <div class="row">

                    <input type="hidden" id="variables" value="{{$variables}}">
                    <table class="table table-condensed">
                        <thead>
                        <tr>
                            <th>Variable</th>
                            <th>Descripción</th>
                            <th>Peso</th>
                            <th>Es sustituible?</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="variable in variables">
                            <td>@{{ variable.variable }}</td>
                            <td>@{{ variable.descripcion }}</td>
                            <td>@{{ variable.peso }}</td>
                            <td>
                                <span class="label label-success" @click.prevent="toggleSustituible(variable)"
                                      v-if="variable.sustituible" style="cursor: pointer">Sustituible</span>
                                <span class="label label-danger" @click.prevent="toggleSustituible(variable)"
                                      v-else style="cursor: pointer">No sustituible</span>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <a href="/sustitutorio/{{$curso->CursoProgramado}}/edit" class="btn btn-primary">Volver a mis
                            sustitutorios</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">

@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/bootstrap-datepicker.js')}}"></script>
    <script src="{{asset('js/plugins/bootbox.js')}}"></script>
    <script>
        var variables = [
            {variable: 'EP', descripcion: 'Examen parcial', peso: 2, detalles: []},
            {variable: 'EF', descripcion: 'Examen final', peso: 2, detalles: []},
            {variable: 'PP', descripcion: 'Promedio de prácticas', peso: 1, detalles: []},
            {variable: 'PT', descripcion: 'Promedio de trabajos', peso: 1, detalles: []}
        ];

    </script>
    <script>
        new Vue({
            el: '#app',
            data: {
                variables: ''
            },
            ready: function () {
                this.variables = JSON.parse($('#variables').val());
            },
            methods: {
                toggleSustituible: function (variable) {
                    this.$http.patch('/variables/' + variable.id, {
                        sustituible: !variable.sustituible
                    }).then(function (response) {
                        variable.sustituible = !variable.sustituible;
                        //swal('Completado', 'Variable seleccionada', 'success');
                    }).catch(function () {
                        swal('Error', 'No se pudo cambiar', 'error');
                    })
                }
            }
        });
    </script>
@endsection