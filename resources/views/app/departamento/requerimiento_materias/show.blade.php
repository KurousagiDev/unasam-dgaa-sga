@extends('layout.principal')
{{-- Titulo --}}
@section('title')
    <h1 class="page-header text-overflow">Consultar requerimientos de materias
    </h1>
    <p1 class="text-light">{{ $departamento->nombre }}</p1>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Requerimientos de materias en el semestre {{ $semestre->Semestre }}</h3>
                </div>
                <div class="panel-body" id="panel_cursos" data-target="#panel_cursos">
                    <input type="hidden" id="requerimientos_show"
                           value="{{ route('api.departamento.requerimiento_materia.show', [$departamento->id, $semestre->Semestre]) }}">
                    <div class="row" v-if="cursos.length == 0">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <p>No se encontraron requerimientos de materias en este semestre</p>
                            </div>
                        </div>
                    </div>
                    <div v-else>
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Filtros</h4>
                            </div>
                        </div>
                        <div class="row">
                            <form action="{{ route('departamento.requerimiento_materia.show', [$departamento->id, $semestre->Semestre]) }}"
                                  target="_blank">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="escuela" class="control-label text-bold">Escuela</label>
                                        <select v-model="escuela_id" id="escuela" class="form-control"
                                                name="escuela_id">
                                            <option value="" selected>Todas las escuelas</option>
                                            <option v-for="(id, nombre) in escuelas | orderBy true"
                                                    :value="id">@{{ nombre }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="control-label text-bold">Estado:</label>
                                    <div class="checkbox">
                                        <input id="solo_solicitados" class="magic-checkbox" type="checkbox"
                                                :value="true"
                                               v-model="solo_solicitados">
                                        <label for="solo_solicitados">Ver solo las materias solicitadas</label>
                                    </div>
                                    <input type="hidden" :value="solo_solicitados?1:0" name="solo_solicitados">
                                </div>
                                <div class="col-md-4">
                                    <label class="control-label text-bold">&nbsp;</label><br>
                                    <button type="submit" name="pdf" value="1"
                                            class="btn btn-labeled fa fa-print btn-primary">Imprimir
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <h4>Cursos</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table id="tabla" class="table table-condensed table-hover" style="font-size: 12px">
                                    <thead>
                                        <tr>
                                            <th>Escuela</th>
                                            <th>Currícula</th>
                                            <th>Código</th>
                                            <th>Curso</th>
                                            <th>Créd.</th>
                                            <th>HT</th>
                                            <th>HP</th>
                                            <th>Ciclo</th>
                                            @if (existe_semestre_adelanto() && $semestre->Semestre === semestre_adelanto())
                                                <th class="text-center">Predicción <br> de matriculados</th>
                                            @else
                                                <th class="text-center">Prematriculados</th>
                                            @endif
                                            <th>Ingresantes</th>
                                            <th>Estado</th>
                                            <th>Solicitado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="curso in cursos | filterBy escuela_id in 'escuela_id'" v-if="(solo_solicitados && curso.solicitado) || !solo_solicitados">
                                            <td>@{{ curso.escuela }}</td>
                                            <td>@{{ curso.curricula_id }}</td>
                                            <td style="white-space: nowrap">@{{ curso.curso_id }}</td>
                                            <td>@{{ curso.curso }}</td>
                                            <td class="text-center">@{{ curso.creditos }}</td>
                                            <td class="text-center">@{{ curso.horas_teoria }}</td>
                                            <td class="text-center">@{{ curso.horas_practica }}(@{{ curso.horas_reales }})
                                            </td>
                                            <td class="text-center">@{{ curso.ciclo_romano }}</td>
                                            @if (existe_semestre_adelanto() && $semestre->Semestre === semestre_adelanto())
                                                <td class="text-center">@{{ curso.alumnos_prediccion_count }}</td>
                                            @else
                                                <td class="text-center">@{{ curso.alumnos_count }}</td>
                                            @endif
                                            <td class="text-center">@{{ curso.ingresantes_count }}</td>
                                            <td class="text-center">
                                                <span class="label label-danger" v-if="curso.critico">Crítico</span>
                                            </td>
                                            <td>
                                                <div class="label label-success" v-if="curso.solicitado">Solicitado</div>
                                                <div class="label label-danger" v-else>No</div>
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
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: [],
                escuela_id: '',
                solo_solicitados: true
            },
            ready: function() {
                $("#panel_cursos").niftyOverlay();
                this.obtenerCursos();

            },
            methods: {
                obtenerCursos: function() {
                    $("#panel_cursos").niftyOverlay('show');
                    var ruta_requerimientos_show = $("#requerimientos_show").val();
                    this.$http.get(ruta_requerimientos_show).then(function(response) {
                        this.cursos = response.data.cursos;
                        this.escuelas = response.data.escuelas;
                        $("#panel_cursos").niftyOverlay('hide');
                        Vue.nextTick(function() {
                            //  $("#tabla").DataTable()
                        });
                    }).catch(function() {
                        swal('Error', 'No se pudo cargar', 'error');
                        $("#panel_cursos").niftyOverlay('hide');
                    });
                }
            }
        })
    </script>
@endsection
