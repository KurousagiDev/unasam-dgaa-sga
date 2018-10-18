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
                                MATRICULA – 2018-2

                            </h3>
                        </div>
                        <div class="panel-body">

                            <h2 class="text-main">CLASES DE REFORZAMIENTO ACADEMICO – 2018-2 <br>
                            </h2>

                            <h4 style="text-space: 10px">
                                SE COMUNICA A TODOS LOS ESTUDIANTES QUE SE ENCUENTRAN EN RIESGO ACADEMICO,
                                CORRESPONDIENTE AL SEMESTRE 2018-I; APERSONARSE AL SERVICIO DE PSICOLOGIA (Bach. Lourdes Caamaño)
                                DE LA DIRECCION DE BIENESTAR UNIVERSITARIO - CIUDAD UNIVERSITARIA -
                                SHANCAYAN PARA REALIZAR SU INSCRIPCIÓN EN LOS CURSOS QUE SE DICTAN POR REFORZAMIENTO ACADÉMICO.
                            </h4>
                            <p class=text-right>
                                DBU / USYP
                            </p>

                            <hr>

                            <a href="{{route('reforzamiento.horario.show', ['2018-2','2018-2'])}}"
                               class="btn btn-primary btn-block">Ver los horarios</a>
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
