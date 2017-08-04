@extends('layout.principal')

@section('pagetitle', 'Horario - ' . $escuela->abreviatura)
@section('title')
    <h1 class="page-header text-overflow">Horarios - {{$escuela->nombre}}</h1>
@endsection
@section('content')
    <div id="app">
        <div class="col-md-8">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <div class="panel-control">
                        <button v-on:click="fetchCursos()" class="btn btn-default btn-labeled fa fa-refresh">
                            Recargar
                        </button>
                    </div>
                    <h3 class="panel-title">  {{$escuela->nombre}} <small>{{$semestre->Semestre}}</small></h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-if="curso">
                        <div class="col-xs-8">
                            <h3>Curso seleccionado:
                                @{{ curso.nombre }}
                            </h3>
                        </div>
                    </div>
                    <div class="row" style="page-break-after: always">
                        <table class="table table-bordered table-condensed">
                            <thead>
                            <tr>
                                <th class="text-center">Hora</th>
                                <th class="text-center">Lunes</th>
                                <th class="text-center">Martes</th>
                                <th class="text-center">Miércoles</th>
                                <th class="text-center">Jueves</th>
                                <th class="text-center">Viernes</th>
                                <th class="text-center">Sábado</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="i in 15">
                                <td class="text-center"><span class="label label-success">xx:00 - yy:00</span></td>
                                <td v-for="j in 6" class="text-center pad-no">
                                    <horario :horario="horarios[i+1 + 15*j]"></horario>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Cursos
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="input-group mar-btm">
                                    <input type="text" v-model="filtro_cursos" class="form-control" placeholder="Filtrar">
                                    <span class="input-group-addon"><i class="ti-search "></i></span>
                                </div>
                            </div>                        
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="nano" style="height: 200px;" id="lista_cursos" data-target="#lista_cursos">
                                <div class="nano-content">
                                    <div class="list-group bg-trans" style="font-size: 11px">
                                        <a href="#" class="list-group-item" v-for="curso in cursos | filterBy filtro_cursos in 'nombre' 'codigo'"
                                           :class="{'active' : curso.seleccionado}"
                                           v-on:click="seleccionarCurso(curso)">
                                            <div class="media-left pos-rel">
                                                <span class="badge badge-info">@{{ curso.ciclo }}</span>
                                            </div>
                                            <div class="media-body">
                                                <p class="mar-no text-bold">@{{ curso.nombre }}</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Ambientes
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="input-group mar-btm">
                                    <input type="text" v-model="filtro_ambientes" class="form-control" placeholder="Filtrar">
                                    <span class="input-group-addon"><i class="ti-search "></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="nano" style="height: 200px;" id="lista_ambientes" data-target="#lista_ambientes">
                                <div class="nano-content">
                                    <div class="list-group bg-trans" style="font-size: 11px">
                                        <a href="#" class="list-group-item" v-for="ambiente in ambientes | filterBy filtro_ambientes in 'nombre' 'codigo'"
                                           :class="{'active' : ambiente.seleccionado}">
                                            <div class="media-left pos-rel">
                                                <span class="badge badge-purple">@{{ ambiente.codigo }}</span>
                                            </div>
                                            <div class="media-body">
                                                <p class="mar-no text-bold">@{{ ambiente.nombre }}</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td {
            border-color: #7f7f7f !important;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script src="{{asset('js/app/escuela/horario.js')}}"></script>
@endsection