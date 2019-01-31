@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')
    <div class="fixed-fluid">
        <div class="fixed-sm-200 fixed-lg-250 pull-sm-left">
            @include('app.alumno._show.perfil', ['alumno' => $alumno])
        </div>
        <div class="fluid">
            @include('app.alumno._show.resumen_curricular', ['alumno' => $alumno])

            <div class="fixed-fluid">
                <div class="fixed-lg-300 pull-lg-right">
                    {{--Plan Curricular
                    @include('app.alumno._show.plan_curricular', ['alumno' => $alumno])--}}
                    {{--Reportes--}}
                    @include('app.alumno._show.reportes', ['alumno' => $alumno, 'prematricula' => false])
                </div>
                <div class="fluid">
                    {{--Estado
                    @include('app.alumno._show.estado', ['alumno' => $alumno])
                    --}}
                    {{--Cursos matrículados--}}
                    <div class="panel panel-colorful-info">
                        <div class="panel-heading">
                            <h3 class="panel-title text-main">
                                MATRICULA – 2019-0

                            </h3>
                        </div>
                        <div class="panel-body">

                            <h2 class="text-main">MATRÍCULA AL SEMESTRE 2019-0 <br>
                            </h2>

                            <h4 style="text-space: 10px">
                                SE COMUNICA A TODOS LOS ESTUDIANTES QUE LA MATRÍCULA AL SEMESTRE 2019-0 ESTARÁ ACTIVA EN BREVE</h4>
                            <p class=text-right>
                                DBU / USYP
                            </p>

                            <hr>

                            <a href="{{route('alumno.prematricula.create', [$alumno])}}"
                               class="btn btn-primary btn-block">Ir a la matrícula</a>
                        </div>
                    </div>
                    @include('app.alumno._show.cursos', ['alumno' => $alumno])
                    @include('app.alumno._show.dnis', ['alumno' => $alumno])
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
    <script>
        $('#alumno_show').attr('class', 'active');
    </script>
@endsection
