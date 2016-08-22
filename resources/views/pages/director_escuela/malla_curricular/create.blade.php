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
                    <input type="hidden" id="cursos" value="{{$cursos}}">
                    <h4>Datos generales</h4>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="numero_resolucion" class="control-label">Número de resolucion: </label>
                                <input type="text" class="form-control" id="numero_resolucion"
                                       v-model="numero_resolucion"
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
                               <textarea type="text" class="form-control" id="parte_resolutiva" rows="5"
                                         v-model="parte_resolutiva"
                                         placeholder="Parte resolutiva"></textarea>
                            </div>
                        </div>
                    </div>
                    <h4>
                        Cursos
                    </h4>
                    <table class="table table-bordered table-condensed" style="width: 100%">
                        <thead class="bg-gray-dark text-white">
                        <tr>
                            <th width="5%" rowspan="2">Ciclo</th>
                            <th width="10%" rowspan="2">Código</th>
                            <th width="30%" rowspan="2">Nombre del Curso</th>
                            <th width="10%" rowspan="2">Créditos</th>
                            <th width="45%" colspan="2">Horas Lectivas</th>
                        </tr>
                        <tr>
                            <th>Teoría</th>
                            <th>Práctica</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="curso in cursos | orderBy 'valor'">
                            <td>@{{ curso.Ciclo }}</td>
                            <td>@{{ curso.Curso }}</td>
                            <td>
                                @if(user()->administrador())
                                    <div class="form-group mar-no pad-no">
                                        <input type="text" class="form-control" v-model="curso.Nombre"
                                               placeholder="Nombre">
                                    </div>
                                @else
                                    @{{ curso.Nombre }}
                                @endif
                            </td>
                            <td>
                                @{{ curso.NumeroCreditos }}
                            </td>
                            <td>
                                @{{ curso.HorasTeoria }}
                                @if(user()->administrador())
                                    <div class="form-group pad-no mar-no">
                                        <input type="number" class="form-control" v-model="curso.HorasTeoria">
                                    </div>
                                @else
                                    @{{curso.HorasTeoria  }}
                                @endif
                            </td>
                            <td>
                                @if(user()->administrador())
                                    <div class="form-group pad-no mar-no">
                                        <input type="number" class="form-control" v-model="curso.HorasPractica">
                                    </div>
                                @else
                                    @{{curso.HorasPractica  }}
                                @endif
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="row">

                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <button type="button" class="btn btn-primary btn-icon"
                                    id="select_all_programas"
                                    v-on:click="saveMalla()">
                                <i class="fa fa-save"></i>
                                <span>Guardar y validar Malla Curricular</span>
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
                numero_resolucion: '',
                fecha_resolucion: '',
                parte_resolutiva: '',
                cursos: []
            },
            ready: function () {
                var cursos = $("#cursos");
                this.cursos = JSON.parse(cursos.val());
                cursos.remove();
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
                    var self = this;
                    bootbox.confirm("¿Confirma que está es su curricula actual y vigente? Esta acción valida la currícula actual y la autoriza para la programación de carga ", function (result) {
                        if (result) {
                            self.$http.patch('./', self.$data).then(function () {
                                self.notify('success', 'Completado', 'Cambios Guardados');
                            });
                        }
                        else {
                            $('#submitButton').niftyOverlay('hide');
                            self.notify('warning', 'No guardado', 'Cancelado');
                        }
                    });

                }
            }
        });
    </script>
@endsection

