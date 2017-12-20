@extends('layout.principal')
@section('pagetitle', 'Encuesta')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Encuesta</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="col-md-12">
        <div class="panel panel-primary panel-colorful-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Encuesta MINEDU</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12 text-right">
                        <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                             width="350px" height="90px" alt="Unasam">
                        <h4 class="text-center pull-right">Vicerrectorado académico <br>
                            <small> Oficina General de Estudios</small>
                        </h4>
                    </div>
                </div>
                <div class="row">
                    <h5>
                        Srs. Estudiantes Santiaguinos: <br>
                        Se les solicita acceder al link: y responder responsablemente la encuesta requerida, la cual
                        <b>es requisito para el proceso de licenciemiento</b> de nuestra Universidad.
                        <br>
                        Gracias por su apoyo
                    </h5>
                </div>
                <div class="row">
                    <div class="col-md-12 text-right">
                        <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                             width="350px" height="90px" alt="Unasam">
                        <h4 class="text-center pull-right">Vicerrectorado académico <br>
                            <small> Oficina General de Estudios</small>
                        </h4>
                    </div>
                </div>
                <hr>

                <form action="{{route('encuesta.store')}}" method="POST">
                    {{csrf_field()}}
                    <div class="col-md-12">
                        <iframe src="https://form.jotformz.com/71296561349666"
                                width="100%" height="700" frameborder="0" marginheight="0" marginwidth="0">Loading...
                        </iframe>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <button type="submit"
                                    class="btn btn-hover-primary btn-default btn-lg btn-labeled fa fa-save">
                                Declaro haber completado la encuesta.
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