@extends('layout.principal')
@section('pagetitle', $curso->datoscurso->Nombre . ' - Ingreso de notas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Ingreso de notas</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                {{$curso->datoscurso->Nombre}}
            </h3>
        </div>
        <div class="panel-body">
            <form action="{{route('nota.store')}}" method="POST" v-ajax complete="Completado">
                {{var_dump($variables)}}
                {{var_dump($alumnos)}}
                {{var_dump($notas)}}
                <input type="hidden" id="variables" value="{{$variables}}">
                <input type="hidden" id="alumnos" value="{{$alumnos}}">
                <input type="hidden" id="notas" value="{{$notas}}">
                <table class="table table-bordered table-hover">
                    <thead>
                    <tr class="text-bold">
                        <td width="25%">Alumno</td>
                        <template v-for="variable in variables">
                            <td v-for="detalle in variable.detalles">@{{detalle.variable}}</td>
                            <td>@{{variable.descripcion}}</td>
                        </template>
                        <td>Promedio final</td>
                    </tr>
                    </thead>
                    <tbody>
                    <template v-for="nota in notas">
                        <tr :class="{'success': getPromedioFinal(nota)>=10.5}">
                            <td>@{{ nota.nombre_alumno }}</td>
                            <template v-for="variable in nota.variables">
                                <td v-for="detalle in variable.detalles" width="8%">
                                    <div class="form-group mar-no" v-if="detalle.tipo == 1">
                                        <input type="number" class="form-control" v-model="detalle.valor" value="0"
                                               :placeholder="detalle.descripcion" min="0" max="20" required>
                                    </div>
                                </td>
                                <td class="bg-gray">
                                    <div class="form-group  mar-no" v-if="variable.tipo == 1">
                                        <input type="number" class="form-control" v-model="variable.valor" value="0"
                                               :placeholder="variable.descripcion" min="0" max="20" required>
                                    </div>
                                    <p v-else class="text-right text-bold">
                                        @{{ promedioVariable(variable.detalles).toFixed(2) }}
                                    </p>
                                </td>
                            </template>
                            <td class="bg-gray-dark">
                                <p class="text-right text-bold"> @{{ getPromedioFinal(nota).toFixed(2) }}
                                    | @{{ Math.round(getPromedioFinal(nota).toFixed(2)) }}</p>
                            </td>
                        </tr>
                    </template>
                    </tbody>
                </table>
                <button type="submit" id="submitButton" class="btn btn-primary btn-labeled fa fa-save"
                        data-target="#app">Guardar
                </button>
            </form>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                variables: [],
                alumnos: [],
                notas: []
            },
            ready: function () {
                this.variables = JSON.parse($('#variables').val());
                this.alumnos = JSON.parse($('#alumnos').val());
                this.notas = JSON.parse($('#notas').val());
                $('#submitButton').niftyOverlay();
            },
            methods: {
                promedioVariable: function (variable) {
                    var peso = 0;
                    var valor = 0;
                    for (var i in variable) {
                        peso = parseFloat(variable[i].peso) + peso;
                        valor = valor + (variable[i].peso * variable[i].valor)
                    }
                    return valor / peso;
                },
                getPromedioFinal: function (nota) {
                    var variables = nota.variables;
                    for (var i in nota.variables) {
                        // console.log(promedioVariable(variables[i].detalles));
                        if (variables[i].tipo == 1) {
                        }
                        else {
                            variables[i].valor = this.promedioVariable(variables[i].detalles);
                        }
                    }
                    return this.promedioVariable(nota.variables);
                },
                submit: function () {
                    $('#submitButton').niftyOverlay('show');
                },
                reset: function () {
                    $('#submitButton').niftyOverlay('hide');
                },
                error: function () {
                    $('#submitButton').niftyOverlay('hide');
                }
            }

        });
    </script>
@endsection