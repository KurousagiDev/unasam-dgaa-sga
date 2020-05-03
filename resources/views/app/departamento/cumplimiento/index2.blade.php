@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Supervisión del cumplimiento de ingreso de recursos al SGA</h1>
    <p class="text-light">@{{departamento.nombre}}</p>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Semestre @{{semestre.Semestre}}
                    </h3>
                </div>
                <div class="panel-body" id="panel_cumplimiento_docente">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="text-bold">Departamento académico</label>
                            <select class="form-control" name="departamento_id" id="departamento_id"
                                    v-model="departamento_id">
                                @foreach($departamentos as $d)
                                    <option value="{{$d->id}}">{{$d->nombre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="text-bold">Semestre</label>
                            <select class="form-control" name="semestre" id="semestre"
                                    v-model="semestre_id">
                                @foreach($semestres as $s)
                                    <option value="{{$s->Semestre}}">{{$s->Semestre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label><br>
                            <button @click="fetchDocentes('/api/departamento/'+departamento_id+'/cumplimiento2?semestre='+semestre_id)"
                                    class="btn btn-default">Seleccionar
                            </button>
                        </div>
                        <div class="col-md-4 text-right pull-right">
                            <label>&nbsp;</label><br>
                            <a class="btn btn-labeled btn-primary fa fa-print "
                               :href="'/departamento/'+departamento_id+'/cumplimiento/'+semestre_id">Imprimir</a>
                            <button class="btn btn-default" id="btn_cumplimiento_docente"
                                    data-target="#panel_cumplimiento_docente" @click="fetchDocentes()"
                                    data-toggle="panel-overlay">
                                <i class="fa fa-rotate-right fa-fw"></i> Por defecto
                            </button>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-8">
                            <h4>Cursos</h4>
                        </div>
                        <div class="col-md-4 text-right">
                            <button class="btn btn-default" @click="iniciarTabla">Opciones de exportación</button>
                        </div>
                    </div>
                    <div class="row">
                        <input type="hidden" id="api_url"
                               value="{{route('api.departamento.cumplimiento.index2', [$departamento_academico,'semestre'=>$semestre])}}">

                        <div class="col-md-12">
                            <table class="table table-bordered table-hover pad-top table-condensed" id="docentes_table"
                                   style="font-size: 11px; text-align: center">
                                <thead>
                                <tr class="bg-gray">
                                    <th>Tipo de indicador:</th>
                                    <th>Director de Escuela</th>
                                    <th colspan="5">Director de Departamento académico</th>
                                    <th colspan="6">Coordinador de nivelación</th>
                                </tr>
                                <tr class="bg-gray">
                                    <th width="20%">Docente</th>

                                    <th width="8%">Sílabos <br>validados</th>

                                    <th width="6%" class="text-center">Legajo</th>
                                    <th width="8%" class="text-center">Sílabo</th>
                                    <th width="8%" class="text-center">Fórmula</th>
                                    <th width="8%" class="text-center">Registro <br> de notas</th>
                                    <th width="6%" class="text-center">Plan de <br>acción <br>semanal</th>

                                    <th>Descripción <br>Didáctica</th>
                                    <th>Calidad <br>de los <br> contenidos</th>
                                    <th>Interactividad</th>
                                    <th>Motivación</th>
                                    <th>Capacidad <br>para generar <br>aprendizaje</th>
                                    <th>Formato <br>y diseño</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="docente in docentes">
                                    <td class="text-left">
                                        <a target="_blank"
                                           :href="'/trabajador/'+docente.codigo">@{{docente.nombre_completo}}</a>
                                    </td>

                                    <td class="no-bord-rgt">
                                        @{{ docente.silabos_validados }}/@{{ docente.cursos }}
                                        -
                                        @{{ obtenerPorcentaje(docente.silabos_validados, docente.cursos) }}%
                                        <div class="progress progress-sm">
                                            <div :style="'width:'+ obtenerPorcentaje(docente.silabos_validados, docente.cursos) +'%'"
                                                 class="progress-bar"
                                                 :class="obtenerClase(docente.silabos_validados, docente.cursos)">
                                                @{{obtenerPorcentaje(docente.silabos_validados, docente.cursos)}}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="no-bord-rgt">
                                        <span v-if="docente.legajo" class="badge badge-mint">Llenado</span>
                                        <span v-else class="badge badge-danger">No llenado</span>
                                    </td>
                                    <td class="no-bord-rgt">
                                        @{{ docente.silabos }}/@{{ docente.cursos }}
                                        -
                                        @{{ obtenerPorcentaje(docente.silabos, docente.cursos) }}%
                                        <div class="progress progress-sm">
                                            <div :style="'width:'+ obtenerPorcentaje(docente.silabos, docente.cursos) +'%'"
                                                 class="progress-bar"
                                                 :class="obtenerClase(docente.silabos, docente.cursos)">
                                                @{{obtenerPorcentaje(docente.silabos, docente.cursos)}}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="no-bord-rgt">
                                        @{{ docente.formulas }}/@{{ docente.cursos }}
                                        -
                                        @{{ obtenerPorcentaje(docente.formulas, docente.cursos) }}%
                                        <div class="progress progress-sm">
                                            <div :style="'width:'+ obtenerPorcentaje(docente.formulas, docente.cursos) +'%'"
                                                 class="progress-bar"
                                                 :class="obtenerClase(docente.formulas, docente.cursos)">
                                                @{{obtenerPorcentaje(docente.formulas, docente.cursos)}}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="no-bord-rgt">
                                        @{{ docente.notas }}/@{{ docente.cursos }}
                                        -
                                        @{{ obtenerPorcentaje(docente.notas, docente.cursos) }}%
                                        <div class="progress progress-sm">
                                            <div :style="'width:'+ obtenerPorcentaje(docente.notas, docente.cursos) +'%'"
                                                 class="progress-bar"
                                                 :class="obtenerClase(docente.notas, docente.cursos)">
                                                @{{obtenerPorcentaje(docente.notas, docente.cursos)}}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="no-bord-rgt">
                                        <span v-if="docente.actividad_semestral" class="badge badge-mint">Llenado</span>
                                        <span v-else class="badge badge-danger">No llenado</span>
                                    </td>

                                    <td>
                                        <span class="label" :class="'label-'+docente.didactica.color"> @{{ docente.didactica.calificacion }}</span>
                                    </td>
                                    <td>
                                        <span class="label" :class="'label-'+docente.calidad.color"> @{{ docente.calidad.calificacion }}</span>
                                    </td>
                                    <td>
                                        <span class="label" :class="'label-'+docente.interactividad.color"> @{{ docente.interactividad.calificacion }}</span>
                                    </td>
                                    <td>
                                        <span class="label" :class="'label-'+docente.motivacion.color"> @{{ docente.motivacion.calificacion }}</span>
                                    </td>
                                    <td>
                                        <span class="label" :class="'label-'+docente.capacidad.color"> @{{ docente.capacidad.calificacion }}</span>
                                    </td>
                                    <td>
                                        <span class="label" :class="'label-'+docente.formato.color"> @{{ docente.formato.calificacion }}</span>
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
@section('js')
    <script>
        new Vue({
            el: '#container',
            data: {
                docentes: [],
                docente: {},
                curso: {},
                departamento: {},
                departamento_id: '',
                semestre_id: '',
                semestre: {}
            },
            created: function () {
            },

            ready: function () {

                $('#btn_cumplimiento_docente').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });
                this.fetchDocentes();
            },
            methods: {
                fetchDocentes: function (url) {
                    var url = url ? url : $("#api_url").val();
                    $('#btn_cumplimiento_docente').niftyOverlay('show');
                    this.$http.get(url).then(function (response) {
                        this.docentes = response.data.docentes;
                        this.semestre = response.data.semestre;
                        this.semestre_id = response.data.semestre.Semestre;
                        this.departamento = response.data.departamento;
                        this.departamento_id = response.data.departamento.id;
                        this.$nextTick(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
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
                },
                notificarDocente: function (docente, motivo, mensaje, url, color) {
                    $('#btn_cumplimiento_docente').niftyOverlay('show');
                    this.$http.post($("#api_url").val(), {
                        motivo: motivo,
                        docente: docente,
                        mensaje: mensaje,
                        url: url,
                        color: color,
                    }).then(function (response) {
                        docente.notificaciones_incumplimiento.push(response.data);
                        $('#btn_cumplimiento_docente').niftyOverlay('hide');
                        this.notify('success', 'Completado', 'Docente notificado por el motivo: ' + motivo);
                    }).catch(function (response) {
                        swal('Error', 'No se pudo guardar', 'error');
                        $('#btn_cumplimiento_docente').niftyOverlay('hide');
                    });
                },
                buscaNotificaciones: function (docente, motivo) {
                    var cont = 0;
                    for (var i in docente.notificaciones_incumplimiento) {
                        var notificacion = docente.notificaciones_incumplimiento[i];
                        if (notificacion.motivo_notificacion == motivo) {
                            cont++;
                        }
                    }
                    return cont;
                },
                textoNotificacion: function (docente, motivo) {
                    var respuesta = this.buscaNotificaciones(docente, motivo) > 0 ? ('Notificado ' + this.buscaNotificaciones(docente, motivo)) : 'Notificar';
                    if (respuesta != 'Notificar') {
                        var nuevo_texto = this.buscaNotificaciones(docente, motivo) == 1 ? ' vez anteriormente' : ' veces anteriormente';
                        respuesta = respuesta + nuevo_texto;
                    }
                    return respuesta;
                },
                iniciarTabla: function () {
                    $("#docentes_table").DataTable();
                }
            }
        });
    </script>
@endsection
@section('css')
    <style>
        .no-bord-lft {
            border-left-width: 0 !important;
        }

        .no-bord-rgt {
            border-right-width: 0 !important;
        }

        td, th {
            text-align: center;
            vertical-align: middle !important;
        }

        .bg-pink {
            color: #FFF !important;
        }
    </style>
@endsection