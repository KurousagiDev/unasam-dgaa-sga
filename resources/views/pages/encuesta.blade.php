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
                    <div class="col-md-8 col-md-offset-2" style="text-align: justify">
                        <h4>Acciones de Ecoeficiencia Digital en el contexto de la Gestión Académica de la UNASAM</h4>
                        <p>
                            Posterior a:
                        </p>
                        <ul>
                            <li>La Distribución de Carga Académica y registro en el SGA (Hasta el 05/04/2019)</li>
                            <li>Elaboración de Horarios de Clases y registro en el SGA (Hasta el 09/04/2019)</li>
                        </ul>
                        <ol>
                            <li>El Docente debe consultar en el SGA lo siguiente:</li>
                            <ul>
                                <li>Su Carga académica</li>
                                <li>Su Horario de clases</li>
                            </ul>
                            <li>
                                Así como debe enterarse, que el Director de Departamento Académico, requiere el registro
                                / actualización en el SGA de la siguiente información:
                            </li>
                            <ul>
                                <li>Elaboración del sílabo de cada materia asignada en su Carga Académica. Si el sílabo
                                    es
                                    elaborado con enfoque por competencias registrar la información en el SGA. Otro caso
                                    subir el archivo digital en formato PDF
                                </li>
                                <li>Actualización del Legajo Personal en el SGA</li>
                                <li>Registro de las actividades semanales de 40 horas y 32 horas para docentes nombrados
                                    y
                                    contratados respectivamente en el SGA
                                </li>
                            </ul>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="panel-footer">
                <form action="{{route('lectura.store')}}" method="POST">
                    <input type="hidden" name="anuncio_id" value="5">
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
                                Declaro haber leído este comunicado.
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
