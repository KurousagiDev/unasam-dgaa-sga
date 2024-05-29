@extends('layout.principal')
@section('pagetitle', 'Reporte de cumplimiento de ingreso de notas por fecha')
{{-- Titulo --}}
@section('title')
    <h1 class="page-header text-overflow">Supervisión del cumplimiento de ingreso de recursos al SGA</h1>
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
                            <button @click="fetchDocentes('/api/departamento/cumplimiento_notas?semestre='+semestre_id)"
                                    class="btn btn-default">Seleccionar
                            </button>
                        </div>
                        <div class="col-md-4 text-right pull-right">
                            <label>&nbsp;</label><br>
                            <a class="btn btn-labeled btn-primary fa fa-print "
                               :href="'/departamento/cumplimiento/' + semestre_id">Imprimir</a>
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
                            <h4>Reporte por docente</h4>
                        </div>
                    </div>
                    <div class="row">
                        <input type="hidden" id="api_url"
                               value="{{ route('api.departamento.cumplimiento.notas_todo', ['semestre' => $semestre]) }}">

                        <div class="col-md-12">
                            <table class="table table-bordered table-hover pad-top" id="docentes_table"
                                   style="font-size: 11px">
                                <thead>
                                    <tr class="bg-gray">
                                        <th class="text-center">Departamento</th>
                                        <th class="text-center">Docente</th>
                                        <th class="text-center">Porcentaje de cumplimiento</th>
                                        <th class="text-center">Total de formulas a las que debió ingresar notas</th>
                                        <th class="text-center">Total de formulas en las que ingresó notas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(index, docente) in docentes">
                                        <td>@{{ docente.departamento.nombre }}</td>
                                        <td>@{{ docente.nombre_completo }}</td>
                                        <td class="text-center">@{{ docente.porcentaje }}%</td>
                                        <td class="text-center">@{{ docente.total_formulas }}</td>
                                        <td class="text-center">@{{ docente.total_formulas_con_notas }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <h4>Reporte por curso</h4>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-12">
                            <table class="table table-bordered table-hover pad-top" id="docentes_table2"
                                   style="font-size: 11px">
                                <thead>
                                    <tr class="bg-gray">
                                        <th class="text-center">Departamento</th>
                                        <th class="text-center">Docente</th>
                                        <th class="text-center">Escuela</th>
                                        <th class="text-center">Curso</th>
                                        <th class="text-center">Porcentaje de cumplimiento</th>
                                        <th class="text-center">Total de formulas a las que debió ingresar notas</th>
                                        <th class="text-center">Total de formulas en las que ingresó notas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(index, docente) in docentes">
                                        <tr v-for="(index2, curso) in docente.cursoprogramado">
                                            <td>@{{ docente.departamento.nombre }}</td>
                                            <td>@{{ docente.nombre_completo }}</td>
                                            <td>@{{ curso.nombre_escuela }}</td>
                                            <td>@{{ curso.nombre_curso }}</td>
                                            <td class="text-center">@{{ curso.porcentaje }}%</td>
                                            <td class="text-center">@{{ curso.total_formulas }}</td>
                                            <td class="text-center">@{{ curso.total_formulas_con_notas }}</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <h4>Reporte por variable</h4>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-12">
                            <table class="table table-bordered table-hover pad-top" id="docentes_table3"
                                   style="font-size: 11px">
                                <thead>
                                    <tr class="bg-gray">
                                        <th class="text-center">Departamento</th>
                                        <th class="text-center">Docente</th>
                                        <th class="text-center">Escuela</th>
                                        <th class="text-center">Curso</th>
                                        <th class="text-center">Variable</th>
                                        <th class="text-center">Descripción</th>
                                        <th class="text-center">Fecha programada</th>
                                        <th class="text-center">Debió ingresar notas</th>
                                        <th class="text-center">Ingresó notas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(index, docente) in docentes">
                                        <template v-for="(index2, curso) in docente.cursoprogramado">
                                            <tr v-for="formula in curso.formulas_ingresables">
                                                <td>@{{ docente.departamento.nombre }}</td>
                                                <td>@{{ docente.nombre_completo }}</td>
                                                <td>@{{ curso.nombre_escuela }}</td>
                                                <td>@{{ curso.nombre_curso }}</td>
                                                <td>@{{ formula.variable }}</td>
                                                <td>@{{ formula.descripcion }}</td>
                                                <td>@{{ formula.fecha_programada }}</td>
                                                <td class="text-center">@{{ formula.es_en_el_futuro ? 'No' : 'Sí' }}</td>
                                                <td class="text-center" v-if="!formula.es_en_el_futuro">@{{ formula.notas_ingresadas_count > 0 ? 'Sí' : 'No' }}</td>
                                                <td v-else></td>
                                            </tr>
                                        </template>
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
                        this.$nextTick(function() {
                            $('[data-toggle="tooltip"]').tooltip();
                            this.iniciarTabla();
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
                    $("#docentes_table2").DataTable();
                    $("#docentes_table3").DataTable();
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
