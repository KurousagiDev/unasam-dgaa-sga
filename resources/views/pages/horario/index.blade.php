@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Horario')

@section('title')
    <h1 class="page-header text-overflow">Horario</h1>
@endsection

@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-primary panel-bordered-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Horarios
                        <small>{{$escuela->nombre}}</small>
                        <input type="hidden" id="semestres" value="{{$semestres}}">
                    </h3>
                </div>
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h4>Semestres</h4>
                                <select v-model="semestre" id="semestre">
                                    <option :value="semestre.Semestre" v-for="semestre in semestres">@{{ semestre.Semestre }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <h4>Horarios</h4>
                                <ul class="pagination mar-no">
                                    @foreach ($ciclos as $ciclo)
                                        <li>
                                            <a href="{{route('escuela.horario.show', [$escuela, config('settings')->semestre, 'ciclo' => trim($ciclo->Ciclo)])}}"
                                               target="_blank">
                                                {{trim($ciclo->Ciclo)}}
                                            </a>
                                        </li>
                                    @endforeach
                                    <li>
                                        <a href="{{route('escuela.horario.show', [$escuela, config('settings')->semestre, 'ciclo' => 'All'])}}">Todos</a>
                                    </li>
                                </ul>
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
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                semestre: '',
                semestres: []
            },
            ready: function () {
                var semestres = $("#semestres").val();

                this.semestres = JSON.parse(semestres);


            }
        });
    </script>
@endsection