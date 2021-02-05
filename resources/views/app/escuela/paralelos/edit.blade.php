@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Matrícula en materias paralelas</h1>
    <p class="text-light">{{$alumno->NombreCompleto}}</p>
@endsection
@section('content')
    <div class="panel panel-bordered-primary" id="app" data-target="#app">
        <div class="panel-heading">
            <h3 class="panel-title">Matrícula en materias paralelas</h3>
        </div>
        <div class="panel-body">
            <input type="hidden" value="{{$cursos}}" id="cursos_all">
            <input type="hidden" id="ruta_api_matricula_store"
                   value="{{route('api.alumno.matricula.store', [$alumno, 'semestre' => $semestre])}}">
            <table class="table table-bordered table-condensed" style="font-size: 12px;">
                <thead>
                <tr>
                    <th>Código</th>
                    <th>Materia</th>
                    <th>Currícula</th>
                    <th>Tipo</th>
                    <th>Ciclo</th>
                    <th>Créd.</th>
                    <th>Grupos</th>
                    <th>Justificacion</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="curso in cursos">
                    <td>@{{curso.curso.codigo}}</td>
                    <td>@{{curso.curso.nombre}}</td>
                    <td>@{{curso.curso.curricula}}</td>
                    <td>@{{curso.curso.tipo}}</td>
                    <td>@{{curso.curso.ciclo.romano}}</td>
                    <td>@{{curso.curso.numero_creditos}}</td>
                    <td>
                        <select title="Seccion - Grupo" v-model="curso.rendimiento.seccion"
                                class="form-control pad-no"
                                v-if="curso.grupos.length > 0">
                            <option v-for="grupo in curso.grupos"
                                    :value="grupo.seccion + '-' + grupo.grupo">@{{ grupo.seccion + '-' + grupo.grupo }}
                                (@{{ grupo.alumnos_teoria + (grupo.alumnos_practica==grupo.alumnos_teoria?'':(' - ' + grupo.alumnos_practica)) }}
                                ) @{{ grupo.docente }}
                            </option>
                        </select>
                        <span v-else class="label label-danger">Sin grupos</span>
                    </td>
                    <td>
                        <textarea rows="5" class="form-control" v-model="curso.justificacion"></textarea>
                    </td>
                    <td>
                        <button class="btn btn-xs btn-primary btn-labeled fa fa-save"
                                v-if="!curso.matriculado && curso.justificacion.length >= 15"
                                @click="matricular(curso)">
                            Matricular
                        </button>
                        <div v-if="curso.matriculado" class="label label-success">Matriculado</div>
                        <div v-if="curso.justificacion.length < 15 && !curso.matriculado" class="label label-danger">Ingrese una justificación</div>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                cursos: []
            },
            ready: function () {
                this.cursos = JSON.parse($("#cursos_all").val());
                $("#app").niftyOverlay();
            },
            methods: {
                matricular: function (curso) {
                    var ruta = $("#ruta_api_matricula_store");
                    $("#app").niftyOverlay('show');
                    this.$http.post(ruta.val(), {
                        curso: curso.curso.codigo,
                        escuela: curso.curso.escuela_id,
                        seccion: curso.rendimiento.seccion,
                        curricula: curso.curso.curricula,
                        veces: curso.veces,
                        mostrar: curso.llevable,
                        motivo: 'Paralelos - ' + curso.justificacion,
                        paralelo: true
                    }).then(function (response) {
                        swal('Completado', 'Agregado', 'success');
                        curso.matriculado = true;
                        $("#app").niftyOverlay('hide');
                        curso.rendimiento = response.data.rendimiento;
                    }).catch(function (response) {
                        swal('Error', response.data.message, 'error');
                        $("#app").niftyOverlay('hide');
                    });
                }
            }
        });
    </script>
@endsection