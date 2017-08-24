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
                    <h5>Por favor complete la encuesta, si ya lo hizo, active el botón "Declaro haber completado la
                        encuesta al final de la página. Gracias</h5>
                </div>
                <form action="{{route('encuesta.store')}}" method="POST">
                    {{csrf_field()}}
                    <div class="col-md-12">
                        {{----}}
                        <iframe src="https://docs.google.com/forms/d/e/1FAIpQLScOUaUH5Vk8PpNXg1hFQsjc0Ed5cVheKoZUvDgugZfVOghSYQ/viewform?embedded=true"
                                width="100%" height="550" frameborder="0" marginheight="0" marginwidth="0">Loading...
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