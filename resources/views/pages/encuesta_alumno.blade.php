@extends('layout.principal')
@section('pagetitle', 'Encuesta')

{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Encuesta de Satisfacción - MINEDU</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img src="{{ asset('/images/logo_frase_md.png')}}"
                                 width="200px" height="50px" alt="Unasam">
                        </div>
                        <div class="col-md-4 text-center">
                            <h5 class="text-center">Vicerrectorado académico <br>
                                <small> Oficina General de Estudios</small>
                            </h5>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <h4 class="text-thin">
                            Srs. Estudiantes Santiaguinos: <br>
                            Se les solicita completar la encuesta:
                            Gracias por su apoyo
                        </h4>
                    </div>
                    <hr>
                    <form action="{{route('encuesta.store')}}" method="POST">
                        {{csrf_field()}}
                        <div class="row">
                            <div class="col-md-12">
                                <?php
                                $suma = DB::connection('sqlsrv')->select("SELECT SUM(CASE WHEN C.TipoCurso ='O' THEN C.NumeroCreditos END) AS 'obligatorios',
                        SUM(CASE WHEN C.TipoCurso ='E' THEN C.NumeroCreditos END) AS 'electivos' FROM Curso C
                        INNER JOIN Rendimiento R ON C.Curso = R.Curso AND C.Escuela = R.Escuela AND C.Curricula = R.Curricula
                        WHERE R.Alumno = ? AND R.Escuela = ? AND R.Curricula = ? AND (R.TipoAprobado = ? OR R.TipoAprobado = ?) AND R.Promedio > ?", [
                                        user()->alumno, user()->Escuela,user()->Curricula, 'M', 'E', 10
                                ])[0];

                                $curricula = App\Curricula::where('Escuela', user()->Escuela)->where('Curricula', user()->Curricula)->first();

                                ?>
                                @if($suma->obligatorios >= $curricula->CreditosMinimosObligatorios && $suma->electivos >= $curricula->CreditosMinimosElectivos)
                                    <iframe src="https://docs.google.com/forms/d/e/1FAIpQLSe6hG1E9q0K8oP5yPV_1e_80pT9I3Dcz9ZuqX1spHzHYxPZgg/viewform?embedded=true"
                                            width="100%" height="700" frameborder="0" marginheight="0" marginwidth="0">
                                        Loading...
                                    </iframe>
                                @elseif($suma->obligatorios + $suma->electivos >= 100)
                                    <iframe src="https://docs.google.com/forms/d/e/1FAIpQLSeTdSfU1wt_2V5HbYKZJhVsKJP4iNgwfnEdTXla3S1uIxs9jg/viewform?embedded=true"
                                            width="100%" height="700" frameborder="0" marginheight="0" marginwidth="0">
                                        Loading...
                                    </iframe>
                                @endif
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4 col-md-offset-4">
                                <div class="form-group">
                                    <button type="submit"
                                            class="btn btn-block btn-rounded btn-hover-primary btn-bordered-primary btn-default btn-lg btn-labeled fa fa-save">
                                        Declaro haber completado la encuesta.
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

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
@endsection
