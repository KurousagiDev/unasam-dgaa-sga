@extends('layout.principal')

@section('pagetitle', 'Horario - ' . $escuela->abreviatura)
@section('title')
    <h1 class="page-header text-overflow">Programación de horarios - {{$escuela->nombre}}</h1>
@endsection
@section('content')
    <div id="app">
        <div v-for="ciclo in ciclos">
            <div class="row" v-for="horario in ciclo.horarios">
                <div class="col-md-8">
                    <div class="panel panel-bordered-primary">
                        <div class="panel-heading">
                            <div class="panel-control">
                                <button @click="toggleMostrar()" class="btn btn-default btn-labeled">
                                <i class="pli-data-search"></i> Mostrar</button>
                                <span v-if="mostrar_horarios" class="label label-success">Viendo horarios</span>
                                <span v-if="!mostrar_horarios" class="label label-danger">Horarios ocultos</span>
                            </div>
                            <h3 class="panel-title">
                                Ciclo: @{{ciclo.ciclo}}
                            </h3>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-xs-8">
                                    <h3>Horarios
                                        <small>{{$semestre->Semestre}}</small>
                                    </h3>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xs-12">
                                    <h4>Seccion: @{{horario.seccion}}</h4>
                                </div>
                            </div>
                            <div class="row" style="page-break-after: always">
                                <table class="table table-bordered table-condensed"
                                       style="border-color: #7f7f7f; font-size: 11px">
                                    <thead>
                                    <tr>
                                        <th style="border-color: #7f7f7f"><b>Nro</b></th>
                                        <th style="border-color: #7f7f7f">&nbsp;&nbsp;</th>
                                        <th style="border-color: #7f7f7f"><b>Código</b></th>
                                        <th style="border-color: #7f7f7f"><b>Curso</b></th>
                                        <th style="border-color: #7f7f7f"><b>Docente</b></th>
                                        <th style="border-color: #7f7f7f"><b>Cre</b></th>
                                        <th style="border-color: #7f7f7f"><b>Ht</b></th>
                                        <th style="border-color: #7f7f7f"><b>Hp</b></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(key, cabecera) in horario.cabecera">
                                        <td :style="'background:'+cabecera.codigo">@{{key+1}}</td>
                                        <td :style="'background:'+cabecera.codigo"></td>
                                        <td style="border-color: #7f7f7f">@{{cabecera.curso }}</td>
                                        <td style="border-color: #7f7f7f">
                                            <a href="#" @click.prevent="fetchCurso(cabecera, horario)">
                                                @{{cabecera.nombrecurso }}
                                            </a>
                                        </td>
                                        <td style="border-color: #7f7f7f">
                                            <a href="#" @click.prevent="fetchCurso(cabecera, horario)">
                                                @{{cabecera.nombrecompleto }}
                                            </a>
                                        </td>
                                        <td style="border-color: #7f7f7f">@{{cabecera.creditos }}</td>
                                        <td style="border-color: #7f7f7f">@{{cabecera.horasteoria }}</td>
                                        <td style="border-color: #7f7f7f">@{{cabecera.horaspractica }}</td>
                                    </tr>
                                    </tbody>
                                </table>
                                <br>
                                <table class="table table-bordered table-condensed"
                                       style="border-color: #7f7f7f; font-size: 11px">
                                    <thead>
                                    <tr>
                                        <th class="text-center" style="border-color: #7f7f7f">Hora</th>
                                        <th class="text-center" style="border-color: #7f7f7f">Lunes</th>
                                        <th class="text-center" style="border-color: #7f7f7f">Martes</th>
                                        <th class="text-center" style="border-color: #7f7f7f">Miércoles</th>
                                        <th class="text-center" style="border-color: #7f7f7f">Jueves</th>
                                        <th class="text-center" style="border-color: #7f7f7f">Viernes</th>
                                        <th class="text-center" style="border-color: #7f7f7f">Sábado</th>
                                        <th class="text-center" style="border-color: #7f7f7f">Domingo</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(index, cuerpo) in horario.cuerpo">
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+ cuerpo.horario.substring(0,7)">@{{cuerpo.horario}}
                                        </td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+ cuerpo.lunes.substring(0,7)">@{{cuerpo.lunes.substring(7) }}
                                            <div v-if="horario.horario_docente.length>0 && mostrar_horarios == true">
                                                <span class="label label-danger"
                                                      v-if="horario.horario_docente[index].lunes != '#FFFFFF'">@{{ horario.horario_docente[index].lunes.substring(7)}}</span>
                                            </div>
                                            <div v-if="horario.horario_ambiente.length>0 && mostrar_horarios == true">
                                                <span class="label label-mint"
                                                      v-if="horario.horario_ambiente[index].lunes != '#FFFFFF'"
                                                      :title="horario.horario_ambiente[index].lunes.substring(7)">Ocupado</span>
                                            </div>
                                            <button class="add-tooltip btn btn-primary btn-icon"
                                                    v-on:click="programaHora(horario, cuerpo.numeroloco)"
                                                    data-toggle="tooltip" data-original-title="Agregar hora"
                                                    v-if="horario.horario_ambiente.length>0 && horario.horario_ambiente[index].lunes == '#FFFFFF'
                                            && horario.horario_docente.length>0 && horario.horario_docente[index].lunes == '#FFFFFF'
                                            && cuerpo.lunes.substring(7) == ''"
                                                    v-on:click="programaHora(horario, convertirEntero(cuerpo.numeroloco))"><i class="pli-add"></i>
                                            </button>
                                            <div v-if="horario.horario_nuevos.length>0">
                                                <span class="label label-mint" v-if="horario.horario_nuevos[index] ==  1">ASDASD</span>
                                            </div>
                                        </td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+cuerpo.martes.substring(0,7)">@{{cuerpo.martes.substring(7) }}
                                            <div v-if="horario.horario_docente.length>0 && mostrar_horarios == true">
                                                <span class="label label-danger"
                                                      v-if="horario.horario_docente[index].martes != '#FFFFFF'">@{{ horario.horario_docente[index].martes.substring(7)}}</span>
                                            </div>
                                            <div v-if="horario.horario_ambiente.length>0 && mostrar_horarios == true">
                                                <span class="label label-mint"
                                                      v-if="horario.horario_ambiente[index].martes != '#FFFFFF'"
                                                      :title="horario.horario_ambiente[index].martes.substring(7)">Ocupado</span>
                                            </div>
                                            <button class="add-tooltip btn btn-primary btn-icon"
                                                    data-toggle="tooltip" data-original-title="Agregar hora"
                                                    v-if="horario.horario_ambiente.length>0 && horario.horario_ambiente[index].martes == '#FFFFFF'
                                            && horario.horario_docente.length>0 && horario.horario_docente[index].martes == '#FFFFFF'
                                            && cuerpo.martes.substring(7) == ''"
                                                    v-on:click="programaHora(horario, convertirEntero(cuerpo.numeroloco) + 15)"><i class="pli-add"></i>
                                            </button>

                                        </td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+cuerpo.miercoles.substring(0,7)">@{{cuerpo.miercoles.substring(7) }}
                                            <div v-if="horario.horario_docente.length>0 && mostrar_horarios == true">
                                                <span class="label label-danger"
                                                      v-if="horario.horario_docente[index].miercoles != '#FFFFFF'">@{{ horario.horario_docente[index].miercoles.substring(7)}}</span>
                                            </div>
                                            <div v-if="horario.horario_ambiente.length>0 && mostrar_horarios == true">
                                                <span class="label label-mint"
                                                      v-if="horario.horario_ambiente[index].miercoles != '#FFFFFF'"
                                                      :title="horario.horario_ambiente[index].miercoles.substring(7)">Ocupado</span>
                                            </div>
                                            <button class="add-tooltip btn btn-primary btn-icon"
                                                    data-toggle="tooltip" data-original-title="Agregar hora"
                                                    v-if="horario.horario_ambiente.length>0 && horario.horario_ambiente[index].miercoles == '#FFFFFF'
                                            && horario.horario_docente.length>0 && horario.horario_docente[index].miercoles == '#FFFFFF'
                                            && cuerpo.miercoles.substring(7) == ''"
                                                    v-on:click="programaHora(horario, convertirEntero(cuerpo.numeroloco) + 30)"><i class="pli-add"></i>
                                            </button>
                                        </td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+cuerpo.jueves.substring(0,7)">@{{cuerpo.jueves.substring(7) }}
                                            <div v-if="horario.horario_docente.length>0 && mostrar_horarios == true">
                                                <span class="label label-danger"
                                                      v-if="horario.horario_docente[index].jueves != '#FFFFFF'">@{{ horario.horario_docente[index].jueves.substring(7)}}</span>
                                            </div>
                                            <div v-if="horario.horario_ambiente.length>0 && mostrar_horarios == true">
                                                <span class="label label-mint"
                                                      v-if="horario.horario_ambiente[index].jueves != '#FFFFFF'"
                                                      :title="horario.horario_ambiente[index].jueves.substring(7)">Ocupado</span>
                                            </div>
                                            <button class="add-tooltip btn btn-primary btn-icon"
                                                    data-toggle="tooltip" data-original-title="Agregar hora"
                                                    v-if="horario.horario_ambiente.length>0 && horario.horario_ambiente[index].jueves == '#FFFFFF'
                                            && horario.horario_docente.length>0 && horario.horario_docente[index].jueves == '#FFFFFF'
                                            && cuerpo.jueves.substring(7) == ''"
                                                    v-on:click="programaHora(horario, convertirEntero(cuerpo.numeroloco) + 45)"><i class="pli-add"></i></button>
                                        </td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+cuerpo.viernes.substring(0,7)">@{{cuerpo.viernes.substring(7) }}
                                            <div v-if="horario.horario_docente.length>0 && mostrar_horarios == true">
                                                <span class="label label-danger"
                                                      v-if="horario.horario_docente[index].viernes != '#FFFFFF'">@{{ horario.horario_docente[index].viernes.substring(7)}}</span>
                                            </div>
                                            <div v-if="horario.horario_ambiente.length>0 && mostrar_horarios == true">
                                                <span class="label label-mint"
                                                      v-if="horario.horario_ambiente[index].viernes != '#FFFFFF'"
                                                      :title="horario.horario_ambiente[index].viernes.substring(7)">Ocupado</span>
                                            </div>
                                            <button class="add-tooltip btn btn-primary btn-icon"
                                                    data-toggle="tooltip" data-original-title="Agregar hora"
                                                    v-if="horario.horario_ambiente.length>0 && horario.horario_ambiente[index].viernes == '#FFFFFF'
                                            && horario.horario_docente.length>0 && horario.horario_docente[index].viernes == '#FFFFFF'
                                            && cuerpo.viernes.substring(7) == ''"
                                                    v-on:click="programaHora(horario, convertirEntero(cuerpo.numeroloco) + 60)"><i class="pli-add"></i></button>
                                        </td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+cuerpo.sabado.substring(0,7)">@{{cuerpo.sabado.substring(7) }}
                                            <div v-if="horario.horario_docente.length>0 && mostrar_horarios == true">
                                                <span class="label label-danger"
                                                      v-if="horario.horario_docente[index].sabado != '#FFFFFF'">@{{ horario.horario_docente[index].sabado.substring(7)}}</span>
                                            </div>
                                            <div v-if="horario.horario_ambiente.length>0 && mostrar_horarios == true">
                                                <span class="label label-mint"
                                                      v-if="horario.horario_ambiente[index].sabado != '#FFFFFF'"
                                                      :title="horario.horario_ambiente[index].sabado.substring(7)">Ocupado</span>
                                            </div>
                                            <button class="add-tooltip btn btn-primary btn-icon"
                                                    data-toggle="tooltip" data-original-title="Agregar hora"
                                                    v-if="horario.horario_ambiente.length>0 && horario.horario_ambiente[index].sabado == '#FFFFFF'
                                            && horario.horario_docente.length>0 && horario.horario_docente[index].sabado == '#FFFFFF'
                                            && cuerpo.sabado.substring(7) == ''"
                                                    v-on:click="programaHora(horario, convertirEntero(cuerpo.numeroloco) + 75)"><i class="pli-add"></i></button>
                                        </td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+cuerpo.domingo.substring(0,7)">@{{cuerpo.domingo.substring(7) }}
                                            <div v-if="horario.horario_docente.length>0 && mostrar_horarios == true">
                                                <span class="label label-danger"
                                                      v-if="horario.horario_docente[index].domingo != '#FFFFFF'">@{{ horario.horario_docente[index].domingo.substring(7)}}</span>
                                            </div>
                                            <div v-if="horario.horario_ambiente.length>0 && mostrar_horarios == true">
                                                <span class="label label-mint"
                                                      v-if="horario.horario_ambiente[index].domingo != '#FFFFFF'"
                                                      :title="horario.horario_ambiente[index].domingo.substring(7)">Ocupado</span>
                                            </div>
                                            <button class="add-tooltip btn btn-primary btn-icon"
                                                    data-toggle="tooltip" data-original-title="Agregar hora"
                                                    v-if="horario.horario_ambiente.length>0 && horario.horario_ambiente[index].domingo == '#FFFFFF'
                                            && horario.horario_docente.length>0 && horario.horario_docente[index].domingo == '#FFFFFF'
                                            && cuerpo.domingo.substring(7) == ''"
                                                    v-on:click="programaHora(horario, convertirEntero(cuerpo.numeroloco) + 90)"><i class="pli-add"></i></button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="panel panel-bordered-primary">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                Ciclo: @{{ciclo.ciclo}}
                            </h3>
                        </div>
                        <div class="panel-body" v-if="horario.curso_seleccionado">

                            <div class="row">
                                <div class="col-md-12">
                                    <h3>Curso:
                                        <small>@{{ horario.curso.Nombre }}</small>
                                    </h3>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-md-6">
                                    <h4>H.T.:
                                        <small>@{{ horario.curso.HorasTeoria }}</small>
                                    </h4>
                                </div>
                                <div class="col-md-6">
                                    <h4>H.P.:
                                        <small>@{{ horario.curso.HorasPractica }}</small>
                                    </h4>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-md-12">
                                    <h4>Tipo:
                                        <small>@{{ horario.curso.TipoCurso == 'O'?'Obligatorio':'Electivo' }}</small>
                                    </h4>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Secciones</h4>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <label class="form-radio form-icon btn btn-default btn-active-mint form-text"
                                           :class="{'active' : horario.curso.seleccion_horas == 'T'}">
                                        <input type="radio" v-model="horario.curso.seleccion_horas" @click="
                                    selectHorario(horario.curso.seccion, horario)"
                                        value="T" :name="'cl-btn'+horario.curso.Curso" id="T1">
                                        Teoría
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <h5>Grupos</h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6 col-xs-12"
                                     v-for="grupo in horario.curso.seccion.grupos">
                                    <label class="form-radio form-icon btn btn-default btn-active-danger form-text"
                                           :class="{'active' : horario.curso.seleccion_horas == 'P'+grupo.Grupo}">
                                        <input type="radio" v-model="horario.curso.seleccion_horas"
                                        @click="selectHorario(grupo, horario)"
                                        :value="'P'+grupo.Grupo" :name="'cl-btn'+horario.curso.Curso" :id="
                                        'P'+grupo.Grupo">
                                        Práctica - @{{ grupo.Grupo }}
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <h5>Ambiente</h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <select style="width: 100%" v-select="ambiente" class="form-control"
                                                id="ambiente"
                                                v-model="ambiente"
                                                placeholder="Ambiente">
                                            <option value="0">Seleccione un ambiente...</option>
                                            <option :value="ambiente.Ambiente" v-for="ambiente in ambientes">
                                                @{{ambiente.Ambiente}}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <button @click.prevent="fetchAmbiente(ambiente, horario)" class="btn btn-primary">
                                        Seleccionar Ambiente
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td {
            border-color: #7f7f7f !important;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script>
        new Vue({
            el: '#app',
            data: {
                ciclos: [],
                ciclo: '{{$ciclo_original}}',
                ambientes: [],
                ambiente: 0,
                mostrar_horarios: false

            },
            ready: function () {
                this.fetchCiclos();
                this.fetchAmbientes();
            },
            methods: {
                fetchAmbientes: function () {
                    this.$http.get('/api/escuela/{{$escuela->id}}/ambientes', {
                        ajax: true,
                        semestre: '{{$semestre->Semestre}}',
                    }).then(function (response) {
                        this.ambientes = response.data;

                        //console.log(response);
                    });
                },
                fetchAmbiente: function (ambiente, horario) {
                    this.$http.get('/api/escuela/{{$escuela->id}}/ambientes/' + this.ambiente, {
                        ajax: true,
                        semestre: '{{$semestre->Semestre}}',
                    }).then(function (response) {
                        horario.horario_ambiente = response.data;
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                },
                fetchCiclos: function () {
                    this.$http.get('', {
                        ajax: true,
                        ciclo: this.ciclo
                    }).then(function (response) {
                        this.ciclos = response.data;
                        //console.log(response);
                    });
                },
                fetchCurso: function (cabecera, horario) {
                    this.$http.get('/api/cursos/' + cabecera.curso, {
                        escuela: cabecera.escuela,
                        semestre: cabecera.semestre,
                        curricula: cabecera.curricula,
                        seccion: cabecera.seccion
                    }).then(function (response) {
                        horario.curso = response.data.item;
                        horario.curso_seleccionado = true;
                        this.selectHorario(horario.curso.seccion, horario);
                        if (this.ambiente == 0) {
                            this.ambiente = this.ambientes[0].Ambiente;
                            this.fetchAmbiente(this.ambientes[0], horario);
                        }
                    });
                },
                selectHorario: function (grupo, horario) {
                    horario.horario_docente = grupo.horario;
                    $('[data-toggle="tooltip"]').tooltip();
                },
                fetchDocente: function (cabecera, horario) {
                    this.$http.get('/api/trabajador/' + cabecera.trabajador + '/horario' + cabecera.semestre, {
                        escuela: cabecera.escuela,
                        semestre: cabecera.semestre,
                        curricula: cabecera.curricula,
                        seccion: cabecera.seccion
                    }).then(function (response) {
                        horario.curso = response.data.item;
                        horario.curso_seleccionado = true;
                    });
                },
                seleccionarHoras: function (tipo, horario) {
                    horario.curso.seleccion_horas = tipo;
                },
                toggleMostrar: function () {
                    this.mostrar_horarios = !this.mostrar_horarios;
                },
                convertirEntero: function (numero) {
                    return parseInt(numero);
                },
                programaHora: function (horario, hora) {
                    this.$http.post('/escuela/{{$escuela->id}}/horario',{
                        hora: hora,
                        semestre: '{{$semestre->Semestre}}',
                        curso: horario.curso,
                        seccion: horario.seccion,
                        seleccion: horario.curso.seleccion_horas,
                        ambiente: this.ambiente
                    }).then(function(){
                        this.fetchCiclos();
                    });
                }
            }
        });
    </script>
@endsection