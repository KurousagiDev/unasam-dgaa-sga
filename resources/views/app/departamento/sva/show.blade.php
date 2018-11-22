@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Reporte del Uso del Sistema Virtual de Aprendizaje por Docente')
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
                    <h3 class="panel-title text-center">Uso del Sistema Virtual de Aprendizaje por docente</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-condensed table-hover" id="tab">
                                <thead>
                                <tr>
                                    <th class="text-center" width="%5">N°</th>
                                    <th class="text-center">Código</th>
                                    <th class="text-center">Dni</th>
                                    <th class="text-center">Nombres y Apellidos</th>
                                    <th class="text-center">Usa el SVA</th>


                                </tr>
                                </thead>
                                <tbody>
                                @foreach($sva as $k=>$svad)
                                    <tr>
                                        <td class="text-center">{{$k+1}}</td>
                                        <td class="text-center">{{$svad->Trabajador}}</td>
                                        <td class="text-center">{{$svad->Dni}}</td>
                                        <td>{{$svad->NombreCompleto}}</td>
                                        <td class="text-center">{{$svad->usa}}</td>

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
                departamento: 0
            },
            ready: function () {
                $('#tab').DataTable();
                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });

            },
            methods: {},
            computed: {
                link: function () {
                    return '/departamento/' + this.departamento + '/sva'
                }
            }
        });
    </script>
@endsection
