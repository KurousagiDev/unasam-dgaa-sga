@extends('layout.principal')
@section('content')
    <div class="row" id="app">
        <div class="col-md-8">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Generación de horarios</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-8">
                            <p>Está a punto de generar horarios según el siguiente detalle, por favor revise si todos
                                los datos son correctos:</p>
                        </div>
                        <div class="col-md-4 text-center" style="vertical-align: middle">
                            <button class="btn btn-bordered-mint btn-hover-mint btn-rounded"
                                    v-on:click="iniciarProgramacion()">Iniciar Programación
                            </button>
                        </div>
                        <input type="hidden" id="ciclos" value="{{$ciclos}}">
                    </div>
                    <pre>
                        @{{ programando | json }}
                    </pre>

                    <hr>

                    <div v-for="(valor, cursos) in ciclos">
                        <div class="row">
                            <h4>Ciclo @{{ ciclos[valor][0]?ciclos[valor][0].Ciclo:'-' }}</h4>
                        </div>
                        <div class="row">
                            <table class="table table-condensed table-bordered" style="font-size: 11px">
                                <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Curso</th>
                                    <th>Ciclo</th>
                                    <th>Secc.</th>
                                    <th>Gr.</th>
                                    <th>Tipo Hora</th>
                                    <th>Pref. Ambiente</th>
                                    <th>Pref. Horario</th>
                                    <th>Estado</th>
                                </tr>
                                </thead>
                                <tbody class="table">
                                <tr v-for="(key, curso) in cursos">
                                    <template v-if="cursos[key-1] && key != 0">
                                        <template v-if="curso.Curso != cursos[key-1].Curso">
                                            <td>   @{{curso.Curso}} </td>
                                            <td>   @{{curso.Nombre}} </td>
                                            <td>   @{{curso.Ciclo}} </td>
                                        </template>
                                        <td v-else colspan="3">
                                        </td>
                                    </template>
                                    <template v-else>
                                        <td>   @{{curso.Curso}} </td>
                                        <td>   @{{curso.Nombre}} </td>
                                        <td>   @{{curso.Ciclo}} </td>
                                    </template>

                                    <td>@{{curso.Seccion}} </td>
                                    <td>@{{curso.Grupo}} </td>
                                    <td>@{{curso.TipoHora}}</td>
                                    <td>
                                        <span class="label label-danger"
                                              v-if="curso.TienePreferenciaAmbiente == 1">
                                            Sí
                                        </span>
                                          <span class="label label-success"
                                                v-if="curso.TienePreferenciaAmbiente == 0">
                                            No
                                        </span>
                                    </td>
                                    <td>
                                        <span class="label label-danger"
                                              v-if="curso.TienePreferenciaHorario == 1">
                                            Sí
                                        </span>
                                          <span class="label label-success"
                                                v-if="curso.TienePreferenciaHorario == 0">
                                            No
                                        </span>
                                    </td>
                                    <td>
                                        <span v-if="curso.estado" class="label label-bordered-success">Programado</span>
                                        <span v-else class="label label-bordered-danger">No programado</span>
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
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                ciclos: [],
                programando: ''
            },
            ready: function () {
                var ciclos = $("#ciclos")
                this.ciclos = JSON.parse(ciclos.val());
            },
            methods: {
                iniciarProgramacion: function () {
                    var ciclo = 1;
                    var curso = 0;

                    this.programa(ciclo, curso);
                    this.programando = 'Ciclo: ' + (ciclo) + ', Curso: ' + (curso);

                },
                programa: function (ciclo, curso) {
                    //if (ciclo < 2) {
                    var self = this;
                    this.$http.post('/chorario', {
                        curso: this.ciclos[ciclo][curso],
                        semestre: '{{$semestre}}'
                    }).then(function (response) {
                        Vue.nextTick(function () {
                            if (self.ciclos[ciclo].length == curso + 1) {
                                self.programa(ciclo + 1, 0);
                                self.programando = 'Ciclo: ' + (ciclo + 1) + ', Curso: ' + (1);
                            }
                            else {
                                self.programa(ciclo, curso);
                                self.programando = 'Ciclo: ' + (ciclo) + ', Curso: ' + (curso);
                                curso = curso+1;
                            }
                            self.ciclos[ciclo][curso].estado = true;
                        });
                    }).catch(function () {
                        alert('Falló');
                    })
                    // }
                }
            }
        });
    </script>
@endsection