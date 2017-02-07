@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Registro de precarga docente
    </h1>
@endsection
@section('content')
    <div class="col-md-12">
        <div class="panel panel-bordered-primary" id="app">
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <h4>Listado de cursos que pueden ser propuestos como precarga</h4>
                        <input type="hidden" value="{{$cursos}}" id="cursos">
                        <table class="table table-hover table-condensed" id="table_teoria"
                               style="width: 100%; font-size: 11px">
                            <thead>
                            <tr>
                                <th>Escuela</th>
                                <th>Código</th>
                                <th>Curricula</th>
                                <th>Curso</th>
                                <th>Ciclo</th>
                                <th>H. Teoria</th>
                                <th>H. Práctica</th>
                                <th>Semestre</th>
                                <th>T</th>
                                <th>P</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="curso in cursos">
                                <td>@{{curso.nombre_escuela}}</td>
                                <td>@{{curso.curso}}</td>
                                <td>@{{curso.curricula}}</td>
                                <td>@{{curso.nombre_curso}}</td>
                                <td>@{{curso.ciclo}}</td>
                                <td>@{{curso.horas_teoria}}</td>
                                <td>@{{curso.horas_practica}}</td>
                                <td>
                                    <span class="label label-success" v-if="curso.semestre">@{{curso.semestre}}</span>
                                </td>
                                <td>
                                    <button class="btn btn-xs"
                                            @click.prevent="toggleTipoHora(curso, 'teoria_activo','horas_teoria')"
                                            v-if="!horasCompletadas || curso.teoria_activo"
                                            :class="{'btn-default': !curso.teoria_activo,'btn-mint': curso.teoria_activo}">
                                        T
                                    </button>
                                </td>
                                <td>
                                    <button class="btn btn-xs"
                                            @click.prevent="toggleTipoHora(curso, 'practica_activo','horas_practica')"
                                            v-if="!horasCompletadas || curso.practica_activo"
                                            :class="{'btn-default': !curso.practica_activo,'btn-danger': curso.practica_activo}">
                                        P
                                    </button>
                                </td>
                            </tr>
                            </tbody>
                            <tfoot>
                            <tr>
                                <td colspan="5" class="text-right text-bold">Total:</td>
                                <td>@{{ sumarHorasTeoria }}</td>
                                <td>@{{ sumarHorasPractica }}</td>
                                <td>Horas totales: @{{ sumarHorasPractica + sumarHorasTeoria }}</td>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <button class="btn btn-default btn-hover-primary btn-labeled fa fa-save">Guardar</button>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <h4>Instrucciones de llenado: </h4>

                    <p>Seleccione de la lista de cursos mostrada, si desea dictar las horas de teoría o práctica del
                        curso haciendo click sobre los botones T o P respectivamente. <br>
                        <b>Cuando el botón este marcado con un color, significa que usted propone dictar el curso
                            señalado.</b></p>

                    <p>Seleccione la opción "Guardar" cuando este satisfecho con su propuesta. Su elección puede ser
                        modificada hasta el día 12/02/2017 12:00:00</p>

                    <h2>{{Carbon::parse('2017-02-12')->diffForHumans()}}</h2>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: []
            },
            ready: function () {
                var cursos = $("#cursos");
                this.cursos = JSON.parse(cursos.val());
                cursos.remove();
            },
            methods: {
                toggleTipoHora: function (curso, criterio, horas) {
                    if ((parseInt(curso[horas]) + this.sumarHorasTeoria + this.sumarHorasPractica > 20) && !curso[criterio]) {
                        return;
                    }

                    curso[criterio] = !curso[criterio];
                }
            },
            computed: {
                sumarHorasTeoria: function () {
                    return _.sumBy(this.cursos, function (curso) {
                        if (curso.teoria_activo) {
                            return parseInt(curso.horas_teoria);
                        }
                        return 0;
                    });
                },
                sumarHorasPractica: function () {
                    return _.sumBy(this.cursos, function (curso) {
                        if (curso.practica_activo) {
                            return parseInt(curso.horas_practica);
                        }
                        return 0;
                    });
                },
                horasCompletadas: function () {
                    return this.sumarHorasPractica + this.sumarHorasTeoria >= 20;
                }
            }
        });
    </script>
@endsection

