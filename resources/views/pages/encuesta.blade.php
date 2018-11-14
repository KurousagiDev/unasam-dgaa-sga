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
                <h3 class="panel-title">Encuesta</h3>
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
                        Estimado(a). Docente: <br>
                        Se les solicita completar la encuesta:
                        Gracias por su apoyo
                    </h4>
                </div>
                <hr>
                <form action="{{route('encuesta.store')}}" method="POST">
                    {{csrf_field()}}
                    <div class="row">
                        <div class="col-md-12">
                            <iframe src="https://docs.google.com/forms/d/e/1FAIpQLSfSPJRxllBuCkInikcR6ZRTTHtxpH_3atqVGzEXQ7O3StFEWw/viewform?embedded=true"
                                    width="100%" height="700" frameborder="0" marginheight="0" marginwidth="0">
                                Loading...
                            </iframe>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 col-md-offset-3">
                            <div class="form-group">
                                <button type="submit"
                                        class="btn btn-block btn-rounded btn-hover-primary btn-bordered-primary btn-default btn-lg btn-labeled fa fa-save">
                                    Declaro haber leído las normas del laboratorio.
                                </button>
                            </div>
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
