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
                        <form action="{{route('lectura.store')}}" method="POST">
                            <input type="hidden" name="anuncio_id" value="7">
                            {{csrf_field()}}
                            {{--}}
                            <div class="row">
                                <div class="col-md-6 col-md-offset-3">
                                    <div class="form-group">
                                        <label for="ColegioProcedencia" class="control-label">Colegio de
                                            procedencia: </label>
                                        <select name="ColegioProcedencia" id="ColegioProcedencia" class="form-control">
                                            @foreach($colegios as $colegio)
                                                <option value="{{$colegio->ColegioProcedencia}}"
                                                        {{$colegio->ColegioProcedencia == user()->ColegioProcedencia?'selected':''}}>{{utf8_encode($colegio->Descripcion)}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            --}}
                            <div class="row">
                                <div class="col-md-12">
                                    <iframe src="https://docs.google.com/forms/d/e/1FAIpQLScxQYGgEZdZVTlOXIz2VzbR3KPJec0J6OEQDisOLDRkk0ip6A/viewform?embedded=true" width="640" height="729" frameborder="0" marginheight="0" marginwidth="0">Cargando…</iframe>                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6 col-md-offset-3">
                                    <div class="form-group">
                                        <button type="submit"
                                                class="btn btn-block btn-rounded btn-hover-primary btn-bordered-primary btn-default btn-lg btn-labeled fa fa-save">
                                            Guardar mi respuesta.
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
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
