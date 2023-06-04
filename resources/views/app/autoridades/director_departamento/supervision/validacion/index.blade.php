@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Supervisión del cumplimiento de validación de actas - {{$semestre}}
        <small>{{$departamento_academico->nombre}}</small>
    </h1>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <!--div class="panel-control">
                        <button class="btn btn-default" id="btn_cumplimiento_docente"
                                data-target="#panel_cumplimiento_docente" v-on:click="fetchDocentes()"
                                data-toggle="panel-overlay">
                            <i class="fa fa-rotate-right fa-fw"></i> Recargar
                        </button>
                        <a class="btn btn-labeled btn-primary fa fa-print "
                           href="{{route('departamento.cumplimiento.show', [$departamento_academico,'semestre'=>$semestre])}}">Imprimir</a>
                    </div-->
                    <h3 class="panel-title">
                        Listado general de docentes 
                    </h3>
                </div>
                <div class="panel-body" id="panel_cumplimiento_docente">
                    <div class="row">
                        <input type="hidden" id="api_url"
                               value="{{route('api.departamento.actas.index', [$departamento_academico,'semestre'=>$semestre])}}">

                        <div class="col-md-12">
                            <table class="table table-bordered table-hover  pad-top" id="docentes_table"
                                   style="font-size: 11px; text-align: center">
                                <thead>
                                <tr class="bg-gray">
                                    <th width="50%">Docente</th>
                                    <th width="20%">Actas</th>
                                    <th width="15%"></th>
                                    <th width="15%"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <template v-for="docente in docentes">
                                    <tr>
                                        <td class="text-left">
                                            <a target="_blank"
                                               :href="'/trabajador/'+docente.Trabajador">@{{docente.NombreCompleto}}</a>
                                        </td>
                                        <td>
                                            @{{ docente.resumen.actas }}/@{{ docente.resumen.total }}
                                            -
                                            @{{ obtenerPorcentaje(docente.resumen.actas, docente.resumen.total) }}%
                                            <div class="progress progress-sm">
                                                <div :style="'width:'+ obtenerPorcentaje(docente.resumen.actas, docente.resumen.total) +'%'"
                                                     class="progress-bar"
                                                     :class="obtenerClase(docente.resumen.actas, docente.resumen.total)">
                                                    @{{obtenerPorcentaje(docente.resumen.actas, docente.resumen.total)}}
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <button class="btn btn-hover-mint btn-default btn-xs btn-bordered-mint"
                                                    v-if="!docente.viendo_cursos"
                                                    v-on:click="docente.viendo_cursos = !docente.viendo_cursos">
                                                Ver detalles
                                            </button>
                                            <button class="btn btn-mint btn-xs"
                                                    v-if="docente.viendo_cursos"
                                                    v-on:click="docente.viendo_cursos = !docente.viendo_cursos">
                                                Ocultar detalles
                                            </button>
                                        </td>
                                        <td>
                                            <a :href="'/departamento/{{$departamento_academico->id}}/actas/' + docente.Trabajador + '?semestre={{$semestre}}'"
                                               target="_blank"
                                               v-if="docente.resumen.actas == docente.resumen.total"
                                               class="btn btn-hover-primary btn-default btn-xs btn-bordered-primary btn-round btn-labeled fa fa-print">
                                                Imprimir constancia
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="docente.viendo_cursos" class="bg-gray-dark">
                                        <td colspan="4">
                                            <table class="table table-condensed">
                                                <thead class="bg-dark-grey">
                                                <tr>
                                                    <th>Escuela</th>
                                                    <th>Currícula</th>
                                                    <th>Curso</th>
                                                    <th>Nombre</th>
                                                    <th>Estado</th>
                                                    <th>Validado por</th>
                                                    <th>Fecha validación</th>
                                                </tr>
                                                </thead>
                                                <tr v-for="curso in docente.cursos">
                                                    <td class="text-left">@{{ curso.escuela.nombre }}</td>
                                                    <td class="text-left">@{{ curso.Curricula }}</td>
                                                    <td class="text-left">@{{ curso.Curso }}</td>
                                                    <td class="text-left">
                                                        @{{ curso.nombre_curso }}
                                                    </td>
                                                    <td>
                                                        <div class="label label-success" v-if="curso.acta.aprobado">
                                                            Validado
                                                        </div>
                                                        <div class="label label-danger" v-else>No validado</div>
                                                    </td>
                                                    <td class="text-left">
                                                        @{{ curso.acta.usuario_aprueba }}
                                                    </td>
                                                    <td class="text-left">
                                                        @{{ curso.acta.updated_at }}
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </template>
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
                    return +((ingresados / total) * 100).toFixed(2);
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

