@extends('layout.principal')
@section('pagetitle', 'Subir váucher de matrícula')

@section('title')
    <h1 class="page-header text-overflow">Subir váucher de matrícula</h1>
@endsection
@section('breadcrumb')
    <li>{{$alumno->NombreCompleto}}</li>
    <li class="active">{{$semestre->Semestre}}</li>
@endsection
{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Verificación de Matrícula
                        <small>{{config('settings.semestre')}}</small>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img src="{{ asset('/images/logo_frase_md.png')}}"
                                 width="200px" height="50px" alt="Unasam">
                        </div>
                        <div class="col-md-4 text-center">
                            <h5 class="text-center">Vicerrectorado académico <br>
                                <small> Oficina General de Estudios</small>
                            </h5>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <h4 class="text-thin">
                            Verificación de matrícula
                        </h4>

                        <p>Se les comunica a los estudiantes que deben verificar su matrícula de no haberlo hecho hasta
                            el momento, como esta especificado en la Directiva de Implementación del semestre académico
                            2017-2.</p>
                    </div>
                    <hr>
                    <form action="{{route('alumno.verificacion.store', $alumno)}}" method="POST">
                        {{csrf_field()}}
                        <div class="row     table-responsive">
                            <div class="col-md-12">
                                <table width="100%" class="table table-striped table-hover table-condensed"
                                       style="font-size: 11px; width: 100%">
                                    <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Grupo</th>
                                        <th>Curso</th>
                                        <th>Ciclo</th>
                                        <th>Créditos</th>
                                        <th>Vez</th>
                                        <th>Fecha</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($cursos as $curso)
                                        <tr>
                                            <td>{{ $curso->Curso }}</td>
                                            <td>{{ $curso->seccion }} - {{ $curso->grupo }}</td>
                                            <td>{{ $curso->nombre }}</td>
                                            <td>{{ $curso->ciclo }}</td>
                                            <td>{{ $curso->creditos }}</td>
                                            <td>{{ $curso->veces }}</td>
                                            <td>{{ $curso->fecha_registro }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4 col-md-offset-4">
                                <div class="form-group">
                                    <button type="submit"
                                            class="btn btn-block btn-rounded btn-hover-primary btn-bordered-primary btn-default btn-lg btn-labeled fa fa-check">
                                        Verificar mi matrícula
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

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
    </style>
@endsection
@section('js')
@endsection