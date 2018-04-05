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
                            <h3>Reportes de horario</h3>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="semestre">Semestre:</label>
                                <select v-model="semestre" id="semestre" class="form-control">
                                    <option :value="semestre.Semestre"
                                            v-for="semestre in semestres">@{{ semestre.Semestre }}</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="curricula">Currícula</label>
                                    <select name="ambiente" id="curricula" v-model="curricula"
                                            class="form-control">
                                        @foreach($curriculas as $curricula)
                                            <option value="{{$curricula}}" selected>{{$curricula}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label>&nbsp;</label><br>
                                <ul class="pagination mar-no">
                                    @foreach ($ciclos->whereLoose('Tipo','O') as $ciclo)
                                        <li>
                                            <a :href="'/escuela/{{$escuela->id}}/horario/'+ semestre +'?curricula='+curricula+'&ciclo={{trim($ciclo->Ciclo)}}'"
                                               target="_blank">
                                                {{trim($ciclo->Ciclo)}}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                                <ul class="pagination mar-no">
                                    @foreach ($ciclos->whereLoose('Tipo','E') as $ciclo)
                                        <li>
                                            <a :href="'/escuela/{{$escuela->id}}/horario/'+ semestre +'?curricula='+curricula+'&ciclo={{trim($ciclo->Ciclo)}}'"
                                               target="_blank">
                                                {{trim($ciclo->Ciclo)}}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                                <ul class="pagination mar-no">
                                    <li>
                                        <a :href="'/escuela/{{$escuela->id}}/horario/'+ semestre +'?curricula='+curricula+'&ciclo=All'"
                                           target="_blank">
                                            Todos
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="row" data-target="#seccion_semestres" id="seccion_semestres">
                            <div class="col-md-6">
                                <h4>Por ambiente</h4>

                                <div class="col-md-8">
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
                            <div class="col-md-6">
                                <h4>Por docente</h4>

                                <div class="col-md-8">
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
                        <div class="row">
                            <h3>
                                Programación de horarios
                            </h3>
                        </div> @unless(user()->esConsultas())

                            <div class="row">
                                <h5>Programación manual</h5>

                                <div class="col-md-6 pad-no mar-no">
                                    <p>Para la programación de horarios cuenta con 2 opciones.
                                        Puede realizarlos manualmente haciendo click en el botón "PROGRAMAR HORARIOS" en
                                        el costado derecho y comenzar con el proceso.</p>
                                </div>
                                <div class="col-md-3">
                                    <a :href="'/escuela/{{$escuela->id}}/horario/'+semestre +'/edit'"
                                       class="btn btn-bordered-primary btn-hover-primary btn-lg"
                                       target="_blank">
                                        PROGRAMAR HORARIOS
                                    </a>
                                </div>
                            </div>
                            <div class="row">
                                <h5>Generación automática</h5>

                                <div class="col-md-6 pad-no mar-no">
                                    <p>También cuenta con la opción de que los horarios de su escuela sean digitalmente
                                        generados buscando la mayor optimización posible, usted es libre de usar esta
                                        opción así como de modificar los datos generados por este módulo como lo vea
                                        conveniente.</p>
                                </div>
                                <div class="col-md-3">
                                    <a :href="'/escuela/{{$escuela->id}}/horario/'+semestre +'/generar'"
                                       class="btn btn-bordered-primary btn-hover-primary btn-lg"
                                       target="_blank">
                                        GENERAR HORARIOS AUTOMÁTICAMENTE
                                    </a>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <h5>Validación de horarios</h5>

                                <div class="col-md-6 pad-no mar-no">
                                    <p>Una vez que haya terminado con la programación de horarios, es necesario realizar
                                        la validación de estos en el módulo siguiente, para que estos sean publicados.
                                        <br>
                                        <b>Una vez validados y publicados los horarios no se pueden modificar.</b></p>
                                </div>
                                <div class="col-md-3">
                                    <a :href="'/escuela/{{$escuela->id}}/validacion_horario'"
                                       class="btn btn-bordered-primary btn-hover-primary btn-lg"
                                       target="_blank">
                                        VALIDAR HORARIOS
                                    </a>
                                </div>
                            </div>
                        @endunless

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