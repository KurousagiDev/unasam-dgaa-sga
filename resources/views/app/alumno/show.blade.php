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
                        <div class="panel-heading">
                            <h3 class="panel-title text-main">
                                CLASES DE REFORZAMIENTO ACADEMICO – 2017-II

                            </h3>
                        </div>
                        <div class="panel-body">

                            <h4 style="text-space: 10px">
                                SE COMUNICA A TODOS LOS ESTUDIANTES QUE SE ENCUENTRAN EN RIESGO ACADEMICO,
                                CORRESPONDIENTE AL SEMESTRE 2017-II; APERSONARSE AL SERVICIO DE PSICOLOGIA (Bach.
                                Lourdes Caamaño)
                                DE LA DIRECCION DE BIENESTAR UNIVERSITARIO - CIUDAD UNIVERSITARIA -
                                SHANCAYAN PARA REALIZAR SU INSCRIPCIÓN EN LOS CURSOS QUE SE DICTAN POR REFORZAMIENTO
                                ACADÉMICO .

                                A FIN DE REALIZAR SU INSCRIPCION, EN EL HORARIO DE OFICINA de 8:00 a.m. a 1:00 p.m.
                                y de 2:00 p.m. a 4:00 p.m.

                                <br>
                                <hr>
                                LAS CLASES SE REALIZARÁN EN LAS AULA I403 (FACULTAD DE INGENIERÍA DE MINAS), K500, K501
                                Y K502
                                (FACULTAD DE INGENIERÍA CIVIL).
                            </h4>

                            <p class=text-right>
                                DBU / USYP
                            </p>
                            <hr>

                            <a href="/reforzamiento/2017-2/horario/1?pdf=1"
                               class="btn btn-primary btn-block">Ver horarios y fechas</a>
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
