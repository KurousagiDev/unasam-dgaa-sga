@extends('layout.principal')
@section('pagetitle', 'Matricula ' . config('settings')->semestre)

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">
        Matricula {{config('settings')->semestre}}
    </h1>
@endsection
{{--Content--}}
@section('content')

    <div class="row">
        <div class="panel panel-bordered-primary" id="app">
            <div class="panel-heading">
                <h2 class="panel-title">{{$alumno->NombreCompleto}}</h2>
                <input type="hidden" id="cursos" value="{{json_encode($cursos_disponibles)}}">
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <h3>Obligatorios</h3>
                        <table class="table table-bordered table-condensed">
                            <thead>
                            <tr>
                                <th>Curso</th>
                                <th>Ciclo</th>
                                <th>Vez</th>
                                <th>Créd.</th>
                                <th>Control</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="curso in cursos | filterBy 'O' in 'tipocurso'" :class="curso.class" v-if="curso.grupos.length > 0">
                                <td>@{{curso.nombre}}</td>
                                <td>@{{curso.ciclito}}</td>
                                <td>@{{curso.vez}}</td>
                                <td>@{{curso.numerocreditos}}</td>
                                <td>
                                    <button v-if="!curso.seleccionado" class="btn btn-mint btn-xs"
                                            v-on:click="asignHorario(curso)">Matricularse
                                    </button>
                                    <button v-else class="btn btn-danger btn-xs" v-on:click="quitarHorario(curso)">
                                        Quitar
                                    </button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h3>Electivos</h3>
                        <table class="table table-bordered table-condensed">
                            <thead>
                            <tr>
                                <th>Curso</th>
                                <th>Ciclo</th>
                                <th>Vez</th>
                                <th>Créd.</th>
                                <th>Control</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="curso in cursos | filterBy 'E' in 'tipocurso'" :class="curso.class" v-if="curso.grupos.length > 0">
                                <td>@{{curso.nombre}}</td>
                                <td>@{{curso.ciclito}}</td>
                                <td>@{{curso.vez}}</td>
                                <td>@{{curso.numerocreditos}}</td>
                                <td>
                                    <button v-if="!curso.seleccionado" class="btn btn-success btn-xs"
                                            v-on:click="asignHorario(curso)">Matricularse
                                    </button>
                                    <button v-else class="btn btn-danger btn-xs" v-on:click="quitarHorario(curso)">
                                        Quitar
                                    </button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <h3>Horario</h3>

                    <div class="col-md-12">
                        <table class="table table-bordered table-condensed">
                            <thead>
                            <tr>
                                <th width="10%">Hora</th>
                                <th width="15%">Lunes</th>
                                <th width="15%">Martes</th>
                                <th width="15%">Miércoles</th>
                                <th width="15%">Jueves</th>
                                <th width="15%">Viernes</th>
                                <th width="15%">Sábado</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="horas in horario">
                                <td>@{{horas.rango}}</td>
                                <td v-for="hora in horas.horas" :class="hora.class" class="text-center"
                                    style="opacity: 0.9;">
                                    @{{hora.curso}}
                                </td>
                            </tr>
                            </tbody>
                        </table>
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
    <script src="{{asset('js/plugins/underscore.js')}}"></script>
    <script>
        new Vue({
            el: '#app',
            data: {
                cursos: [],
                horario: [
                    {
                        rango: '7:00 - 8:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 1}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 16
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 31}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 46
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 61}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 76
                            }]
                    },
                    {
                        rango: '8:00 - 9:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 2}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 17
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 32}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 47
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 62}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 77
                            }]
                    },
                    {
                        rango: '9:00 - 10:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 3}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 18
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 33}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 48
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 63}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 78
                            }]
                    },
                    {
                        rango: '10:00 - 11:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 4}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 19
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 34}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 49
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 64}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 79
                            }]
                    },
                    {
                        rango: '11:00 - 12:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 5}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 20
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 35}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 50
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 65}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 80
                            }]
                    },
                    {
                        rango: '12:00 - 13:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 6}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 21
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 36}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 51
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 66}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 81
                            }]
                    },
                    {
                        rango: '13:00 - 14:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 7}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 22
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 37}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 52
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 67}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 82
                            }]
                    }, {
                        rango: '14:00 - 15:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 8}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 23
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 38}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 53
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 68}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 83
                            }]
                    }, {
                        rango: '15:00 - 16:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 9}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 24
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 39}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 54
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 69}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 84
                            }]
                    }, {
                        rango: '16:00 - 17:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 10}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 25
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 40}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 55
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 70}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 85
                            }]
                    }, {
                        rango: '17:00 - 18:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 11}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 26
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 41}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 56
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 71}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 86
                            }]
                    }, {
                        rango: '18:00 - 19:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 12}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 27
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 42}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 57
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 72}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 87
                            }]
                    }, {
                        rango: '19:00 - 20:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 13}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 28
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 43}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 58
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 73}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 88
                            }]
                    }, {
                        rango: '20:00 - 21:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 14}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 29
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 44}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 59
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 74}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 89
                            }]
                    }, {
                        rango: '21:00 - 22:00',
                        horas: [{class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 15}, {
                            class: '', old_class: '',
                            curso: '',
                            cruce: false, ocupado: false,
                            value: 30
                        },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 45}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 60
                            },
                            {class: '', old_class: '', curso: '', cruce: false, ocupado: false, value: 75}, {
                                class: '', old_class: '',
                                curso: '',
                                cruce: false, ocupado: false,
                                value: 90
                            }]
                    },
                ],
                colores: ['bg-info', 'bg-pink', 'bg-success', 'bg-warning', 'bg-mint', 'bg-info', 'bg-primary', 'bg-purple', 'bg-dark']
            },
            ready: function () {
                var cursos = $("#cursos");
                this.cursos = JSON.parse(cursos.val());

                cursos.remove();
            },
            methods: {
                asignHorario: function (curso) {
                    var grupo = this.getMenoresMatriculados(curso);
                    var cruce = this.setHoras(grupo);
                    if (cruce) {
                        curso.class = 'success';
                        curso.seleccionado = true;
                    }
                },
                quitarHorario: function (curso) {
                    curso.class = '';
                    curso.seleccionado = false;
                    var grupo = this.getMenoresMatriculados(curso);
                    this.quitaHoras(grupo);
                },
                getMenoresMatriculados: function (curso) {
                    return _.min(curso.grupos, function (grupo) {
                        return grupo.matriculados;
                    });
                },
                setHoras: function (curso) {
                    this.limpiaCruces(curso);
                    if (this.checkCruces(curso)) {
                        this.saveHoras(curso, false);
                        return true;
                    }
                    else {
                        this.saveHoras(curso, true);
                        this.notify('danger', 'Error', 'No se puede asignar un cruce de horarios');
                        return false;
                    }
                },
                saveHoras: function (curso, cruce) {
                    var clase = _.sample(this.colores);
                    for (a in curso.horas) {
                        for (i in this.horario) {
                            var rango = this.horario[i];
                            for (j in rango.horas) {
                                var hora = rango.horas[j];
                                if (hora.value == curso.horas[a]) {
                                    if (!hora.ocupado && !cruce) {
                                        hora.class = clase;
                                        hora.old_class = clase;
                                        hora.ocupado = true;
                                        hora.curso = curso.curso + ' [' + curso.seccion + ' - ' + curso.grupo + ']';
                                    }
                                    else {
                                        hora.cruce = true;
                                        hora.class = 'bg-danger';
                                    }
                                }
                            }
                        }
                    }
                },
                checkCruces: function (curso) {
                    var cont = 0;
                    for (a in curso.horas) {
                        for (i in this.horario) {
                            var rango = this.horario[i];
                            for (j in rango.horas) {
                                var hora = rango.horas[j];
                                if (hora.value == curso.horas[a]) {
                                    if (!hora.ocupado) {
                                        cont++;
                                    }
                                }
                            }
                        }
                    }
                    return cont == curso.horas.length;
                },
                limpiaCruces: function (curso) {
                    for (a in curso.horas) {
                        for (i in this.horario) {
                            var rango = this.horario[i];
                            for (j in rango.horas) {
                                var hora = rango.horas[j];
                                if (hora.ocupado) {
                                    hora.class = hora.old_class;
                                    hora.cruce = false;
                                }
                                else {
                                    hora.class = '';
                                    hora.cruce = false;
                                }
                            }
                        }
                    }
                },
                quitaHoras: function (curso) {
                    for (a in curso.horas) {
                        for (i in this.horario) {
                            var rango = this.horario[i];
                            for (j in rango.horas) {
                                var hora = rango.horas[j];
                                if (hora.value == curso.horas[a]) {
                                    hora.class = '';
                                    hora.old_class = '';
                                    hora.cruce = false;
                                    hora.ocupado = false;
                                    hora.curso = '';
                                }
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection