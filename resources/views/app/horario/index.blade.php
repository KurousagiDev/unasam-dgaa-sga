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
                                <h4>Por ciclo</h4>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <select name="ambiente" id="ambiente" v-model="curricula"
                                                    class="form-control">
                                                @foreach($curriculas as $curricula)
                                                    <option value="{{$curricula}}" selected>{{$curricula}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <ul class="pagination mar-no">
                                            @foreach ($ciclos as $ciclo)
                                                <li>
                                                    <a :href="'/escuela/{{$escuela->id}}/horario/'+ semestre +'?curricula='+curricula+'&ciclo={{trim($ciclo->Ciclo)}}'"
                                                       target="_blank">
                                                        {{trim($ciclo->Ciclo)}}
                                                    </a>
                                                </li>
                                            @endforeach
                                            <li>
                                                <a :href="'/escuela/{{$escuela->id}}/horario/'+ semestre +'?curricula='+curricula+'&ciclo=All'"
                                                   target="_blank">
                                                    Todos
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div data-target="#seccion_semestres" id="seccion_semestres">
                                    <h4>Por ambiente</h4>

                                    {{--  <div class="row">
                                          <input type="radio" data-labelauty="" class="labelauty">
                                      </div>--}}
                                    <div class="row">
                                        <div class="col-md-4">
                                            <select name="ambiente" id="ambiente" v-model="ambiente"
                                                    class="form-control">
                                                <option :value="ambiente.codigo"
                                                        v-for="ambiente in ambientes">@{{ ambiente.codigo }}
                                                    , @{{ ambiente.nombre }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <a :href="'/ambiente/'+ambiente+'/horario/'+semestre" target="_blank"
                                               class="btn btn-hover-primary btn-bordered-primary">Consultar</a>
                                        </div>
                                    </div>
                                    <h4>Por docente</h4>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <select name="docente" id="docente" v-model="docente" class="form-control">
                                                <option value="0" disabled>Seleccione un docente...</option>
                                                @foreach($docentes as $docente)
                                                    <option value="{{ $docente->Trabajador }}">
                                                        {{ utf8_encode($docente->NombreCompleto) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <a target="_blank" :href="'/trabajador/'+docente+'/horario/'+semestre"
                                               class="btn btn-hover-primary btn-bordered-primary">Consultar</a>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                @unless(user()->esConsultas())
                                    <h4>Modificar</h4>
                                    <ul class="pagination mar-no">
                                        <li>
                                            <a :href="'/escuela/{{$escuela->id}}/horario/'+semestre +'/edit'"
                                               target="_blank">
                                                PROGRAMAR HORARIOS
                                            </a>
                                        </li>
                                        <li>
                                            <a :href="'/escuela/{{$escuela->id}}/horario/'+semestre +'/generar'"
                                               target="_blank">
                                                GENERAR HORARIOS AUTOMÁTICAMENTE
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
        @foreach($escuelas as $esc)
            <a href="{{route('escuela.horario.index', $esc)}}" class="list-group-item">
                <div class="media-left pos-rel">
                    <img class="img-circle img-xs" src="{{asset('images/square.png')}}" alt="{{$esc->nombre}}">
                </div>
                <div class="media-body">
                    <p class="mar-no">{{$esc->nombre}}</p>
                    <small class="text-muted">{{$esc->facultad->nombre}}</small>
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
                semestres: [],
                ambientes: [],
                ambiente: '',
                ambientes_cargados: false,
                docente: 0
            },
            ready: function () {
                $("#seccion_semestres").niftyOverlay();
                var semestres = $("#semestres");
                var semestre = $("#semestre");

                this.semestres = JSON.parse(semestres.val());
                this.semestre = semestre.val();

                semestre.remove();
                semestres.remove();
                $("#seccion_semestres").niftyOverlay('show');

                this.$http.get('/api/escuela/' + {{$escuela->id}} +'/ambientes', {
                    semestre: semestre
                }).then(function (response) {
                    this.ambientes = response.data;
                    this.ambiente = this.ambientes[0].codigo;


                    this.ambientes_cargados = true;
                    $("#seccion_semestres").niftyOverlay('hide');
                });
            }
        });
    </script>
@endsection