@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Inconsistencias de horarios</h1>
@endsection
@section('breadcrumb')
    <li>{{$escuela->nombre}}</li>
    <li class="active">{{$semestre}}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-body">
                    <div class="row">
                        <input type="hidden" id="escuela_id" value="{{$escuela->id}}">
                        <input type="hidden" id="semestre_id" value="{{$semestre}}">
                        <input type="hidden" id="filtrado" value="{{$filtrado}}">
                        <div class="col-md-4">
                            <h5 class="text-thin">Escuela</h5>
                            <select class="form-control" name="escuela_id" id="escuela_id" v-model="escuela_id">
                                @foreach($escuelas as $e)
                                    <option value="{{$e->id}}">{{$e->nombre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <h5 class="text-thin">Semestre</h5>
                            <select class="form-control" name="semestre" id="semestre"
                                    v-model="semestre_id">
                                @foreach($semestres as $s)
                                    <option value="{{$s->Semestre}}">{{$s->Semestre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <h5 class="text-thin">Solo inconsistentes</h5>
                            <select class="form-control" name="filtrado" id="filtrado"
                                    v-model="filtrado">
                                <option value="0">No</option>
                                <option value="1">Sí</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <h5>&nbsp;</h5>
                            <a :href="'/escuela/'+escuela_id+'/horario/inconsistencias/consistencia_horas?semestre='+semestre_id+'&filtrado='+filtrado"
                               class="btn btn-default">Seleccionar
                            </a>
                        </div>
                        <div class="col-md-2 text-right">
                            <h5>&nbsp;</h5>
                            <button class="btn btn-default" @click="inicializarExportacion">Exportar</button>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered table-condensed" style="font-size: 12px" id="tabla_cursos">
                                <thead>
                                <tr>
                                    <th>Currícula</th>
                                    <th>Código</th>
                                    <th>Curso</th>
                                    <th>Ciclo</th>
                                    <th>Sección</th>
                                    <th>Grupo</th>
                                    <th>H. Requeridas</th>
                                    <th>H. Programadas</th>
                                    <th>Tipo</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($cursos as $curso)
                                    <tr>
                                        <td>{{$curso->curricula}}</td>
                                        <td>{{$curso->codigo}}</td>
                                        <td>{{$curso->nombre}}</td>
                                        <td>{{$curso->ciclo->romano}}</td>
                                        <td>{{$curso->seccion}}</td>
                                        <td>{{$curso->grupo}}</td>
                                        <td>{{$curso->horas_requeridas_reales}}</td>
                                        <td>{{$curso->horas_programadas}}</td>
                                        <td>{{$curso->tipo_hora}}</td>
                                    </tr>
                                @endforeach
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
            el: "#app",
            data: {
                escuela_id: 0,
                semestre_id: '',
                filtrado: 1,
                tabla: '',
                exportando: false
            },
            created: function () {
                this.escuela_id = $("#escuela_id").val();
                this.semestre_id = $("#semestre_id").val();
                this.filtrado = $("#filtrado").val();
            },
            methods: {
                inicializarExportacion: function(){
                   this.$nextTick(function(){
                        this.tabla = $("#tabla_cursos").DataTable();
                        this.exportando = true;
                    });

                }
            }
        });
    </script>
@endsection