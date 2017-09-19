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
                            <h2 class="text-main">MATRÍCULA – 2017-II <br>
                            </h2>
                            <hr>
                            <h4>
                                @if(in_array($alumno->Escuela, [
              '01', '03', '17', '18', '24', '27', '22', '26', '33', '29', '20', '21', '23', '34', '19', '28', '35', '02', '09', '36'
          ]))
                                    Está en fechas de matrícula
                                @else
                                    No está en fechas de matrícula
                                @endif
                            </h4>
                            <hr>
                            <p class=text-right>
                                OGE / VICERRECTORADO ACADÉMICO
                            </p>
                            <hr>
                            @if(in_array($alumno->Escuela, [
              '01', '03', '17', '18', '24', '27', '22', '26', '33', '29', '20', '21', '23', '34', '19', '28', '35', '02', '09', '36'
          ]))
                                <a href="{{route('alumno.matricula.create', $alumno)}}"
                                   class="btn btn-primary btn-block">Matricularme</a>
                            @endif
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
