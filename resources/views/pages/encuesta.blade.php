@extends('layout.principal')
@section('pagetitle', 'Encuesta')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Anuncios</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="col-md-12">
        <div class="panel panel-bordered-primary" id="app">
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
                    <div class="col-md-4 text-center">
                        <img src="{{ asset('/images/logo_ogevl_md.png')}}"
                             width="150px" height="50px" alt="Unasam">
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h4 class="text-thin">
                            Compromiso
                        </h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8 col-md-offset-2">
                        <p>Yo, {{utf8_encode(user()->NombreCompleto)}}, docente del departamento académico
                            de {{user()->departamento->nombre}} de la UNASAM, me compromero a cumplir las funciones
                            estipuladas en la Directiva N° 001-2019-UNASAM-VRAC-OGE "Normas Operativas para la
                            Implementación y Desarrollo del ciclo de Recuperación 2019-0 de la UNASAM", aprobada con
                            Resolución Rectoral N°045-2019-UNASAM, referidas a las siguientes actividades (inciso 5.2.4
                            sobre las funciones de los docentes):</p>
                        <ul>
                            <li>Registro de asistencia a través del SGA</li>
                            <li>Registro de información en el SGA (Sílabos, fórmulas, notas)</li>
                            <li>Uso del Campus Digital de Aprendizaje (ex SVA)</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="panel-footer">
                <form action="{{route('lectura.store')}}" method="POST">
                    <input type="hidden" name="anuncio_id" value="4">
                {{csrf_field()}}
                <!--div class="row">
                          <div class="col-md-12">
                              <?php
                /*
            $suma = DB::connection('sqlsrv')->select("SELECT SUM(CASE WHEN C.TipoCurso ='O' THEN C.NumeroCreditos END) AS 'obligatorios',
    SUM(CASE WHEN C.TipoCurso ='E' THEN C.NumeroCreditos END) AS 'electivos' FROM Curso C
    INNER JOIN Rendimiento R ON C.Curso = R.Curso AND C.Escuela = R.Escuela AND C.Curricula = R.Curricula
    WHERE R.Alumno = ? AND R.Escuela = ? AND R.Curricula = ? AND (R.TipoAprobado = ? OR R.TipoAprobado = ?) AND R.Promedio > ?", [
                user()->alumno, user()->Escuela, user()->Curricula, 'M', 'E', 10
            ])[0];
            $curricula = App\Curricula::where('Escuela', user()->Escuela)->where('Curricula', user()->Curricula)->first();
            @if($suma->obligatorios >= $curricula->CreditosMinimosObligatorios && $suma->electivos >= $curricula->CreditosMinimosElectivos)


            @endif
            */
                ?>
                        <iframe src="https://docs.google.com/forms/d/e/1FAIpQLScdVj1ZJeccvK2rA0SWmzTbnsOKV2yp0V0elbu7_wKzLq8Mag/viewform?embedded=true"
                                width="100%" height="700" frameborder="0" marginheight="0" marginwidth="0">
                            Loading...
                        </iframe>
                    </div>
                </div-->
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <button type="submit"
                                    class="btn btn-bordered-primary btn-default btn-labeled fa fa-save">
                                Declaro haber leído y acepto el compromiso.
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">
@endsection
@section('js')
    <script src="{{asset('js//plugins/bootstrap-datepicker.js')}}"></script>
    <script src="{{elixir('js/trabajador.js')}}"></script>
@endsection
