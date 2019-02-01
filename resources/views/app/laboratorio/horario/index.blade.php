@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Programación de horarios - ' . $laboratorio->nombre)

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Programación de horarios
                        <small>{{$laboratorio->nombre}}</small>
                        <input type="hidden" id="semestres" value="{{$semestres}}">
                        <input type="hidden" id="ambientes" value="{{$ambientes}}">
                        <input type="hidden" id="semestre" value="{{$semestre}}">
                        <input type="hidden" id="escuelas" value="{{$escuelas}}">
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
                            <h3>Horarios</h3>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div data-target="#seccion_semestres" id="seccion_semestres">
                                    <h4>Por ambiente</h4>

                                    <div class="row">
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
                                </div>
                                <hr>
                            </div>
                            <div class="col-md-6">
                                <h4>Por docente</h4>

                                <div class="row">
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
                        </div>
                        <hr>

                        @unless(user()->esConsultas())
                            <div class="row" id="panel-escuelas" data-target="#panel-escuelas">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="escuela" class="control-label">Escuela</label>
                                        <select name="escuela" id="escuela" v-model="escuela" class="form-control">
                                            <option v-for="escuela in escuelas"
                                                    :value="escuela.id">@{{ escuela.nombre }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <h4>Modificar</h4>
                                <ul class="pagination mar-no">
                                    <li>
                                        <a :href="'/escuela/'+escuela+'/horario/'+semestre +'/edit'"
                                           target="_blank">
                                            PROGRAMAR HORARIOS
                                        </a>
                                    </li>
                                </ul>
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
        <span class="pull-right badge badge-warning">{{$laboratorio->count()}}</span>Escuelas
    </p>
    </p>
    <!--Family-->
    <div class="list-group bg-trans">
        @foreach($laboratorios as $laboratorio)
            <a href="{{route('laboratorio.horario.index', $laboratorio)}}" class="list-group-item">
                <div class="media-left pos-rel">
                    <img class="img-circle img-xs" src="{{asset('images/square.png')}}"
                         alt="{{utf8_encode($laboratorio->nombre)}}">
                </div>
                <div class="media-body">
                    <p class="mar-no">{{utf8_encode($laboratorio->nombre)}}</p>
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
                docente: 0,
                escuela: 0,
                escuelas: []
            },
            ready: function () {
                $("#seccion_semestres").niftyOverlay();
                var semestres = $("#semestres");
                var semestre = $("#semestre");

                this.semestres = JSON.parse(semestres.val());
                this.semestre = semestre.val();

                semestre.remove();
                semestres.remove();

                var ambientes = $("#ambientes");

                this.ambientes = JSON.parse(ambientes.val());
                this.ambiente = this.ambientes[0].codigo;
                ambientes.remove();

                var escuelas = $("#escuelas");
                this.escuelas = JSON.parse(escuelas.val());
                this.escuela = this.escuelas[0].codigo;
                escuelas.remove();

            }
        });
    </script>
@endsection