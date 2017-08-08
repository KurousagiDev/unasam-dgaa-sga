@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Programación de horarios - ' . $escuela->nombre)

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Programación de horarios
                        <small>{{$escuela->nombre}}</small>
                        <input type="hidden" id="semestres" value="{{$semestres}}">
                        <input type="hidden" id="semestre" value="{{$semestre}}">
                    </h3>
                </div>
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-4">
                                <h3>Semestre</h3>
                                <select v-model="semestre" id="semestre" class="form-control">
                                    <option :value="semestre.Semestre"
                                            v-for="semestre in semestres">@{{ semestre.Semestre }}</option>
                                </select>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <h3>Horarios</h3>
                                <h4>Ver</h4>
                                <ul class="pagination mar-no">
                                    @foreach ($ciclos as $ciclo)
                                        <li>
                                            <a :href="'/escuela/{{$escuela->id}}/horario/'+ semestre +'?ciclo={{trim($ciclo->Ciclo)}}'"
                                               target="_blank">
                                                {{trim($ciclo->Ciclo)}}
                                            </a>
                                        </li>
                                    @endforeach
                                    <li>
                                        <a :href="'/escuela/{{$escuela->id}}/horario/'+ semestre +'?ciclo=All'"
                                           target="_blank">
                                            Todos
                                        </a>
                                    </li>
                                </ul>
                                <hr>
                                @unless(user()->esConsultas())
                                <h4>Modificar</h4>
                                <ul class="pagination mar-no">
                                    @foreach ($ciclos as $ciclo)
                                        <li>
                                            <a :href="'/escuela/{{$escuela->id}}/horario/'+ semestre +'/edit?ciclo={{trim($ciclo->Ciclo)}}'"
                                               target="_blank">
                                                {{trim($ciclo->Ciclo)}}
                                            </a>
                                        </li>
                                    @endforeach
                                    <li>
                                        <a :href="'/escuela/{{$escuela->id}}/horario/'+semestre +'/edit?ciclo=All'"
                                           target="_blank">
                                            Todos
                                        </a>
                                    </li>
                                </ul>
                                @endunless
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('containerclass','aside-bright  aside-in')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$escuelas->count()}}</span>Escuelas
    </p>
    <!--Family-->
    <div class="list-group bg-trans">
        @foreach($escuelas as $escuela)
            <a href="{{route('escuela.horario.index', $escuela)}}" class="list-group-item">
                <div class="media-left pos-rel">
                    <img class="img-circle img-xs" src="{{asset('images/square.png')}}" alt="{{$escuela->nombre}}">
                </div>
                <div class="media-body">
                    <p class="mar-no">{{$escuela->nombre}}</p>
                    <small class="text-muted">{{$escuela->facultad->nombre}}</small>
                </div>
            </a>
        @endforeach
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
                var semestres = $("#semestres");
                var semestre = $("#semestre");

                this.semestres = JSON.parse(semestres.val());
                this.semestre = semestre.val();

                semestre.remove();
                semestres.remove();
            }
        });
    </script>
@endsection