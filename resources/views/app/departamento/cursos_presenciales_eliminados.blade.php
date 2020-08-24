@extends('layout.principal')
@section('pagetitle', 'Educación NO presencial')
@section('title')
    <h1 class="page-header text-overflow">Asignaturas eliminadas de la carga por ser marcados como NO PRESENCIALES</h1>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Asignaturas eliminadas de la carga por ser marcados como NO PRESENCIALES</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="text-thin">Cursos</h4>
                    </div>
                    <div class="col-md-4 text-right">
                        <button class="btn btn-default" onclick="exportar()">Opciones de exportación</button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-condensed table-bordered" id="tabla_silabos" style="font-size: 11px">
                            <thead>
                            <tr>
                                <th>N°</th>
                                <th>Escuela</th>
                                <th>Código</th>
                                <th>Curso</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($cursos as $key=>$curso)
                                <tr>
                                    <td>{{$key + 1}}</td>
                                    <td>{{$curso->escuela}}</td>
                                    <td>{{$curso->codigo}}</td>
                                    <td>{{$curso->curso}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('css')
    <style>
        td, th {
            vertical-align: middle !important;
        }

        input.labelauty + label {
            display: inline-block !important;
            margin-bottom: 0 !important;
            padding: 5px !important;
        }
    </style>
@endsection
@section('js')
    <script>
        $(document).ready(function () {
            function exportar() {
                $('#docentes_table').DataTable();
            }
        });
    </script>
@endsection