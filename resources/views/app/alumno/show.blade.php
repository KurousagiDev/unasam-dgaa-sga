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
                    @include('app.alumno._show.reportes', ['alumno' => $alumno])
                </div>
                <div class="fluid">
                    {{--Estado
                    @include('app.alumno._show.estado', ['alumno' => $alumno])
                    --}}
                    {{--Cursos matrículados--}}
                    <div class="panel panel-colorful-info">
                        <div class="panel-body">
                            <h2 class="text-main">PREMATRÍCULA – 2017-II <br>
                            </h2>
                            <hr>
                            <h4>
                                SE COMUNICA A TODOS LOS ESTUDIANTES QUE LA PREMÁTRICULA SE REALIZARÁ A PARTIR DEL DÍA 07 DE SETIEMBRE HASTA EL DÍA 09 DEL MISMO.
                                ESTE PROCESO ES OBLIGATORIO Y NECESARIO PARA LA MATRÍCULA.
                            </h4>
                            <hr>
                            <p class=text-right>
                               OGE / VICERRECTORADO ACADÉMICO
                            </p>
                            <hr>
                            {{--}}<a href="/reforzamiento/2017-1/horario/1" class="btn btn-primary btn-block">Acepto haber leído el comu</a>--}}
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
