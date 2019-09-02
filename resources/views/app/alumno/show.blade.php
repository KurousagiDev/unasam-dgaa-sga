@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')

    {{--}}<div class="fixed-fluid">
        <div class="col-md-12">
            <h3 class="text-bold text-center" style="color: #f5f8fa">
                {{$titulo}}
            </h3>
        </div>

    </div>--}}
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

                    <div class="panel">
                        <div class="panel-body">
                            <h2>La prematrícula del semestre 2018-2 se encuentra habilitada</h2>
                            <a href="{{route('alumno.prematricula.create', $alumno)}}" class="btn btn-sm btn-primary pull-right" type="submit"><i
                                        class="psi-right-4 icon-fw"></i> Ir a prematrícula
                            </a>
                        </div>
                    </div>
                     --}}
                    {{--Cursos matrículados--}}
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
