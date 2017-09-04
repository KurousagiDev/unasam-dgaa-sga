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
                <h3 class="panel-title">COMUNICADO  IMPORTANTE</h3>
            </div>

            <div class="panel-body">
                <div class="row">
                    <h2>SOBRE LA PREMATRÍCULA – 2017-II</h2>
                </div>
                <hr>
                <form action="{{route('encuesta.store')}}" method="POST">
                    {{csrf_field()}}
                    <div class="col-md-12">
                        <h3> SE COMUNICA A TODOS LOS ESTUDIANTES QUE LA PREMÁTRICULA SE REALIZARÁ <strong>A PARTIR DEL DÍA 07 DE
                            SETIEMBRE HASTA EL DÍA 09 DEL MISMO.</strong>
                            ESTE PROCESO ES OBLIGATORIO Y NECESARIO PARA LA MATRÍCULA.</h3>

                        <h4 class="text-thin">
                            Por favor hacer click sobre el siguiente botón para continuar.
                        </h4>
                        {{--
                        <iframe src="https://docs.google.com/forms/d/e/1FAIpQLScOUaUH5Vk8PpNXg1hFQsjc0Ed5cVheKoZUvDgugZfVOghSYQ/viewform?embedded=true"
                                width="100%" height="550" frameborder="0" marginheight="0" marginwidth="0">Loading...
                        </iframe>--}}
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <button type="submit"
                                    class="btn btn-hover-primary btn-default btn-lg btn-labeled fa fa-save">
                                Acepto haber leído este aviso.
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