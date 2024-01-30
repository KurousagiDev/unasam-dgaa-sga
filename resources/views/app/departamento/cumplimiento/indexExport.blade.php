@extends('layout.principal')

{{-- Titulo --}}
@section('title')
    <h1 class="page-header text-overflow">Supervisión del cumplimiento de ingreso de notas al SGA</h1>
    <p class="text-light">@{{ departamento.nombre }}</p>
@endsection

{{-- Contenido --}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Semestre @{{ semestre.Semestre }}
                    </h3>
                </div>
                <div class="panel-body" id="panel_cumplimiento_docente">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="text-bold">Departamento académico</label>
                            <select class="form-control" name="departamento_id" id="departamento_id"
                                    v-model="departamento_id">
                                @foreach ($departamentos as $d)
                                    <option value="{{ $d->id }}">{{ $d->nombre }}</option>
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
                            <label>&nbsp;</label><br>
                            <button @click="fetchDocentes('/api/departamento/'+departamento_id+'/cumplimiento_notas?semestre='+semestre_id)"
                                    class="btn btn-default">Seleccionar
                            </button>
                        </div>
                        <div class="col-md-4 text-right pull-right">
                            <label>&nbsp;</label><br>
                            <a class="btn btn-labeled btn-primary fa fa-print "
                               :href="'/departamento/' + departamento_id + '/cumplimiento_notas/' + semestre_id">Imprimir</a>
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
                               value="{{ route('api.departamento.cumplimiento.export', [$departamento_academico, 'semestre' => $semestre]) }}">

                        <div class="col-md-12">
                            <table class="table table-bordered table-hover pad-top" id="docentes_table"
                                   style="font-size: 11px">
                                <thead>
                                    <tr class="bg-gray">
                                        <th class="text-center">Docente</th>
                                        <th class="text-center">Escuela</th>
                                        <th class="text-center">Código</th>
                                        <th class="text-center">Curso</th>
                                        <th class="text-center">Sección</th>
                                        <th class="text-center">Notas ingresadas</th>
                                        <th class="text-center">Notas a ingresar</th>
                                        <th class="text-center">Porcentaje</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(index, docente) in docentes">
                                        <tr v-for="(index2, curso) in docente.cursoprogramado">
                                            <td width="20%" class="text-center text-primary">
                                                @{{ docente.nombre_completo }}
                                            </td>
                                            <td>
                                                @{{ curso.nombre_escuela }}
                                            </td>
                                            <td>
                                                @{{ curso.codigo_curso }}
                                            </td>
                                            <td width="30%">
                                                @{{ curso.nombre_curso }}
                                            </td>
                                            <td>
                                                @{{ curso.seccion }}
                                            </td>
                                            <td> @{{ curso.total_formulas_con_notas }} </td>
                                            <td>@{{ curso.total_formulas }}</td>
                                            <td>@{{ curso.porcentaje }}%</td>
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
{{-- Custom Imports --}}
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
            created: function() {},

            ready: function() {

                $('#btn_cumplimiento_docente').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });
                this.fetchDocentes();
            },
            methods: {
                fetchDocentes: function(url) {
                    var url = url ? url : $("#api_url").val();
                    $('#btn_cumplimiento_docente').niftyOverlay('show');
                    this.$http.get(url).then(function(response) {
                        this.docentes = response.data.docentes;
                        this.semestre = response.data.semestre;
                        this.semestre_id = response.data.semestre.Semestre;
                        this.departamento = response.data.departamento;
                        this.departamento_id = response.data.departamento.id;
                        this.$nextTick(function() {
                            $('[data-toggle="tooltip"]').tooltip();
                        });
                        $('#btn_cumplimiento_docente').niftyOverlay('hide');
                    }).catch(function() {
                        $('#btn_cumplimiento_docente').niftyOverlay('hide');
                    });
                },
                obtenerPorcentaje: function(ingresados, total) {
                    return +((ingresados / total) * 100).toFixed(2);
                },
                obtenerClase: function(ingresados, total) {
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
                notificarDocente: function(docente, motivo, mensaje, url, color) {
                    $('#btn_cumplimiento_docente').niftyOverlay('show');
                    this.$http.post($("#api_url").val(), {
                        motivo: motivo,
                        docente: docente,
                        mensaje: mensaje,
                        url: url,
                        color: color,
                    }).then(function(response) {
                        docente.notificaciones_incumplimiento.push(response.data);
                        $('#btn_cumplimiento_docente').niftyOverlay('hide');
                        this.notify('success', 'Completado', 'Docente notificado por el motivo: ' + motivo);
                    }).catch(function(response) {
                        swal('Error', 'No se pudo guardar', 'error');
                        $('#btn_cumplimiento_docente').niftyOverlay('hide');
                    });
                },
                buscaNotificaciones: function(docente, motivo) {
                    var cont = 0;
                    for (var i in docente.notificaciones_incumplimiento) {
                        var notificacion = docente.notificaciones_incumplimiento[i];
                        if (notificacion.motivo_notificacion == motivo) {
                            cont++;
                        }
                    }
                    return cont;
                },
                textoNotificacion: function(docente, motivo) {
                    var respuesta = this.buscaNotificaciones(docente, motivo) > 0 ? ('Notificado ' + this.buscaNotificaciones(docente, motivo)) :
                        'Notificar';
                    if (respuesta != 'Notificar') {
                        var nuevo_texto = this.buscaNotificaciones(docente, motivo) == 1 ? ' vez anteriormente' : ' veces anteriormente';
                        respuesta = respuesta + nuevo_texto;
                    }
                    return respuesta;
                },
                iniciarTabla: function() {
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

        td,
        th {
            vertical-align: middle !important;
        }
    </style>
@endsection
