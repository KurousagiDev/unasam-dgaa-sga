@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Programación de horarios - ' . $escuela->nombre)

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Proceso de elaboración de los horarios
                        <small>{{$escuela->nombre}}</small>
                        <input type="hidden" id="semestres" value="{{$semestres}}">
                        <input type="hidden" id="semestre" value="{{$semestre}}">
                    </h3>
                </div>
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-4">
                                <h4>Semestre</h4>
                                <select v-model="semestre" id="semestre" class="form-control">
                                    <option :value="semestre.Semestre"
                                            v-for="semestre in semestres">@{{ semestre.Semestre }}</option>
                                </select>
                            </div>
                        </div>
                        @unless(user()->esConsultas())
                            <div class="row">
                                <h4>Programación de horarios</h4>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Programar los horarios</h5>

                                    <p>
                                        Para comenzar con el proceso de programación de horarios, haga click en el
                                        siguiente
                                        botón. En este módulo podrá comenzar a seleccionar sus cursos y ambientes, y
                                        realizar
                                        su programación de horarios.</p>

                                </div>
                                @if(user()->administrador())
                                    <div class="col-md-6">
                                        <h5>Generar digitalmente los horarios</h5>

                                        <p>O puede generar digitalmente sus horarios, el sistema buscará la mejor
                                            distribución
                                            respetando las reglas de la directiva de implementación del semestre. Este
                                            horario
                                            opcional <b>es una propuesta</b> que usted podrá modificar o aceptar según
                                            sea
                                            su
                                            preferencia.</p>

                                    </div>
                                @endif
                            </div>
                            <div class="row">
                                <div class="col-md-6 text-center">
                                    <a :href="'/escuela/{{$escuela->id}}/horario/'+semestre +'/edit'"
                                       target="_blank"
                                       class="btn btn-hover-primary btn-bordered-primary btn-rounded">
                                        PROGRAMAR HORARIOS
                                    </a>
                                </div>
                                @if(user()->administrador())
                                    <div class="col-md-6 text-center">
                                        <a :href="'/escuela/{{$escuela->id}}/generador'"
                                           target="_blank"
                                           class="btn btn-hover-primary btn-bordered-primary btn-rounded">
                                            GENERAR HORARIOS DIGITALMENTE
                                        </a>
                                    </div>
                                @endif
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Validación de horarios</h4>

                                    <p>Una vez haya completado con la programación de horarios, debe validar las
                                        inconsistencias, cruces de horarios y distribución semanal de los horarios de su
                                        escuela. Para realizar este proceso, haga click en el botón Validar Horarios a
                                        continuación.</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 col-md-offset-1 text-center">
                                    <a :href="'/escuela/{{$escuela->id}}/validacion_horario'"
                                       target="_blank"
                                       class="btn btn-hover-primary btn-bordered-primary btn-block btn-rounded">
                                        VALIDAR HORARIOS
                                    </a>
                                </div>
                            </div>
                            <hr>
                        @endunless
                        @if(user()->administrador())
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Inconsistencias de horarios</h4>

                                    <p>Aquí puede ver las inconsistencias que se han presentado en la generación de sus horarios.</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 col-md-offset-1 text-center">
                                    <a :href="'/escuela/{{$escuela->id}}/horario/inconsistencias'"
                                       target="_blank"
                                       class="btn btn-hover-primary btn-bordered-primary btn-block btn-rounded">
                                        VER INCONSISTENCIAS
                                    </a>
                                </div>
                            </div>
                            <hr>
                        @endif

                        <div class="row">
                            <div class="col-md-12">
                                <h3>Reportes de horarios</h3>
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
                this.cargarSemestres("#seccion_semestres");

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