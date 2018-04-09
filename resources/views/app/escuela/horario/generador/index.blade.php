@extends('layout.principal')
@section('content')
    @if(user()->administrador())
        <div class="row" id="app">
            <div class="col-md-8">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Generación de horarios</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-8">
                                <p>Está a punto de generar horarios según el siguiente detalle, por favor revise si
                                    todos
                                    los datos son correctos:</p>
                                <h4>Por favor <b>NO CIERRE</b> esta página hasta que el proceso termine.</h4>
                            </div>
                            <div class="col-md-4 text-center" style="vertical-align: middle">
                                <button class="btn btn-bordered-mint btn-hover-mint btn-rounded"
                                        v-on:click="iniciarProgramacion()">Iniciar Programación
                                </button>
                            </div>
                            <input type="hidden" id="ciclos" value="{{$ciclos}}">
                        </div>
                        <div class="row">

                        </div>


                        <hr>

                        <div v-for="(valor, cursos) in ciclos">
                            <div class="row">
                                <h4>Ciclo @{{ ciclos[valor][0]?ciclos[valor][0].ciclo:'-' }}</h4>
                            </div>
                            <div class="row">
                                <table class="table table-condensed table-bordered" style="font-size: 11px">
                                    <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Curso</th>
                                        <th>Ciclo</th>
                                        <th>Secc.</th>
                                        <th>Tipo Hora</th>
                                        <th>Ambientes</th>
                                        <th>Estado</th>
                                    </tr>
                                    </thead>
                                    <tbody class="table">
                                    <tr v-for="(key, curso) in cursos">
                                        <template v-if="cursos[key-1] && key != 0">
                                            <template v-if="curso.codigo_curso != cursos[key-1].codigo_curso">
                                                <td>   @{{curso.codigo_curso}} </td>
                                                <td>   @{{curso.nombre_curso}} </td>
                                                <td>   @{{curso.ciclo}} </td>
                                                <td>   @{{curso.secciones}} </td>
                                            </template>
                                            <td v-else colspan="4">
                                            </td>
                                        </template>
                                        <template v-else>
                                            <td>   @{{curso.codigo_curso}} </td>
                                            <td>   @{{curso.nombre_curso}} </td>
                                            <td>   @{{curso.ciclo}} </td>
                                            <td>   @{{curso.secciones}} </td>
                                        </template>

                                        <td>@{{curso.tipo_hora}}</td>
                                        <td>
                                        <span class="label label-danger" v-on:click="verAmbientes(curso)"
                                              v-if="curso.ambientes&& curso.enforzar_ambiente">@{{curso.ambientes}}</span>
                                        <span class="label label-mint" v-on:click="verAmbientes(curso)"
                                              v-if="curso.ambientes && !curso.enforzar_ambiente">@{{curso.ambientes}}</span>
                                            <span class="label label-info"
                                                  v-if="!curso.ambientes">Sin restricción</span>
                                        </td>
                                        <td>
                                            <span v-if="curso.estado"
                                                  class="label label-bordered-success">Programado</span>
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
            <div class="col-md-4">
                <div class="panel panel-bordered-primary" id="app">
                    <div class="panel-heading">
                        <h3 class="panel-title">Generación automática de horarios
                            <small>{{$escuela->nombre}}</small>
                        </h3>
                    </div>
                    <div class="collapse-in panel-overlay-wrap">
                        <div class="panel-body">
                            <div class="row">
                                <h4>Sobre la generación de horarios</h4>
                            </div>
                            <div class="row">
                                <p>
                                    Este horario autogenerado solo será valido y apto para su publicación, si usted
                                    concluye satisfactoriamente con el proceso de la validación de horarios. Siendo esta
                                    una
                                    propuesta opcional que los directores de escuela pueden optar para evitar
                                    inconvenientes a la hora de programar los horarios.

                                </p>
                                ATENCIÓN
                                <h4>
                                    La función de generación de horarios es experimental y OPCIONAL, al aceptar la
                                    generación de horarios usted acepta tener conocimiento de estas restriciones.
                                </h4>
                            </div>
                            <hr>
                            @if(user()->administrador())
                                <div class="form-group">
                                   <label for="ciclo" class="control-label">Ciclo: </label>
                                   <input type="text" class="form-control" id="ciclo" v-model="ciclo"
                                    placeholder="Ciclo">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @include('app.escuela.horario.generador.index.modal_ambientes')
        </div>
    @else
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel panel-bordered-primary">
                    <div class="panel-body">
                        <div class="col-md-12">
                            <h4><i class="fa fa-warning fa-2x"></i>
                                En estos momentos se está procesando la lista de INGRESANTES 2018-1. LA GENERACIÓN DE
                                HORARIOS SE HABILITARÁ EN BREVE...
                            </h4>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    @endif
