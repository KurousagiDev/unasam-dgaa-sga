@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Supervisión del cumplimiento de ingreso de recursos al SGA - {{$semestre}}
        <small>{{$departamento_academico->nombre}}</small>
    </h1>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <div class="panel-control">
                        <button class="btn btn-default" id="btn_cumplimiento_docente"
                                data-target="#panel_cumplimiento_docente" v-on:click="fetchDocentes()"
                                data-toggle="panel-overlay">
                            <i class="fa fa-rotate-right fa-fw"></i> Recargar
                        </button>
                        <a class="btn btn-labeled btn-primary fa fa-print "
                           href="{{route('departamento.cumplimiento.show', [$departamento_academico,'semestre'=>$semestre])}}">Imprimir</a>
                    </div>
                    <h3 class="panel-title">
                        Listado general de docentes
                    </h3>
                </div>
                <div class="panel-body" id="panel_cumplimiento_docente">
                    <div class="row">
                        <input type="hidden" id="api_url"
                               value="{{route('api.departamento.cumplimiento.index', [$departamento_academico,'semestre'=>$semestre])}}">

                        <div class="col-md-12">
                            <table class="table table-bordered table-hover  pad-top" id="docentes_table"
                                   style="font-size: 11px; text-align: center">
                                <thead>
                                <tr class="bg-gray">
                                    <th width="40%">Docente</th>
                                    <th width="10%">Legajo</th>
                                    <th>Sílabo</th>
                                    <th>Fórmula</th>
                                    <th width="10%">40 horas</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="docente in docentes">
                                    <td class="text-left">@{{docente.NombreCompleto}}</td>
                                    <td>
                                        <span v-if="docente.legajo" class="badge badge-mint">Llenado</span>
                                        <span v-else class="badge badge-danger">No llenado</span>
                                    </td>
                                    <td>
                                        @{{ docente.silabo.silabos }}/@{{ docente.silabo.total }}
                                        -
                                        @{{ obtenerPorcentaje(docente.silabo.silabos, docente.silabo.total) }}%
                                        <div class="progress progress-sm">
                                            <div :style="'width:'+ obtenerPorcentaje(docente.silabo.silabos, docente.silabo.total) +'%'"
                                                 class="progress-bar"
                                                 :class="obtenerClase(docente.silabo.silabos, docente.silabo.total)">
                                                @{{obtenerPorcentaje(docente.silabo.silabos, docente.silabo.total)}}
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @{{ docente.silabo.formulas }}/@{{ docente.silabo.total }}
                                        -
                                        @{{ obtenerPorcentaje(docente.silabo.formulas, docente.silabo.total) }}%
                                        <div class="progress progress-sm">
                                            <div :style="'width:'+ obtenerPorcentaje(docente.silabo.formulas, docente.silabo.total) +'%'"
                                                 class="progress-bar"
                                                 :class="obtenerClase(docente.silabo.formulas, docente.silabo.total)">
                                                @{{obtenerPorcentaje(docente.silabo.formulas, docente.silabo.total)}}
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span v-if="docente.actividad_semestral" class="badge badge-mint">Llenado</span>
                                        <span v-else class="badge badge-danger">No llenado</span>
                                    </td>
                                    <td>
                                        <fa-rating glyph="fa-user"></fa-rating>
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
{{--Custom Imports--}}
@section('css')
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                docentes: [],
                docente: {},
                curso: {}

            },
            created: function () {
            },

            ready: function () {

                $('#btn_cumplimiento_docente').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });
                //    $('#docentes_table').DataTable();
                this.fetchDocentes();
            },
            methods: {
                fetchDocentes: function (cursos) {
                    $('#btn_cumplimiento_docente').niftyOverlay('show');
                    this.$http.get($("#api_url").val()).then(function (response) {
                        this.docentes = response.data;
                        $('#btn_cumplimiento_docente').niftyOverlay('hide');
                    }).catch(function () {
                        $('#btn_cumplimiento_docente').niftyOverlay('hide');
                    });
                },
                obtenerPorcentaje: function (ingresados, total) {
                    return (ingresados / total) * 100;
                },
                obtenerClase: function (ingresados, total) {
                    if (this.obtenerPorcentaje(ingresados, total) <= 25) {
                        return 'progress-bar-danger'
                    }
                    if (this.obtenerPorcentaje(ingresados, total) <= 75) {
                        return 'progress-bar-warning'
                    }
                    if (this.obtenerPorcentaje(ingresados, total) <= 100) {
                        return 'progress-bar-success'
                    }
                    return 'progress-bar-pink'
                }
            }
        });
    </script>
@endsection
