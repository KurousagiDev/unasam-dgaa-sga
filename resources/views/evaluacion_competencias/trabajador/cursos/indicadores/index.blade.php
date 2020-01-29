@extends('layouts.evaluacion_competencias.app')
@section('title')
    <h1 class="page-header text-overflow">Registro de notas por capacidad</h1>
@endsection
@section('breadcrumb')
    <li>{{$carga->trabajadorteoria->NombreCompleto}}</li>
    <li>{{$carga->datoscurso->Nombre}}</li>
    <li class="active">Seccion: {{$carga->Seccion}}</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <h3 class="panel-title">{{$carga->datoscurso->Nombre}}, Seccion: {{$carga->Seccion}}</h3>
                </div>
                <div class="panel-body">
                    @foreach($carga->datoscurso->capacidades as $capacidad)
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered table-condensed">
                                    <thead>
                                    <tr>
                                        <th width="25%" class="text-middle">Capacidad</th>
                                        @foreach($capacidad->indicadores as $indicador)
                                            <th>{{utf8_encode($indicador->nombre)}}</th>
                                        @endforeach
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td class="text-middle">{{utf8_encode($capacidad->nombre)}}</td>
                                        @foreach($capacidad->indicadores as $indicador)
                                            <td class="text-middle">
                                                <ul>
                                                    @foreach($capacidad->niveles as $key=>$nivel)
                                                        <li>{{$nivel->nombre}} <br>
                                                            <div class="label label-{{$nivel->color}}">
                                                                De {{$nivel->desde}} a {{$nivel->hasta}}
                                                            </div>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                        @endforeach
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#main_app",
            data: {
                loading: false,
                capacidades: [],
                capacidad: {
                    id: 0,
                    indicadores: [],
                    niveles: [],
                },
                indicador: {
                    nombre: ''
                },
                nivel: {
                    nombre: '',
                    peso: 1,
                    valor: 1
                }
            },
            created: function () {
                this.obtenerDatos();
                $("#evaluacion_competencias_cursos_index").addClass('active-sub active')
            },
            methods: {
                obtenerDatos: function () {
                    this.$http.get('/api/evaluacion_competencias/carga/' + '{{$carga->CursoProgramado}}' + '/indicadores').then(function (response) {
                        this.capacidades = response.data.capacidades;
                    });
                },
                seleccionar: function (capacidad) {
                    for (let i in this.capacidades) {
                        this.capacidades[i].seleccionado = false;
                    }
                    capacidad.seleccionado = true;
                    this.capacidad = capacidad;

                },
                guardar: function () {
                    this.loading = true;
                    let self = this;
                    this.$http.get('/api/evaluacion_competencias/carga/' + '{{$carga->CursoProgramado}}' + '/indicadores').then(function (response) {
                        $.niftyNoty({
                            type: 'success',
                            container: "floating",
                            title: 'Completado',
                            message: 'Datos guardados',
                            closeBtn: true,
                            timer: 500
                        });
                    });
                }
            }
        });
    </script>
    <script src="{{asset('js/plugins/match-height.js')}}"></script>
@endsection
