@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Fotos de los alumnos</h1>
@endsection

@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
    <li><a href="{{url('alumno')}}">Fotos de los Alumnos</a></li>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-primary panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Fotos de los Alumnos
                    </h3>
                    <input type="hidden" value="{{$escuelas}}" id="escuelas">
                </div>
                <div class="panel-body">
                    <div class="row">
                        <h3>@{{ escuela.nombre }}</h3>

                        <div class="row">
                            <table class="table table-bordered table-condensed" id="alumnos">
                                <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Alumno</th>
                                    <th>Foto</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="alumno in alumnos">
                                    <td>@{{ alumno.alumno }}</td>
                                    <td>@{{ alumno.NombreCompleto }}</td>
                                    <td>
                                        <img :src="'/res/fotos/'+ alumno.alumno +'.jpg'" width="50px" height="50px">
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('containerclass','aside-in aside-bright')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$escuelas->count()}}</span>Escuelas
    </p>
    <!--Family-->
    <div class="list-group bg-trans">
        <a href="#" v-for="escuela in escuelas | orderBy 'nombre'" class="list-group-item"
           v-on:click="selectEscuela(escuela)">
            <div class="media-left pos-rel">
                <img class="img-circle img-xs" src="{{asset('images/square.png')}}"
                     :alt="escuela.nombre">
            </div>
            <div class="media-body">
                <p class="mar-no">@{{escuela.nombre}}</p>
                <small class="text-muted">@{{escuela.facultad.nombre}}</small>
            </div>
        </a>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link href='{{elixir('css/plugins/datatables.css')}}' rel="stylesheet">
@endsection
@section('js')
    <script src='{{elixir('js/plugins/datatables.js')}}'></script>

    <script>
        $(document).ready(function () {
            $.niftyNav('collapse');

        });
    </script>
    <script>
        new Vue({
            el: 'body',
            data: {
                escuelas: [],
                escuela: {},
                alumnos: []

            },
            created: function () {
                this.escuelas = JSON.parse($('#escuelas').val());
                $('#escuelas').remove();
            },
            ready: function () {
            },
            methods: {
                selectEscuela: function (escuela) {
                    $('#alumnos').DataTable().destroy();
                    this.escuela = escuela;
                    this.getAlumnos();
                },
                getAlumnos: function () {
                    this.$http.get('/fotos', {
                        escuela: this.escuela.id
                    }).then(function (response) {
                        this.alumnos = response.data.alumnos;
                        Vue.nextTick(function () {
                            $('#alumnos').DataTable();
                        });
                    });
                }
            }
        });
    </script>
@endsection
