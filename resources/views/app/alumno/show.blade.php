@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')
    @if($beca)
        <div class="fixed-fluid">
            <div class="col-md-12">
                <div class="panel panel-bordered-primary">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <img src="/images/bg/bg_pronabec_2021_1.png" style="width: 100%" alt="">
                            </div>
                            <div class="col-md-6" style="vertical-align: middle">
                                <div class="row">
                                    <div class="col-md-12  text-center">
                                        <h3>Beca Permanencia Académica</h3>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12  text-center">
                                        <p>
                                            AVISO: "Usted cumple con MEDIO SUPERIOR/ TERCIO/QUINTO/DECIMO/ PRIMER O
                                            SEGUNDO PUESTO", puede participar en el concurso de beca de permanencia;
                                            consulte las bases y puede descargar su constancia de alto rendimiento en el
                                            siguiente link.
                                        </p>
                                        <ul class="list-inline">
                                            <li class="tag tag-sm">#UNASAM</li>
                                            <li class="tag tag-sm">#OGRSU</li>
                                            <li class="tag tag-sm">#RSU</li>
                                            <li class="tag tag-sm">#Pronabec</li>
                                        </ul>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-xs-12">
                                        <a class="btn btn-primary" href="{{route('pages.alumno.constancia', [$alumno, 'pdf' => 1])}}">Constancia
                                            de rendimiento</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="fixed-fluid">
            <div class="col-md-12">
                <div class="panel panel-bordered-primary">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <object id="silabo-container"
                                        data="/res/instructivo20201.pdf"
                                        type="application/pdf"
                                        width="100%"
                                        height="500px">
                                </object>
                            </div>
                            <div class="col-md-6" style="vertical-align: middle">
                                <div class="row">
                                    <div class="col-md-12  text-center">
                                        <h3>Instructivo Digital - N° 004-OGE-2020</h3>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12  text-center">
                                        <p><b>Proceso:  </b>Matricula regular a través del SGA</p>
                                        <p><b>Contexto: </b>Continuidad del servicio educativo superior universitario, en el marco de la emergencia sanitaria por la COVID-19</p>
                                        <p><b>Temporalidad: </b>Semestre Académico 2020-1</p>
                                    </div>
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
                    <div class="panel">
                        <div class="panel-body">
                            <h2>La matrícula del semestre 2021-1 esta activa:</h2>
                            <a href="{{route('alumno.matricula.create',[$alumno])}}"
                               class="btn btn-sm btn-primary pull-right" type="submit"><i
                                        class="psi-right-4 icon-fw"></i> Ir a la matrícula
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
