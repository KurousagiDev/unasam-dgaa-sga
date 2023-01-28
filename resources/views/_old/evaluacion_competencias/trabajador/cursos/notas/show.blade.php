@extends('layouts.evaluacion_competencias.app')
@section('pagetitle', $curso->datoscurso->Nombre . ' - Ingreso de notas')

{{--Cabecera--}}
@section('title')
    <div class="row">
        <div class="col-md-8">
            <h1 class="page-header text-overflow">Registro de notas</h1>
        </div>
        <div class="col-md-4 text-right">
            <!--button class="btn btn-info" onclick="$('#form-1').submit()">Guardar notas</button-->
        </div>
    </div>
@endsection
@section('breadcrumb')
    <li>{{$curso->trabajadorteoria->NombreCompleto}}</li>
    <li>{{$curso->datoscurso->Nombre}}</li>
    <li class="active">Seccion: {{$curso->Seccion}}</li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Curso: {{$curso->datoscurso->Nombre}}
                <small>Escuela: {{$curso->datoscurso->escuela->nombre}}</small>
            </h3>
        </div>
        <div class="panel-body">
            <form id="form-1" method="POST"
                  action="{{route('evaluacion_competencias.trabajador.notas.update', [$trabajador->Trabajador, $curso->CursoProgramado])}}">
                {{csrf_field()}}
                {{method_field('PATCH')}}
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-condensed table-bordered table-small">
                            <thead>
                            <tr>
                                <th rowspan="2">Código</th>
                                <th rowspan="2">Alumno</th>
                                @foreach($indicadores as $key=>$indicador)
                                    <th colspan="{{count($indicador)}}">
                                        Unidad didáctica {{$key+1}}
                                        <ui-tooltip>
                                            {{$indicador->first()->nombre_capacidad}}
                                        </ui-tooltip>
                                    </th>
                                @endforeach
                            </tr>
                            <tr>
                                @foreach($indicadores as $grupo)
                                    @foreach($grupo as $i)
                                        <th>Indicador {{$i->numero}}
                                            <ui-tooltip>
                                                {{$i->nombre}}
                                            </ui-tooltip>
                                        </th>
                                    @endforeach
                                @endforeach
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($alumnos as $alumno)
                                <tr>
                                    <td>{{$alumno->codigo}}</td>
                                    <td>{{$alumno->alumno}}</td>
                                    @foreach($indicadores as $grupo)
                                        @foreach($grupo as $i)
                                            <td class="text-center">
                                                @if($notas->whereLoose('indicador_id', $i->id)->whereLoose('alumno_id', $alumno->id)->first())
                                                    <div class="label label-{{$notas->whereLoose('indicador_id', $i->id)->whereLoose('alumno_id', $alumno->id)->first()->color}}">
                                                        {{$notas->whereLoose('indicador_id', $i->id)->whereLoose('alumno_id', $alumno->id)->first()->nombre}}
                                                        <ui-tooltip>
                                                            {{$notas->whereLoose('indicador_id', $i->id)->whereLoose('alumno_id', $alumno->id)->first()->valor}}
                                                        </ui-tooltip>
                                                    </div>
                                                @else
                                                    <div class="label label-default">No ingresado</div>
                                                @endif
                                            </td>
                                        @endforeach
                                    @endforeach
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            /* display: none; <- Crashes Chrome on hover */
            -webkit-appearance: none;
            margin: 0; /* <-- Apparently some margin are still there even though it's hidden */
        }

        table {
            color: #131014 !important;
        }

        th {
            vertical-align: middle !important;
            text-align: center !important;
        }

        tr, td, th, table {
            border-color: #251f27 !important;
        }
    </style>
@endsection
@section('js')
    <script>

        new Vue({
            el: '#app',
            data: {
                variables: [],
                //  alumnos: [],
                notas: [],
                criterio: 'nombre_alumno'
            },
            created: function () {
                this.variables = JSON.parse($('#variables').val());
                //    this.alumnos = JSON.parse($('#alumnos').val());
                this.notas = JSON.parse($('#notas').val());

                $('#variables').remove();
                $('#notas').remove();
                $('#submitButton').niftyOverlay();
                $("#evaluacion_competencias_cursos_notas").addClass('active-sub active')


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
                fechaPasada: function (variable) {
                    var current_date = new Date();
                    var date = Date.parse(variable.modificable_hasta);
                    //console.log(date < current_date || variable.modificable == 0);
                    return (date < current_date && variable.modificable == 0);

                },
                getPromedioFinal: function (nota) {
                    var variables = nota.variables;
                    for (var i in nota.variables) {
                        // console.log(promedioVariable(variables[i].detalles));
                        if (variables[i].tipo == 1) {
                        } else {
                            variables[i].valor = this.promedioVariable(variables[i].detalles);
                        }
                    }
                    return this.promedioVariable(nota.variables);
                },
                setCriterioOrden: function (criterio) {
                    this.criterio = criterio;
                },
                submit: function () {
                    $('#submitButton').niftyOverlay('show');
                },
                reset: function () {
                    $('#submitButton').niftyOverlay('hide');
                },
                error: function () {
                    $('#submitButton').niftyOverlay('hide');
                },
                saveNotas: function () {
                    $('#submitButton').niftyOverlay('show');

                    this.$http.put($("#form_notas").attr('action'), this.$data)
                        .then(function () {
                            swal('Correcto', 'Notas guardadas', 'success');
                            $('#submitButton').niftyOverlay('hide');
                        })
                        .catch(function () {
                            $('#submitButton').niftyOverlay('hide');
                            swal('Error', 'No se pudo guardar', 'error')
                        });
                },
                revisarValor: function (detalle) {
                    if (detalle.valor > 20 || detalle.valor < 0) {
                        detalle.valor = '';
                    }
                }
            }
        });
    </script>
@endsection