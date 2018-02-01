@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Matrícula')

@section('title')
    <h1 class="page-header text-overflow">Matrícula - {{$semestre}}</h1>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row" id="app">

        <div class="col-md-12">
            <div class="panel panel-{{$alumno->Activo?'bordered-primary':'danger panel-overlay-wrap'}} ">
                @unless ($alumno->Activo)
                    <div class="panel-overlay">
                        <div class="panel-overlay-content pad-all unselectable">
                            <span class="panel-overlay-icon text-dark">
                                <i class="fa fa-remove fa-2x"></i>
                            </span>
                            <h4 class="panel-overlay-title">{{$alumno->razon_desactivado}}</h4>

                            <p>Matrícula Desactivada
                            </p>
                        </div>
                    </div>
                @endunless

                <div class="panel-heading">
                    <h3 class="panel-title">{{$alumno->Activo?'Matrícula - '.$alumno->NombreCompleto:'Matricula Deshabilitada'}}
                        <small>{{$alumno->Activo?'':'El alumno se encuentra inactivo'}}</small>
                    </h3>
                </div>
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            @if($alumno->Activo)
                                <input type="hidden" value="{{$alumno->pago}}" id="validado">
                            @endif
                            <h4>
                                Puede matricularse hasta en 2 cursos.
                            </h4>
                        </div>
                        <div class="row">
                            <div class="col-md-8 col-md-offset-2">
                                <a class="btn btn-primary btn-block"
                                   href="{{route('nivelacion.alumno.matricula.create',$alumno)}}">
                                    <i class="ti-external-link"></i>Ir a la matrícula
                                </a>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Información General</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <p><b>Ciclo del estudiante: </b> {{$cursos->first()?$cursos->first()->cicloreal:'--'}}
                                </p>
                            </div>
                            <div class="col-md-4">
                                <p><b>Inmerso en el artículo 102 de la ley
                                        universitaria: </b> {{$alumno->matricula_condicionada?'Sí':'No'}}</p>
                            </div>
                            <div class="col-md-4">
                                <p><b>Puede llevar hasta el ciclo: </b> {{$ciclo_maximo}}</p>
                            </div>
                        </div>
                        @if($alumno->pago)
                            <div class="alert alert-info" v-else>La matrícula ha sido validada
                            </div>
                        @endif
                        <div class="table-responsive">
                            <div class="col-md-12">
                                <div id="cursos-general" class="tab-pane fade active in">
                                    <h4 class="text-thin">Cursos</h4>
                                    <table id="matricula"
                                           class="table table-bordered table-condensed table-hover"
                                           style="width: 100%; font-size: 11px">
                                        <thead>
                                        <tr>
                                            <th>Estado</th>
                                            <th>Curso</th>
                                            <th>Ciclo</th>
                                            <th class="hidden-xs">Créd.</th>
                                            <th class="hidden-xs">Tipo</th>
                                            <th class="hidden-xs">Vez</th>
                                            {{--}}   <th class="hidden-xs">Grupos</th>--}}
                                            <th>Disponible</th>
                                            <th>Razón</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($cursos->sortBy('ciclo') as $curso)
                                            <tr>
                                                <td>
                                                    @if($curso->estoyMatriculado)
                                                        <span class="label label-success">Matriculado</span>
                                                    @endif
                                                </td>
                                                <td>{{ $curso->nombre }}</td>
                                                <td class="text-center">{{ $curso->ciclito }}</td>
                                                <td class="text-center">{{ $curso->numerocreditos }}</td>
                                                <td class="text-center">{{ $curso->tipocurso }}</td>
                                                <td class="text-center">{{ $curso->veces }}</td>
                                                <td class="text-center">
                                                    @if(($curso->cicloreal <= $ciclo_maximo + 1) && (($alumno->matricula_condicionada && $curso->veces >= 3 ) || !$alumno->matricula_condicionada))
                                                        <span class="label label-success">Sí</span>
                                                    @else
                                                        <span class="label label-danger">No</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($curso->cicloreal <= $ciclo_maximo + 1)

                                                    @else
                                                        Si se matricula a este curso, existe la posibilidad de que
                                                        termine su carrera en menos de 5 años <br>
                                                    @endif
                                                    @if( ($alumno->matricula_condicionada && $curso->veces < 3 ))
                                                        Un estudiante inmerso en el artículo 102 de la ley universitaria
                                                        solo puede matricularse a los cursos que haya desaprobado por 3
                                                        o más veces.
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

{{--Custom Imports--}}
@section('css')
    <link href='{{elixir('css/plugins/datatables.css')}}' rel="stylesheet">
@endsection
@section('js')
    <script src='{{asset('js/plugins/lodash.js')}}'></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: [],
                validado: false,
                creditos_maximos: '{{$creditos_posibles}}'
            },
            ready: function () {
                var cursos = $("#cursos");
                this.cursos = JSON.parse(cursos.val());

                this.validado = $("#validado").val() == 1;

                cursos.remove();
            },
            methods: {},
            computed: {
                cursosMatriculados: function () {
                    return _.countBy(this.cursos, function (curso) {
                                return curso.estoyMatriculado == 1;
                            }).true == 2;
                },
                creditosMatriculados: function () {
                    return _.sumBy(this.cursos, function (curso) {
                        if (curso.estoyMatriculado == 1) {
                            return parseInt(curso.numerocreditos);
                        }
                        return 0;
                    });
                },
            }
        })
    </script>
@endsection