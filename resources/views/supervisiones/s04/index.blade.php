@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle', 'Supervisiones S04 - ' . $departamento->nombre . ' - ' . $semestre)
@section('title')
    <h1 class="page-header text-overflow">Formato de supervisión de docentes</h1>
    <p class="text-light">Cumplimiento de asistencia a clases {{$semestre}}</p>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Supervisiones realizadas</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="text-bold">Departamento académico</label>
                            <select class="form-control" name="departamento_id" id="departamento_id"
                                    v-model="departamento_id">
                                @foreach($departamentos as $d)
                                    <option value="{{$d->id}}">{{$d->nombre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="text-bold">Semestre</label>
                            <select class="form-control" name="semestre" id="semestre"
                                    v-model="semestre_id">
                                @foreach($semestres as $s)
                                    <option value="{{$s->Semestre}}">{{$s->Semestre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label><br>
                            <a :href="'/supervision/departamento/'+departamento_id+'/s04?semestre='+semestre_id"
                               class="btn btn-default">Seleccionar
                            </a>
                        </div>
                        <div class="col-md-2 col-md-offset-2">
                            <label>&nbsp;</label><br>
                            <button class="btn btn-labeled btn-default fa fa-file btn-hover-primary" @click="exportar">Exportar</button>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered table-condensed" id="tabla_supervisiones" style="font-size: 11px">
                                <thead>
                                <tr>
                                    <th>Docente</th>
                                    <th>Semana</th>
                                    <th>Fecha</th>
                                    <th>Modalidad</th>
                                    <th>Ambiente</th>
                                    <th>Tipo</th>
                                    <th>Matri</th>
                                    <th>Asis</th>
                                    <th>Tema <br>correcto</th>
                                    <th>Docente <br>Ubicado</th>
                                    <th>Tiene <br>Licencia</th>
                                    <th>Horario <br>Modificado</th>
                                    <th>Docente <br>Suplantado</th>
                                    <th>Otra <br>Ocurrencia</th>
                                    <th>Clase <br>Recuperada</th>
                                    <th>Clase <br>Suspendida</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($supervisiones as $supervision)
                                    <tr>
                                        <td>{{$supervision->docente}}</td>
                                        <td>{{$supervision->semana}}</td>
                                        <td>{{$supervision->fecha}}</td>
                                        <td>{{$supervision->modalidad}}</td>
                                        <td>{{$supervision->ambiente_id}}</td>
                                        <td>{{$supervision->tipo_clases_programadas}}</td>
                                        <td>{{$supervision->matriculados}}</td>
                                        <td>{{$supervision->asistentes}}</td>
                                        <td>{{$supervision->tema_correcto?'Sí':'No'}}</td>
                                        <td>{{$supervision->docente_ubicado?'Sí':'No'}}</td>
                                        <td>{{$supervision->tiene_licencia?'Sí':'No'}}</td>
                                        <td>{{$supervision->horario_modificado?'Sí':'No'}}</td>
                                        <td>{{$supervision->docente_suplantado?'Sí':'No'}}</td>
                                        <td>{{$supervision->otra_ocurrencia?'Sí':'No'}}</td>
                                        <td>{{$supervision->clases_suspendidas?'Sí':'No'}}</td>
                                        <td>{{$supervision->clases_recuperadas?'Sí':'No'}}</td>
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
{{--Custom Imports--}}
@section('css')
    <style>
        .breadcrumb {
            padding: 0;
            margin: 0;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                departamento_id: '{{$departamento->id}}',
                semestre_id: '{{$semestre}}'
            },
            ready:function(){

            },
            methods: {
                exportar: function(){
                    $("#tabla_supervisiones").DataTable();
                }
            }
        });
    </script>
@endsection