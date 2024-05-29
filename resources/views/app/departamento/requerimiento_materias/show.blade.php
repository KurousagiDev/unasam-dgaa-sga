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
                                            <option v-for="(id, escuela) in escuelas"
                                                    :value="id">@{{ escuela }}</option>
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
                                    <input type="hidden" :value="solo_solicitados ? 1 : 0" name="solo_solicitados">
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
                                <table id="tabla" class="table table-condensed table-hover table-bordered" style="font-size: 12px">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="text-center">Escuela</th>
                                            <th rowspan="2" class="text-center">Currícula</th>
                                            <th rowspan="2" class="text-center">Código</th> 
                                            <th rowspan="2" class="text-center">Curso</th>
                                            <th rowspan="2" class="text-center">Créd.</th>
                                            <th rowspan="2" class="text-center">HT</th>
                                            <th rowspan="2" class="text-center">HP</th>
                                            <th rowspan="2" class="text-center">Ciclo</th>
                                            <th colspan="8" class="text-center">Matriculados <span class="badge badge-default">(Porcentaje de desaprobados)</span></th>
                                            @if (existe_semestre_adelanto() && $semestre->Semestre === semestre_adelanto())
                                                <th rowspan="2" class="text-center">Predicción <br> de matriculados</th>
                                            @else
                                                <th rowspan="2" class="text-center">Premat.</th>
                                            @endif
                                            @if ($semestre->tiene_ingresantes)
                                                <th rowspan="2" class="text-center">Ingresantes</th>
                                            @endif
                                            @if (existe_semestre_adelanto() && $semestre->Semestre === semestre_adelanto())
                                                <th rowspan="2" class="text-center">Atendible</th>
                                            @endif
                                            <!--th>Estado</th-->
                                            <th rowspan="2" class="text-center">Solicitado</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" colspan="2">2020-2</th>
                                            <th class="text-center" colspan="2">2021-2</th>
                                            <th class="text-center" colspan="2">2022-2</th>
                                            <th class="text-center" colspan="2">2023-1</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="curso in cursos | filterBy escuela_id in 'escuela_id'"
                                            v-if="(solo_solicitados && curso.solicitado) || !solo_solicitados">
                                            <td>@{{ curso.escuela.abreviatura }}</td>
                                            <td>@{{ curso.curricula_id }}</td>
                                            <td style="white-space: nowrap">@{{ curso.curso_id }}</td>
                                            <td>@{{ curso.curso }}</td>
                                            <td class="text-center">@{{ curso.creditos }}</td>
                                            <td class="text-center">@{{ curso.horas_teoria }}</td>
                                            <td class="text-center">@{{ curso.horas_practica }}(@{{ curso.horas_reales }})
                                            </td>
                                            <td class="text-center">@{{ curso.ciclo_romano }}</td>

                                            <td class="text-center"><b>@{{ curso.alumnos_2019 }}</b></td>
                                            <td class="text-center"><span v-if="curso.alumnos_2019" data-toggle="tooltip" class="add-tooltip badge badge-default"
                                                      :data-original-title="curso.alumnos_desaprobados_2019 + ' desaprobados de ' + curso.alumnos_2019 + ' matriculados'">@{{ curso.porcentaje_2019 }}%</span>
                                            </td>
                                            <td class="text-center"><b>@{{ curso.alumnos_2020 }}</b></td>
                                            <td class="text-center"><span v-if="curso.alumnos_2020" data-toggle="tooltip" class="add-tooltip badge badge-default"
                                                      :data-original-title="curso.alumnos_desaprobados_2020 + ' desaprobados de ' + curso.alumnos_2020 + ' matriculados'">@{{ curso.porcentaje_2020 }}%</span>
                                            </td>
                                            <td class="text-center"><b>@{{ curso.alumnos_2021 }}</b></td>
                                            <td class="text-center"><span v-if="curso.alumnos_2021" data-toggle="tooltip" class="add-tooltip badge badge-default"
                                                      :data-original-title="curso.alumnos_desaprobados_2021 + ' desaprobados de ' + curso.alumnos_2021 + ' matriculados'">@{{ curso.porcentaje_2021 }}%</span>
                                            </td>
                                            <td class="text-center"><b>@{{ curso.alumnos_2021_2 }}</b></td>
                                            <td class="text-center"><span v-if="curso.alumnos_2021_2" data-toggle="tooltip" class="add-tooltip badge badge-default"
                                                      :data-original-title="curso.alumnos_desaprobados_2021_2 + ' desaprobados de ' + curso.alumnos_2021_2 + ' matriculados'">@{{ curso.porcentaje_2021_2 }}%</span>
                                            </td>

                                            @if (existe_semestre_adelanto() && $semestre->Semestre === semestre_adelanto())
                                                <td class="text-center">@{{ curso.alumnos_prediccion_count }}</td>
                                            @else
                                                <td class="text-center">@{{ curso.alumnos_count }}</td>
                                            @endif
                                            @if ($semestre->tiene_ingresantes)
                                                <td class="text-center">@{{ curso.ingresantes_count }}</td>
                                            @endif
                                            <!--td-- class="text-center">
                                                            <span class="label label-danger" v-if="curso.critico">Crítico</span>
                                                        </-td-->
                                            @if (existe_semestre_adelanto() && $semestre->Semestre === semestre_adelanto())
                                                <td>
                                                    <button v-if="curso.atendible" class="btn btn-xs btn-success"
                                                            @click="eliminarSolicitud(curso)">
                                                        <i class=" fa fa-check"></i> Atendible
                                                    </button>
                                                    <button v-else class="btn btn-xs btn-bordered-danger bord-no"
                                                            @click="solicitarCurso(curso)">
                                                        <i class=" fa fa-edit"></i> No atendible
                                                    </button>
                                                </td>
                                            @endif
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
                escuelas: [],
                escuela_id: '',
                ruta_requerimientos_show: '',
                solo_solicitados: true
            },
            ready: function() {
                $("#panel_cursos").niftyOverlay();
                this.ruta_requerimientos_show = $("#requerimientos_show").val();
            },
            watch: {
                ruta_requerimientos_show: function() {
                    this.obtenerCursos();
                }
            },
            methods: {
                obtenerCursos: function() {
                    $("#panel_cursos").niftyOverlay('show');
                    this.$http.get(this.ruta_requerimientos_show).then(function(response) {
                        this.escuelas = response.data.escuelas;
                        this.cursos = response.data.cursos;
                        $("#panel_cursos").niftyOverlay('hide');
                         this.$nextTick(function() {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                    }).catch(function() {
                        swal('Error', 'No se pudo cargar', 'error');
                        $("#panel_cursos").niftyOverlay('hide');
                    });
                },
                solicitarCurso: function(curso) {
                    $("#panel_cursos").niftyOverlay('show');

                    this.$http.patch(this.ruta_requerimientos_show, {
                        requerimiento_id: curso.requerimiento_id,
                        solicitar: true
                    }).then(function(response) {
                        curso.atendible = response.data.solicitado;
                        curso.requerimiento_id = response.data.requerimiento_id;
                        $("#panel_cursos").niftyOverlay('hide');
                    }).catch(function(response) {
                        swal('Error', response.data ? response.data.mensaje : 'Proceso de requerimientos terminado', 'error');
                        $("#panel_cursos").niftyOverlay('hide');
                    });
                },
                eliminarSolicitud: function(curso) {
                    $("#panel_cursos").niftyOverlay('show');
                    this.$http.patch(this.ruta_requerimientos_show, {
                        requerimiento_id: curso.requerimiento_id,
                        solicitar: false
                    }).then(function(response) {
                        curso.atendible = response.data.solicitado;
                        curso.requerimiento_id = response.data.requerimiento_id;
                        $("#panel_cursos").niftyOverlay('hide');
                    }).catch(function(response) {
                        swal('Error', response.data ? response.data.mensaje : 'Proceso de requerimientos terminado', 'error');
                        $("#panel_cursos").niftyOverlay('hide');
                    });
                }
            }
        })
    </script>
@endsection
