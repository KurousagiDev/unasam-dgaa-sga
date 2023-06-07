@extends('layout.principal')

{{-- Titulo --}}
@section('pagetitle', 'Solicitar apertura de cursos - ' . $escuela->nombre)

@section('title')
    <h1 class="page-header text-overflow">
        Solicitud de apertura de cursos - {{ $escuela->nombre }}
        <small>{{ $semestre }}</small>
    </h1>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary" id="panel_cursos" data-target="#panel_cursos">
                <div class="panel-heading">
                    <h3 class="panel-title">Solicitar apertura de cursos
                        <small>{{ $escuela->nombre }}</small>
                    </h3>
                </div>
                <div class="panel-body">
                    <input type="hidden" id="ruta_api_requerimiento"
                           value="{{ route('api.escuela.requerimientos.index', $escuela->id) }}">
                    <input type="hidden" id="ruta_web_requerimiento"
                           value="{{ route('escuela.requerimientos.index', $escuela->id) }}">
                    <input type="hidden" id="semestre_actual" value="{{ $semestre }}">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="text-bold">Escuela</label>
                            <select class="form-control" name="escuela_id" id="escuela_id" v-model="escuela_id">
                                @foreach ($escuelas as $e)
                                    <option value="{{ $e->escuela_id }}">{{ $e->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="text-bold">Semestre</label>
                            <select class="form-control" name="semestre" id="semestre"
                                    v-model="semestre_id">
                                @foreach ($semestres as $s)
                                    <option value="{{ $s->Semestre }}">{{ $s->Semestre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="text-bold">Currícula</label>
                            <select class="form-control" name="curricula" id="curricula"
                                    v-model="curricula_id">
                                @foreach ($curriculas as $c)
                                    <option value="{{ $c->Curricula }}">{{ $c->Curricula }}{{ $c->Vigente ? ' - Vigente' : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label><br>
                            <a :href="'/escuela/' + escuela_id + '/requerimientos?semestre=' + semestre_id + '&curricula=' + curricula_id"
                               class="btn btn-default">Seleccionar
                            </a>
                        </div>
                        <div class="col-md-2 text-right pull-right">
                            <label>&nbsp;</label><br>
                            <a class="btn btn-labeled btn-primary fa fa-print "
                               href="{{ route('escuela.requerimientos.index', [$escuela->id, 'pdf' => true, 'semestre' => $semestre]) }}">Imprimir</a>
                        </div>
                        @if (user()->administrador())
                            <div class="col-md-2">
                                <label>Mostrar no requeribles</label><br>
                                <select class="form-control" name="semestre" id="semestre"
                                        v-model="dictable">
                                    <option :value="true">No</option>
                                    <option :value="false">Sí</option>
                                </select>
                            </div>
                        @endif
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <h4>Cursos</h4>
                        </div>
                    </div>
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
                                        <th width="3%" style="white-space: nowrap">Cic</th>
                                        <th width="3%" style="white-space: nowrap">Cred</th>
                                        <th width="3%" style="white-space: nowrap">T</th>
                                        <th width="3%" style="white-space: nowrap">HT</th>
                                        <th width="3%" style="white-space: nowrap">HP</th>
                                        <th>Departamento <br> Académico</th>
                                        {{-- }} <th>Matri.</th> --}}
                                        <th>Prematriculados</th>
                                        <th>Solicitar</th>
                                        <th width="3%">Crítico</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(key, curso) in cursos" v-if="curso.dictable == dictable">
                                        <td>
                                            @{{ key + 1 }}
                                        </td>
                                        <td>@{{ curso.codigo }}</td>
                                        <td>@{{ curso.curricula }}</td>
                                        <td>
                                            <a :href="ruta_web + '/{{ $semestre }}?curso=' + curso.codigo + '&curricula=' + curso.curricula">
                                                @{{ curso.curso }}
                                            </a>
                                        </td>
                                        <td class="text-center">@{{ curso.ciclo }}</td>
                                        <td class="text-center">@{{ curso.creditos }}</td>
                                        <td class="text-center">@{{ curso.tipo_curso }}</td>
                                        <td class="text-center">@{{ curso.horas_teoria }}</td>
                                        <td class="text-center">@{{ curso.horas_practica }}@{{ curso.horas_reales == curso.horas_practica ? '' : ('(' + curso.horas_reales + ')') }}</td>
                                        <td>@{{ curso.departamento }}</td>
                                        {{-- }}  <td class="text-center">@{{ curso.alumnos_con_pago }}</td> --}}
                                        <td class="text-center">@{{ curso.alumnos }}</td>
                                        <td v-if="!curso.critico || (curso.critico && criticosDictables)">
                                            <button v-if="curso.solicitado" class="btn btn-xs btn-success"
                                                    @click="eliminarSolicitud(curso)">
                                                <i class=" fa fa-check"></i> Solicitado
                                            </button>
                                            <button v-else class="btn btn-xs btn-bordered-danger bord-no"
                                                    @click="solicitarCurso(curso)">
                                                <i class=" fa fa-edit"></i> No solicitado
                                            </button>
                                        </td>
                                        <!--td class="text-center"
                                                v-if="!curso.critico || (curso.critico && criticosDictables)">
                                                <span class="label label-danger" v-if="curso.critico">Crítico</span>
                                            </td>
                                            <td v-if="curso.critico && !criticosDictables" colspan="2">
                                                <div class="label label-default">Debe programar los cursos no críticos primero
                                                </div>
                                            </td-->
                                        <td class="text-center">
                                            <span class="label label-danger" v-if="curso.critico">Crítico</span>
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
@section('containerclass', 'aside-bright')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{ $escuelas->count() }}</span>Escuelas
    </p>
    <!--Family-->
    <div class="list-group bg-trans">
        @foreach ($escuelas->sortBy('nombre') as $escuela)
            <a href="{{ route('escuela.requerimientos.index', [$escuela, 'semestre' => $semestre]) }}"
               class="list-group-item">
                <div class="media-left pos-rel">
                    <img class="img-circle img-xs" src="{{ asset('images/square.png') }}" alt="{{ $escuela->nombre }}">
                </div>
                <div class="media-body">
                    <p class="mar-no">{{ $escuela->nombre }}</p>
                    <small class="text-muted">{{ $escuela->facultad->nombre }}</small>
                </div>
            </a>
        @endforeach
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
@endsection
@section('js')
    <script src="{{ asset('/js/plugins/lodash.js') }}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: [],
                ruta_api: '',
                ruta_web: '',
                semestre_actual: '',
                escuela_id: '{{ $escuela->escuela_id }}',
                semestre_id: '{{ $semestre }}',
                curricula_id: '{{ $curricula }}',
                dictable: true,
                porcentaje_minimo_dictable: -1
            },
            created: function() {
                $("#panel_cursos").niftyOverlay();
                this.ruta_api = $("#ruta_api_requerimiento").val();
                this.ruta_web = $("#ruta_web_requerimiento").val();
                this.semestre_actual = $("#semestre_actual").val();
            },
            ready: function() {
                this.obtenerCursos();
            },
            methods: {
                obtenerCursos: function() {
                    $("#panel_cursos").niftyOverlay('show');

                    this.$http.get(this.ruta_api, {
                        semestre: this.semestre_actual,
                        curricula: this.curricula_id
                    }).then(function(response) {
                        this.cursos = response.data.cursos;
                        $("#panel_cursos").niftyOverlay('hide');
                        this.$nextTick(function() {
                            // $("#tabla_cruces").DataTable();
                        });
                    }).catch(function(response) {
                        swal('Error', response.data ? response.data.mensaje : '', 'error');
                        $("#panel_cursos").niftyOverlay('hide');
                    });
                },
                solicitarCurso: function(curso) {
                    $("#panel_cursos").niftyOverlay('show');

                    this.$http.post(this.ruta_api, {
                        id: curso.curso_id,
                        semestre: this.semestre_actual
                    }).then(function(response) {
                        curso.solicitado = response.data.solicitado;
                        curso.requerimiento_id = response.data.requerimiento.id;
                        $("#panel_cursos").niftyOverlay('hide');
                    }).catch(function(response) {
                        swal('Error', response.data ? response.data.mensaje : 'Proceso de requerimientos terminado', 'error');
                        $("#panel_cursos").niftyOverlay('hide');
                    });
                },
                eliminarSolicitud: function(curso) {
                    $("#panel_cursos").niftyOverlay('show');

                    this.$http.delete(this.ruta_api + '/' + curso.requerimiento_id).then(function(response) {
                        curso.solicitado = response.data.solicitado;
                        $("#panel_cursos").niftyOverlay('hide');
                    }).catch(function(response) {
                        swal('Error', response.data.mensaje, 'error');
                        $("#panel_cursos").niftyOverlay('hide');
                    });
                }
            },
            computed: {
                criticosProgramados() {
                    let numero_cursos_no_criticos = 0;
                    let cursos_no_criticos_solicitados = 0;
                    let self = this;

                    numero_cursos_no_criticos = _.filter(self.cursos, {
                        'critico': false,
                        'dictable': true
                    });
                    cursos_no_criticos_solicitados = _.filter(self.cursos, {
                        'critico': false,
                        'solicitado': true,
                        'dictable': true
                    });

                    return 100 * (cursos_no_criticos_solicitados.length / numero_cursos_no_criticos.length);
                },
                criticosDictables() {
                    return true;
                    return this.criticosProgramados > this.porcentaje_minimo_dictable;
                }
            }
        });
    </script>
@endsection