@endsection
@section('css')
    <link rel="stylesheet" href="{{asset('css/select2.min.css')}}">
@endsection
@section('js')
    <script src='{{asset('js/plugins/lodash.js')}}'></script>
    <script src="{{asset('js/select2.min.js')}}"></script>
    <script>
        new Vue({
            el: '#app',
            data: {
                ciclos: [],
                curso: {},
                ciclo: 1,
                programando: '',
                progreso: 0,
                ambientes: [],
                ambientes_programados: []
            },
            ready: function () {
                var ciclos = $("#ciclos")
                this.ciclos = JSON.parse(ciclos.val());
                ciclos.remove();
            },
            methods: {
                iniciarProgramacion: function () {
                    var ciclo = this.ciclo;
                    var curso = 0;

                    this.programa(ciclo, curso);
                    this.programando = 'Ciclo: ' + (ciclo) + ', Curso: ' + (curso);

                },
                programa: function (ciclo, curso) {
                    //if (ciclo < 2) {
                    var self = this;
                    this.$http.post('/escuela/{{$escuela->id}}/generador', {
                        curso: this.ciclos[ciclo][curso]
                    }).then(function (response) {
                        Vue.nextTick(function () {
                            if (self.ciclos[ciclo].length == curso + 1) {
                                self.programa(ciclo + 1, 0);
                                self.programando = 'Ciclo: ' + (ciclo + 1) + ', Curso: ' + (1);
                            }
                            else {
                                self.programa(ciclo, curso + 1);
                                self.programando = 'Ciclo: ' + (ciclo) + ', Curso: ' + (curso + 1);
                            }
                            self.ciclos[ciclo][curso].estado = true;
                        });
                    }).catch(function () {
                        alert('Falló');
                    })
                    // }
                },
                getProgreso: function () {
                    var total = 0;
                    for (ciclo in this.ciclos) {
                        var valor = parseInt(_.countBy(this.ciclos[ciclo], function (curso) {
                            return curso.estado ? true : false;
                        }).true);
                        total = total + valor > 0 ? valor : 0;
                    }
                    return total;
                },
                verAmbientes: function (curso) {
                    this.$http.get('/escuela/{{$escuela->id}}/generador/' + curso.id + '/edit').then(function (response) {
                        $("#agregar_ambiente_modal").modal('show');
                        this.ambientes = response.data.ambientes;
                        this.ambientes_programados = response.data.ambientes_programados;
                        this.curso = curso;
                    });
                },
                guardarAmbientes: function (curso) {
                    this.$http.put('/escuela/{{$escuela->id}}/generador/' + curso.id, {
                        ambientes: this.ambientes_programados
                    }).then(function (response) {
                        $("#agregar_ambiente_modal").modal('hide');
                        curso.ambientes = this.ambientes_programados;
                    });
                }
            },
            computed: {
                total: function () {
                    var total = 0;
                    for (ciclo in this.ciclos) {
                        total = total + parseInt(_.countBy(this.ciclos[ciclo], function (ciclo) {
                                    return true;
                                }).true);
                    }
                    return total;
                }
            },
            watch: {
                'ciclos': {
                    handler: function () {
                        this.progreso = this.getProgreso();
                    },
                    deep: true
                }
            }
        });
    </script>
@endsection