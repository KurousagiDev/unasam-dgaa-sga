@extends('layout.principal')
@section('pagetitle', 'Encuesta')

{{-- Cabecera --}}
@section('title')
    <h1 class="page-header text-overflow">Anuncios</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{ url('/') }}">Inicio</a></li>
@endsection

{{-- Content --}}
@section('content')
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img src="{{ asset('/images/logo_frase_md.png') }}"
                                 width="200px" height="50px" alt="Unasam">
                        </div>
                    </div>
                    <hr>
                    <form action="{{ route('lectura.store') }}" method="POST">
                        <input type="hidden" name="anuncio_id" value="59">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Por favor complete la encuesta a continuación. </h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <iframe src="https://forms.cloud.microsoft/pages/responsepage.aspx?id=CTvSxQGv7EqrdHpdHaAQhIFgBnGTfutJuR2WQkR2rc9UOE9JS0lJWjdUTEdFMlY5SEw2WE5WNkRDUi4u" width="100%" height="547" frameborder="0"
                                            marginheight="0" marginwidth="0">Cargando…</iframe>
                                <!--iframe src="https://unmsm.online/redcap/surveys/?s=AF8LTTHDRH8JYMCN" width="100%" height="747" frameborder="0" marginheight="0"
                                        marginwidth="0">Cargando…</!--iframe-->

                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6 col-md-offset-3">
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
{{-- Custom Imports --}}
@section('css')
    <link rel="stylesheet" href="{{ asset('css/plugins/bootstrap-datepicker.css') }}">
@endsection
@section('js')
    <script src="{{ asset('js//plugins/bootstrap-datepicker.js') }}"></script>
    <script src="{{ elixir('js/trabajador.js') }}"></script>
@endsection
