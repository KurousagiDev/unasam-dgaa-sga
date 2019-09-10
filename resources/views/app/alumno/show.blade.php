@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')
    <div class="fixed-fluid">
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
                                    <h4>Se convova a los estudiantes que obtuvieron la Beca Permanencia para el día 11
                                        de setiembre en el auditorio Cesar Carranza Saravía del local central de la UNASAM (Telemática), a partir de las 10:00am hasta la 01:00pm</h4>
                                    <h4>Verifica tu resultado en:</h4>
                                    <a class="btn-link" href="http://www.pronabec.gob.pe/beca-permanencia-academica/">http://www.pronabec.gob.pe/beca-permanencia-academica/</a>

                                    #UNASAM #OGRSU #RSU #Pronabec
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12  text-center">
                                    <h2>Comunicado</h2>
                                    <h3>Por motivos de fuerza mayor el inicio del Taller de mentoring y
                                        acompañamiento 2019-1 ha sido reprogramado a las siguientes fechas: <br>
                                        11, 12 de abril, fecha del último día por decidirse.</h3>
                                    <h3>Esperamos su comprensión.</h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12" style="font-size: 15px">
                                    <!--ul>
                                        <li>El control de asistencia se realizará en forma digital</li>
                                        <li>Para la certificación se considerará la asistencia en su totalidad de
                                            los días <b>03, 04 y 05 de abril</b> (mañana y tarde) y la presentación
                                            del producto
                                            requerido en el taller.
                                        </li>
                                        <li>Se recomienda portar laptop para los talleres.</li>
                                    </ul-->
                                </div>
                            </div>
                            <div class="row">
                            <!--div class="col-md-12 text-right">
                                        Quedan {{120-$inscritos}} cupo(s).

                                    </div-->
                            </div>
                            <hr>
                            <!--div class="row" v-if="inscrito == 0">
                                <div class="col-md-12  text-center">
                                    <button class="btn btn-info btn-lg" @click="inscribirse">Inscribirse</button>
                                </div>
                            </div>
                            <div class="row" v-if="inscrito == 1">
                                <div class="col-md-12  text-center">
                                    <h4 class="text-success">Ya está inscrito</h4>
                                </div>
                            </div-->
                            <div class="row">
                                <div class="col-md-12  text-center">
                                    <h4 class="text-danger">Cupos agotados</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
                            <h2>La matrícula del semestre 2019-2 se encuentra habilitada</h2>
                            <a href="{{route('alumno.matricula.create', $alumno)}}"
                               class="btn btn-sm btn-primary pull-right" type="submit"><i
                                        class="psi-right-4 icon-fw"></i> Ir a matrícula
                            </a>
                        </div>
                    </div>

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
