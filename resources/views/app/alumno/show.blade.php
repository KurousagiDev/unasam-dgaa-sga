@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')
    @if(!$alumno->solicitoCarne)
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <img src="/images/revision_carne.png" style="width: 100%" alt="">
                        </div>
                        <div class="col-md-6" style="vertical-align: middle">
                            <div class="row">
                                <div class="col-md-12  text-center">
                                    <h3>PROCESO DE SOLICITUD DE CARNÉ UNIVERSITARIO</h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12  text-center">
                                    <h4>Estimados estudiantes santiaguinos, verifiquen que sus fotografías cumplan con
                                        los
                                        requisitos, en el siguiente aplicativo:</h4>
                                </div>
                            </div>
                            <div class="row mar-top pad-top">
                                <div class="col-md-12 text-center">
                                    <p>
                                        <a href="https://www.carneuniversitario.com.pe/Sunedu.Webapp/validarfoto.aspx"
                                           class="btn btn-mint btn-lg">Ir a la validación de fotos de carné</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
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
