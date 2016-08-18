@extends('layout.principal')
@section('pagetitle', 'Malla Curricular')

{{--Content--}}
@section('content')
    <div class="row">
        <div class="panel panel-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">
                    Malla curriculas y créditos académicos
                </h3>
            </div>
            <div class="panel-body">
                <form action="" method="POST" v-on:submit.prevent>
                    {{csrf_field()}}
                    <input type="hidden" id="token" value="{{csrf_token()}}">
                    <h4>Datos generales</h4>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control_label" for="fecha_actualizacion">
                                    Fecha de actualización de la malla curricular:
                                </label>
                                <input class="form-control" type="text" id="fecha_actualizacion"
                                       v-model="fecha_actualizacion" name="fecha_actualizacion" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control_label" for="duracion_anios">
                                    Duración en años:
                                </label>
                                <input class="form-control" type="number" min="0"
                                       value="{{round($escuela->duracion_semestres/2)}}" id="duracion_anios"
                                       name="duracion_anios"
                                       v-model="duracion_anios" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control_label" for="duracion_semestres">
                                    Duración en semestres:
                                </label>
                                <input class="form-control" type="number" min="0"
                                       value="{{$escuela->duracion_semestres}}"
                                       id="duracion_semestres" name="duracion_semestres" v-model="duracion_semestres"
                                       required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control_label" for="valor_credito_teoria">
                                    Valor del credito acádemico en horas de teoría:
                                </label>
                                <input class="form-control" min="0" value="2" type="number" id="valor_credito_teoria"
                                       name="valor_credito_teoria" v-model="valor_credito_teoria" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control_label" for="valor_credito_practica">
                                    Valor del credito acádemico en horas de práctica:
                                </label>
                                <input class="form-control" min="0" value="1" type="number" id="valor_credito_practica"
                                       name="valor_credito_practica" v-model="valor_credito_practica" required>
                            </div>
                        </div>
                    </div>
                    <h4>
                        Cursos
                    </h4>
                    <table class="table table-bordered table-condensed">
                        <thead class="bg-gray-dark text-white">
                        <tr>
                            <th rowspan="4">Periodo</th>
                            <th rowspan="4">Nombre del Curso</th>
                            <th rowspan="4">Curso general</th>
                            <th rowspan="4">Educación a distancia</th>
                            <th colspan="2">Horas Lectivas</th>
                            <th rowspan="2">Control</th>
                        </tr>
                        <tr>
                            <th>Teoría</th>
                            <th>Práctica</th>
                        </tr>
                        </thead>
                        <tbody>
                        <template v-for="(index2, periodo) in parseInt(duracion_semestres)">
                            <tr v-for="(index, curso) in getCursos(periodo)">
                                <td v-if="index==0" :rowspan="getPeriodoLength(periodo)">
                                    @{{ periodo + 1 }}
                                    <hr>
                                    <button type="button"
                                            class="btn btn-success text-white bg-teal-dark btn-xs btn-icon"
                                            v-on:click="addCurso(periodo)"
                                            id="select_all_programas">
                                        <i class="fa fa-plus"></i>
                                        <span>Agregar curso</span>
                                    </button>
                                </td>
                                <td style="padding: 3px;vertical-align: middle;" class="text-center">
                                    <div class="form-group m-a-0">
                                        <input type="text" class="form-control" v-model="curso.nombre" disabled>
                                    </div>
                                </td>
                                <td style="padding: 3px;vertical-align: middle;" class="text-center">
                                    <div class="cs-radio m-a-0" style="display: inline;">
                                        <input type="radio" v-model="curso.curso_general"
                                               :name="'curso_general_'+index+'_'+index2"
                                               :id="'curso_general_'+index+'_1'+index2" value="1">
                                        <label :for="'curso_general_'+index+'_1'+index2">Sí</label>
                                    </div>
                                    <div class="cs-radio m-a-0" style="display: inline;">
                                        <input type="radio" v-model="curso.curso_general"
                                               :name="'curso_general_'+index+'_'+index2"
                                               :id="'curso_general_'+index+'_0'+index2" value="0">
                                        <label :for="'curso_general_'+index+'_0'+index2">No</label>
                                    </div>
                                </td>
                                <td style="padding: 3px;vertical-align: middle;" class="text-center">
                                    <div class="cs-radio m-b" style="display: inline;">
                                        <input type="radio" v-model="curso.curso_distancia"
                                               :name="'curso_distancia_'+index+'_'+index2"
                                               :id="'curso_distancia_'+index+'_1'+index2" value="1">
                                        <label :for="'curso_distancia_'+index+'_1'+index2">Sí</label>
                                    </div>
                                    <div class="cs-radio m-b" style="display: inline;">
                                        <input type="radio" v-model="curso.curso_distancia"
                                               :name="'curso_distancia_'+index+'_'+index2"
                                               :id="'curso_distancia_'+index+'_0'+index2" value="0">
                                        <label :for="'curso_distancia_'+index+'_0'+index2">No</label>
                                    </div>
                                </td>
                                <td style="padding: 3px;vertical-align: middle;" class="text-center">
                                    <div class="form-group m-a-0">
                                        <input type="text" class="form-control" v-model="curso.horas_teoria"
                                               placeholder="Horas teoria">
                                    </div>
                                </td>
                                <td style="padding: 3px;vertical-align: middle;" class="text-center">
                                    <div class="form-group m-a-0">
                                        <input type="text" class="form-control" v-model="curso.horas_practica"
                                               placeholder="Horas teoria">
                                    </div>
                                </td>
                                <td style="vertical-align: middle;" class="text-center">
                                    <button v-if="getCursos(periodo).length>1" type="button"
                                            class="btn btn-danger btn-xs btn-icon"
                                            v-on:click="eliminarCurso(curso)"
                                            id="select_all_programas">
                                        <i class="fa fa-remove"></i>
                                        <span>Eliminar</span>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        </tbody>
                    </table>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="numero_resolucion" class="control-label">Número de resolucion: </label>
                                <input type="text" class="form-control" id="numero_resolucion" v-model="numero_resolucion"
                                       placeholder="Numero_resolucion" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                               <label for="fecha_resolucion" class="control-label">Fecha de resolucion: </label>
                               <input type="date" class="form-control" id="fecha_resolucion" v-model="fecha_resolucion"
                                placeholder="Fecha_resolucion" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                               <label for="parte_resolutiva" class="control-label">Parte resolutiva: </label>
                               <textarea type="text" class="form-control" id="parte_resolutiva" v-model="parte_resolutiva"
                                placeholder="Parte resolutiva"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <button type="button" class="btn btn-primary btn-icon"
                                    id="select_all_programas"
                                    v-on:click="saveMalla()">
                                <i class="fa fa-save"></i>
                                <span>Guardar</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/bootbox.js')}}"></script>
    <script src="{{asset('js/plugins/underscore.js')}}"></script>

    <script>
        new Vue({
            el: '#app',
            data: {
                fecha_actualizacion: '1900-01-01',
                duracion_semestres: '',
                duracion_anios: '',
                valor_credito_teoria: 2,
                valor_credito_practica: 1,
                cursos: []
            },
            methods: {
                getPeriodoLength: function (periodo) {
                    var cont = 0;
                    for (var i in this.cursos) {
                        if (this.cursos[i].periodo == periodo + 1) {
                            cont++;
                        }
                    }
                    return cont;
                },
                getCursos: function (periodo) {

                    var cursos = _.filter(this.cursos, function (curso) {
                        return curso.periodo == periodo + 1;
                    });
                    if (cursos.length == 0) {
                        return this.cursos.push({
                            periodo: periodo + 1,
                            nombre: '',
                            curso_general: 0,
                            curso_distancia: 0,
                            horas_teoria: 0,
                            horas_practica: 0
                        });
                    }
                    return cursos;
                },
                addCurso: function (periodo) {
                    this.cursos.push({
                        periodo: periodo + 1,
                        nombre: '',
                        curso_general: 0,
                        curso_distancia: 0,
                        horas_teoria: 0,
                        horas_practica: 0
                    });
                },
                eliminarCurso: function (curso) {
                    this.cursos.$remove(curso);
                },
                saveMalla: function () {
                    this.$http.post('./', this.$data);
                }
            }
        });
    </script>
@endsection