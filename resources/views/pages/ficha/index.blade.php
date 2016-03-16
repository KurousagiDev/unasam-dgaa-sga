@extends('layout.principal')
@section('pagetitle', 'Fichas socioeconómicas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Lista general de fichas</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-primary panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Fichas</h3>
                </div>
                <div class="panel-body">
                    <table class="table table-bordered table-hover" id="fichas_table">
                        <thead>
                        <tr>
                            <th>Alumno</th>
                            <th>Observaciones</th>
                            <th>Estado</th>
                            <th>Fecha de registro</th>
                            <th>Ultima modificacion</th>
                            <th>Control</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($fichas as $ficha)
                            <tr class="{{$ficha->estado=='Pendiente'?($ficha->estado=='Denegado'?'danger':'warning'):'success'}}">
                                <td>{{ucfirst($ficha->alumno->apellido_paterno)}} {{ucfirst($ficha->alumno->apellido_materno)}} {{ucwords($ficha->alumno->nombre)}}</td>
                                <td>{{$ficha->observaciones}}</td>
                                <td>{{$ficha->estado}}</td>
                                <td>{{$ficha->created_at}}</td>
                                <td>{{$ficha->updated_at}}</td>
                                <td>
                                    <div class="btn-group">
                                        @if ($ficha->estado != 'Aprobado')
                                            <a href="#"
                                               class="btn btn-success btn-xs btn-labeled fa fa-check">Aprobar</a>
                                            <a href="#"
                                               class="btn btn-danger btn-xs btn-labeled fa fa-remove">Denegar</a>
                                        @endif
                                        <a href="#" class="btn btn-info btn-xs btn-labeled fa fa-external-link">
                                            Ver ficha
                                        </a>
                                        <a href="#" class="btn btn-purple btn-xs btn-labeled fa fa-line-chart">
                                            Reporte
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/datatables.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/datatables.js')}}"></script>
    <script>
        $(document).ready(function () {
            $.niftyNav('collapse');
            $("#fichas_table").dataTable({});
        });
    </script>
@endsection