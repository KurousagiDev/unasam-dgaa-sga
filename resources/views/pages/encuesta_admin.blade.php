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
                <h3 class="panel-title">DIRECTIVA 2017-II</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <h5>Proyecto de directiva 2017-II. Por favor lea el documento, recuerde enviar sus observaciones al correo <strong>ogeunasamoficial@gmail.com</strong>, y haga click en el botón "He leído y acepto tener conociemiento de los contenidos del proyecto de Directiva 005-2017" para continuar.</h5>
                </div>
                <form action="{{route('encuesta.store')}}" method="POST">
                    {{csrf_field()}}
                    <div class="col-md-12">
                        {{----}}
                        <iframe src="/res/Directiva005-2017-II.pdf"
                                width="100%" height="550" frameborder="0" marginheight="0" marginwidth="0">Loading...
                        </iframe>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <button type="submit"
                                    class="btn btn-hover-primary btn-default btn-lg btn-labeled fa fa-save">
                                He leído y acepto tener conociemiento de los contenidos del proyecto de Directiva 005-2017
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