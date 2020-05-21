@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')
    <!--div class="fixed-fluid">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <img src="/images/bg/bg_pronabec_20192.png" style="width: 100%" alt="">
                        </div>
                        <div class="col-md-6" style="vertical-align: middle">
                            <div class="row">
                                <div class="col-md-12  text-center">
                                    <h3>Beca Permanencia Académica</h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12  text-center">
                                    <p>Se convova a los estudiantes que obtuvieron la Beca Permanencia para el día 11
                                        de setiembre en el auditorio Cesar Carranza Saravía del local central de la UNASAM (Telemática), a partir de las 10:00am hasta la 01:00pm</p>
                                    <p>Verifica tu resultado en:</p>
                                    <a class="btn-link" href="http://www.pronabec.gob.pe/beca-permanencia-academica/">http://www.pronabec.gob.pe/beca-permanencia-academica/</a>
                                    <ul class="list-inline">
                                        <li class="tag tag-sm">#UNASAM</li>
                                        <li class="tag tag-sm">#OGRSU</li>
                                        <li class="tag tag-sm">#RSU</li>
                                        <li class="tag tag-sm">#Pronabec</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div-->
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
                    <div class="panel">
                        <div class="panel-body">
                            <h2>La prematrícula al semestre 2020-1 esta habilitada</h2>
                            <a href="{{route('alumno.prematricula.create',[$alumno])}}"
                               class="btn btn-sm btn-primary pull-right" type="submit"><i
                                        class="psi-right-4 icon-fw"></i> Ir a la prematrícula
                            </a>
                        </div>
                    </div>

                    {{--Cursos matrículados
                     @include('app.alumno._show.cursos', ['alumno' => $alumno])
                     --}}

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
