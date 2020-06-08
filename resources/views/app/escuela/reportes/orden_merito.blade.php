@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Reporte Rendimiento academico')
{{--Contenido--}}

@section('content')
    <div class="row" id="app">
        <div class="col-md-3">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Escuela Profesional</h3>
                    </div>
                    <div class="panel-body">

                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="escuela" class="control-badge">Escuela</label>
                                <select v-select="escuela" class="form-control" id="escuela"
                                        name="escuela"
                                        v-model="escuela" style="font-size: 12px">
                                    <option value="0">Seleccione el escuela...</option>
                                    @foreach($escuelas as $escuela)
                                        <option value="{{$escuela->id}}">{{$escuela->nombre}}</option>
                                    @endforeach
                                </select>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <a :href="link" class="btn btn-primary btn-labeled fa fa-hand-pointer-o"
                                       id="btn_seleccionar"
                                       data-target="#panel_docentes, #panel_general"
                                       data-toggle="panel-overlay">Seleccionar
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4 col-md-offset-4">
                                <div class="form-group pull-right">
                                    <a :href="link+'?pdf=1'" class="btn btn-info btn-labeled fa fa-print"
                                       id="btn_seleccionar"
                                       data-target="#panel_docentes, #panel_general"
                                       data-toggle="panel-overlay">Imprimir
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-md-9">
            <div class="panel panel-bordered-primary" id="panel_docentes">
                <div class="panel-heading">
                    <h3 class="panel-title text-center">Orden de merito de la escuela profesional
                        de {{$escuela->nombre}}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-condensed table-hover" style="font-size: 10px" id="tab">
                                <thead>
                                <tr>
                                    <th class="text-center" width="3%">N°</th>
                                    <th class="text-center" width="40%">Apellidos y Nombres</th>
                                    <th class="text-center" width="5%">DNI</th>
                                    <th class="text-center" width="5%">Código de estudiante</th>
                                    <th class="text-center" width="10%">Ciclo Académico Matriculado en el 2019-2</th>
                                    <th class="text-center" width="10%">Orden de Mérito</th>
                                    <th class="text-center" width="10%">Imprimir</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($resultados as $k=>$resultado)

                                    <tr>
                                        <td class="text-center">{{$k+1}}</td>
                                        <td class="text">{{$resultado->AlumnoD->NombreCompleto}}</td>
                                        <td class="text-center">{{$resultado->AlumnoD->Dni}}</td>
                                        <td class="text-center">{{$resultado->Alumno}}</td>
                                        <td class="text-center">{{$resultado->ciclo_actual}}</td>
                                        <td class="text-center">{{$resultado->orden_merito}}</td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                @if(user()->esDirectorEscuela())
                                                    @if($resultado->orden_merito=='Decimo Superior' ||$resultado->orden_merito=='Medio Superior')
                                                        <a>Solicitar en OGE</a>
                                                    @else
                                                        <a href="/alumno/{{$resultado->Alumno}}/constancia/?pdf=1"
                                                           class="btn btn-info btn-xs btn-labeled fa fa-print"
                                                           id="btn_verh">Constancia</a>
                                                    @endif
                                                @else
                                                    <a href="/alumno/{{$resultado->Alumno}}/constancia/?pdf=1"
                                                       class="btn btn-info btn-xs btn-labeled fa fa-print"
                                                       id="btn_verh">Constancia</a>
                                                @endif
                                            </div>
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
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        #page-title, .breadcrumb {
            padding: 0;
            margin: 0;
        }

        .text-center {
            vertical-align: middle !important;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script src="{{asset('js/plugins/echarts/dist/echarts-all-english-v2.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {

                escuela: 0,
                semestre: '{{config('settings.semestre')}}'

            },
            ready: function () {
                $('#tab').DataTable();
                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });

            },
            methods: {},
            computed: {
                link: function () {
                    return '/escuela/' + this.escuela + '/merito'
                }
            }
        });

    </script>
@endsection


