@extends('layout.principal')
@section('pagetitle', 'Prematrícula')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Prematrícula</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-primary panel-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">
                Prematrícula
            </h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-6">
                    <table>
                        <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Ciclo</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cursos_pendientes as $curso)
                        <tr>
                            <td>{{$curso->Nombre}}</td>
                            <td>{{$curso->Ciclo}}</td>
                        </tr>
                        </tbody>
                        @endforeach
                    </table>
                </div>
                <div class="col-md-6">
                    <table>
                        <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Ciclo</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cursos_matriculados as $curso)
                            <tr>
                                <td>{{$curso->Nombre}}</td>
                                <td>{{$curso->Ciclo}}</td>
                            </tr>
                        </tbody>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">

@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
@endsection