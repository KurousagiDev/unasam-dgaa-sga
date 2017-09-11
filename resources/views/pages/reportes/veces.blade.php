@extends('layout.principal')
@section('content')
    <div class="row" id="app">
        <div class="col-md-3">
            <div class="panel">
                <div class="panel-body">
                    <form :action="'/escuela/'+escuela+'/riesgoacademico'" method="get" target="_blank">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="hidden" id="escuelas" value="{{$escuelas}}">
                                    <label for="escuela" class="control-label">Escuela: </label>
                                    <select class="form-control" id="escuela" v-model="escuela">
                                        <option :value="escuela.id"
                                                v-for="(index, escuela) in escuelas | orderBy 'nombre'">@{{ escuela.nombre }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="veces" class="control-label">N° veces:</label>
                                <select class="form-control" id="veces" v-model="vez" name="veces">
                                    <option :value="vez" v-for="vez in veces">@{{ vez }}</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>&nbsp;</label><br>
                                <button class="btn btn-primary btn-labeled fa fa-search"
                                        v-on:click.prevent="getAlumnos()">
                                    Buscar
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <hr>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Emitir reporte</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <br>
                                <label class="form-checkbox form-icon active form-text">
                                    <input type="checkbox" name="matriculados" v-model="matriculados" value="true"> Solo
                                    matriculados</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <br>
                                <label class="form-checkbox form-icon active form-text">
                                    <input type="checkbox" name="docentes" v-model="docentes" value="true" checked>
                                    Incluir
                                    docentes</label>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="criterio_sv" class="control-label">Ordenar por:</label>
                                    <select class="form-control" id="criterio_sv_sv" name="criterio">
                                        <option value="curso">Curso</option>
                                        <option value="nombres">Alumno</option>
                                        <option value="veces">Veces</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label>&nbsp;</label><br>
                                <button class="btn btn-mint btn-labeled fa fa-print">Imprimir
                                </button>
                            </div>
                            <div class="col-md-6 text-right">
                                <label>&nbsp;</label><br>
                                <button class="btn btn-mint btn-labeled fa fa-file-excel-o" name="excel" value="true">Excel
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
        <div class="col-md-9">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Reporte de Alumnos en riesgo académico</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table style="font-size: 11px" class="table table-bordered table-striped table-condensed"
                                   v-if="alumnos.length > 0">
                                <thead>
                                <tr>
                                    <th width="5%">N°</th>
                                    <th>Código del alumno</th>
                                    <th>Apellidos y Nombres</th>
                                    <th>Código del curso</th>
                                    <th>Curso</th>
                                    <th>Veces</th>
                                    <th width="20%">Ver</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(index, alumno) in alumnos  | orderBy 'nombres'">
                                    <td>@{{ index + 1 }}</td>
                                    <td>@{{ alumno.alumno }}</td>
                                    <td>@{{ alumno.nombres }}</td>
                                    <td>@{{ alumno.codigo_curso }}</td>
                                    <td>@{{ alumno.curso }}</td>
                                    <td>@{{ alumno.veces }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a :href="'/alumno/'+alumno.alumno+'/analisis_academico/2017-1'"
                                               class="btn btn-default btn-xs btn-hover-mint">Análisis académico</a>
                                            <button class="btn btn-default btn-xs btn-hover-mint dropdown-toggle dropdown-toggle-icon"
                                                    data-toggle="dropdown" type="button" aria-expanded="false">
                                                <i cplass="dropdown-caret"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a :href="'/alumno/'+alumno.alumno+'/ficha'">Ficha
                                                        Socioeconómica</a></li>
                                                <li><a :href="'/alumno/'+alumno.alumno+'/notas/2016-1'">Boleta de
                                                        notas</a>
                                                </li>
                                                <li class="divider"></li>
                                                <li><a :href="'/alumno/'+alumno.alumno+'/matricula/2016-2'">Ficha de
                                                        matricula</a></li>
                                                <li><a :href="'/alumno/'+alumno.alumno+'/rci'">RCI</a></li>
                                                <li><a :href="'/alumno/'+alumno.alumno+'/edit'">Perfil</a></li>
                                            </ul>
                                        </div>

                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <h3 class="text-danger" v-if="alumnos.length == 0 && consultado">
                                No se encontraron datos para su consulta</h3>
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
                escuelas: [],
                alumnos: [],
                escuela: '',
                vez: 3,
                matriculados: false,
                veces: [2, 3, 4],
                consultado: false
            },
            ready: function () {
                this.escuelas = JSON.parse($("#escuelas").val());
                $("#escuelas").remove();

                this.escuela = this.escuelas[0].id;
            },
            methods: {
                getAlumnos: function () {
                    this.$http.get('/desaprobados', {
                        escuela: this.escuela,
                        veces: this.vez,
                        matriculados: this.matriculados
                    }).then(function (response) {
                        this.alumnos = response.data.alumnos;
                        this.consultado = true;
                    });
                }
            }
        });
    </script>
    <script>
        $('#tercera').addClass('active');
    </script>
@endsection