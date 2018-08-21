@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Requerimientos de prematrícula - ' . $escuela->nombre)

@section('title')
    <h1 class="page-header text-overflow">Requerimientos de prematrícula - {{ $escuela->nombre}}
        <small>{{$semestre}}</small>
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Requerimientos de prematrícula
                        <small>{{$escuela->nombre}}</small>
                    </h3>
                </div>
                <div class="panel-body">
                    <input type="hidden" id="ruta_api_requerimiento"
                           value="{{route('api.escuela.requerimientos.index', $escuela->id)}}">
                    <input type="hidden" id="ruta_web_requerimiento"
                           value="{{route('escuela.requerimientos.index', $escuela->id)}}">
                    <input type="hidden" id="semestre_actual" value="{{$semestre}}">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table id="tabla_cruces" style="font-size: 11px; width: 100%"
                                   class="table table-condensed table-bordered">
                                <thead>
                                <tr>
                                    <th width="3%">N°</th>
                                    <th>Código</th>
                                    <th width="3%">Cur.</th>
                                    <th>Curso</th>
                                    <th width="3%">Ciclo</th>
                                    <th width="3%">Tipo</th>
                                    <th width="3%">Cred</th>
                                    <th width="3%">HT</th>
                                    <th width="3%">HP</th>
                                    <th>Departamento <br> Académico</th>
                                    {{--}} <th>Matri.</th>--}}
                                    <th>Prematri.</th>
                                    <th>Solicitar</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(key, curso) in cursos">
                                    <td>
                                        @{{key+1}}
                                    </td>
                                    <td>@{{curso.codigo}}</td>
                                    <td>@{{curso.curricula}}</td>
                                    <td>
                                        <a :href="ruta_web+'/{{$semestre}}?curso='+curso.codigo+'&curricula='+curso.curricula">
                                            @{{curso.curso}}
                                        </a>
                                    </td>
                                    <td class="text-center">@{{curso.ciclo}}</td>
                                    <td class="text-center">@{{curso.tipo_curso}}</td>
                                    <td class="text-center">@{{curso.creditos}}</td>
                                    <td class="text-center">@{{curso.horas_teoria}}</td>
                                    <td class="text-center">@{{curso.horas_practica}}(@{{curso.horas_reales}})</td>
                                    <td>@{{curso.departamento}}</td>
                                    {{--}}  <td class="text-center">@{{curso.alumnos_con_pago}}</td>--}}
                                    <td class="text-center">@{{curso.alumnos}}</td>
                                    <td>
                                        <button v-if="curso.solicitado" class="btn btn-xs btn-success"
                                                @click="solicitarCurso(curso, false)">
                                            <i class=" fa fa-check"></i> Solicitado
                                        </button>
                                        <button v-else class="btn btn-xs btn-bordered-danger bord-no"
                                                @click="solicitarCurso(curso, true)">
                                            <i class=" fa fa-edit"></i> No solicitado
                                        </button>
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
@section('containerclass','aside-bright')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$escuelas->count()}}</span>Escuelas
    </p>
    <!--Family-->
    <div class="list-group bg-trans">
        @foreach($escuelas->sortBy('nombre') as $escuela)
            <a href="{{route('escuela.requerimientos.index', [$escuela, 'semestre'=> $semestre])}}"
               class="list-group-item">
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
            el: "#app",
            data: {
                cursos: [],
                ruta_api: '',
                ruta_web: ''
            },
            ready: function () {
                this.obtenerCursos();
            },
            methods: {
                obtenerCursos: function () {
                    this.ruta_api = $("#ruta_api_requerimiento").val();
                    this.ruta_web = $("#ruta_web_requerimiento").val();

                    var semestre_actual = $("#semestre_actual").val();
                    this.$http.get(this.ruta_api, {
                        semestre: semestre_actual
                    }).then(function (response) {
                        this.cursos = response.data.cursos;
                        this.$nextTick(function () {
                            $("#tabla_cruces").DataTable();
                        });
                    }).catch(function () {
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                },
                solicitarCurso: function (curso) {
                    curso.solicitado = !curso.solicitado;
                }
            }
        });
    </script>
@endsection