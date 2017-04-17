@extends('layout.principal')

@section('pagetitle', 'Horario - ' . $escuela->abreviatura)
@section('title')
    <h1 class="page-header text-overflow">Horarios - {{$escuela->nombre}}</h1>
@endsection
@section('content')
    <div id="app">
        <div v-for="ciclo in ciclos">
            <div class="row" v-for="horario in ciclo.horarios">
                <div class="col-md-8 col-md-offset-1">
                    <div class="panel panel-bordered-primary">
                        <div class="panel-heading">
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
                                        <td style="border-color: #7f7f7f">@{{cabecera.nombrecompleto }}</td>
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
                                    <tr v-for="cuerpo in horario.cuerpo">
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+ cuerpo.horario.substring(0,7)">@{{cuerpo.horario}}</td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+ cuerpo.lunes.substring(0,7)">@{{cuerpo.lunes.substring(7) }}</td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+cuerpo.martes.substring(0,7)">@{{cuerpo.martes.substring(7) }}</td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+cuerpo.miercoles.substring(0,7)">@{{cuerpo.miercoles.substring(7) }}</td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+cuerpo.jueves.substring(0,7)">@{{cuerpo.jueves.substring(7) }}</td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+cuerpo.viernes.substring(0,7)">@{{cuerpo.viernes.substring(7) }}</td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+cuerpo.sabado.substring(0,7)">@{{cuerpo.sabado.substring(7) }}</td>
                                        <td width="12.5%" class="text-center"
                                            :style="'background:'+cuerpo.domingo.substring(0,7)">@{{cuerpo.domingo.substring(7) }}</td>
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
                            <div class="col-md-12">
                                <h3>Curso:
                                    <small>@{{ horario.curso.Nombre }}</small>
                                </h3>
                            </div>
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
                            <div class="col-md-12">
                                <h4>Tipo:
                                    <small>@{{ horario.curso.TipoCurso == 'O'?'Obligatorio':'Electivo' }}</small>
                                </h4>
                            </div>
                            <hr>
                            <div class="col-md-12">
                                <h4>Secciones</h4>
                            </div>
                            <div class="col-md-12">
                                <a class="btn btn-xs btn-default btn-active-mint"
                                   href="#">@{{ horario.curso.seccion.Seccion }}</a>
                            </div>
                            <div class="col-md-12">
                                <h5>Grupos</h5>
                            </div>
                            <div class="row">
                                <div class="col-md-3"
                                     v-for="grupo in horario.curso.seccion.grupos">
                                    <a class="btn btn-xs btn-default btn-active-danger" href="#">
                                        @{{ grupo.Seccion }} - @{{ grupo.Grupo }}</a>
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
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                ciclos: [],
                ciclo: '{{$ciclo_original}}',

            },
            ready: function () {
                this.fetchCiclos();
            },
            methods: {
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
                    })
                }
            }
        });
    </script>
@endsection