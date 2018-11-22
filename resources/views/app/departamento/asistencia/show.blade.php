@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Reporte del Uso del sistema de Registro de Asistencia')
{{--Contenido--}}

@section('content')
    <div class="row" id="app">
        <div class="col-md-3">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Departamento Académico</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="semestre" class="control-badge">Semestre: </label>
                                <select v-select="semestre" class="form-control" id="semestre"
                                        name="semestre"
                                        v-model="semestre" style="font-size: 12px">
                                    <option value="0">Seleccione el semestre...</option>
                                    @foreach($semestres as $semestre)
                                        <option value="{{$semestre->Semestre}}">{{$semestre->Semestre}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="departamento" class="control-badge">Departamento</label>
                                <select v-select="departamento" class="form-control" id="departamento"
                                        name="departamento"
                                        v-model="departamento" style="font-size: 12px">
                                    <option value="0">Seleccione el departamento...</option>
                                    @foreach($departamentos as $departamento)
                                        <option value="{{$departamento->id}}">{{$departamento->nombre}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group ">
                                    <a :href="link" class="btn btn-primary btn-labeled fa fa-hand-pointer-o"
                                            id="btn_seleccionar"
                                           data-target="#panel_docentes, #panel_general"
                                            data-toggle="panel-overlay">Seleccionar
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4 col-md-offset-4">
                            <div class="form-group pull-right">
                                <a :href="link+'?pdf=1'" class="btn btn-info btn-labeled fa fa-print"
                                   id="btn_seleccionar"
                                   data-target="#panel_docentes, #panel_general"
                                   data-toggle="panel-overlay">Imprimir
                                </a>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-md-9">
            <div class="panel panel-bordered-primary" id="panel_docentes">
                <div class="panel-heading">
                    <h3 class="panel-title text-center">Uso del sistema de registro de asistencia por docente</h3>
                </div>
                <div class="panel-body">
                    <div class="row" >
                        <div class="col-md-12">
                            <table class="table table-condensed table-hover" id="tab">
                                <thead>
                                <tr>
                                    <th class="text-center" with="%5">N°</th>
                                    <th class="text-center" with="%30">Nombres y Apellidos</th>
                                    <th class="text-center" with="%10">N° Total de asistencias programadas por semestre</th>
                                    <th class="text-center" with="%10">N° Total de asistencias esperadas a la fecha</th>
                                    <th class="text-center" with="%10">N° Total de asistencias registras a la fecha</th>
                                    <th class="text-center" with="%10">% de avance a la fecha</th>
                                    <th class="text-center" with="%10">% de avance del semestre</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($asistencias as $k=>$asistencia)
                                <tr >
                                    <td class="text-center">{{$k+1}}</td>
                                    <td >{{$asistencia->NombreCompleto}}</td>
                                     <td class="text-center">{{$asistencia->TOTAL_ASISTENCIAS}}</td>
                                     <td class="text-center">{{$asistencia->NUMF}}</td>
                                     <td class="text-center">{{$asistencia->ASISTENCIAS_REGISTRADAS}}</td>
                                    <td class="text-center">{{sprintf('%0.2f',$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->NUMF*100)}}% </td>
                                    <td class="text-center">{{sprintf('%0.2f',$asistencia->ASISTENCIAS_REGISTRADAS/$asistencia->TOTAL_ASISTENCIAS*100)}}% </td>

                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row" v-else>
                        <div class="col-md-12">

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
        #page-title, .breadcrumb {
            padding: 0;
            margin: 0;
        }

        .text-center {
            vertical-align: middle !important;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>

    <script>
        new Vue({
            el: "#app",
            data: {

                departamento: 0,
                semestre: '{{config('settings.semestre')}}'
            },
            ready: function () {
                $('#tab').DataTable();
                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });

            },
            methods: {

            },
            computed:{
                link:function () {
                    return '/departamento/'+this.departamento+'/asistencia/'+this.semestre
                }
            }
        });
    </script>
    @endsection

