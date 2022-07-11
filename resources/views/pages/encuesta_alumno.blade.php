@extends('layout.principal')
@section('pagetitle', 'Encuesta')

{{-- Content --}}
@section('content')
    <div class="row">
        <div class="col-md-2">
        </div>
        <div class="col-md-8">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img src="{{ asset('/images/logo_frase_md.png') }}"
                                 width="200px" height="50px" alt="Unasam">
                        </div>
                        <!--div class="col-md-4 text-center">
                                <img src="{{ asset('/images/logo_pmesut.png') }}"
                                     width="200px" height="50px" alt="PMESUT">
                            </div>
                            <div class="col-md-4 text-center">
                                <img src="{{ asset('/images/logo_british.png') }}"
                                     width="200px" height="50px" alt="British Council">
                            </div-->
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-xs-12">
                            <h4>Por favor complete la encuesta a continuación. </h4>
                        </div>
                    </div>
                    <form action="{{ route('lectura.store') }}" method="POST">
                        <input type="hidden" name="anuncio_id" value="28">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-12">
                                <iframe src="https://forms.office.com/pages/responsepage.aspx?id=CTvSxQGv7EqrdHpdHaAQhO59dC4HZ4xGtINnoLnlXKZUNjY4TFhIUzBEUUc1Rk1ITkZYQTlaNzQyRi4u" width="100%" height="747" frameborder="0" marginheight="0" marginwidth="0">Cargando…</iframe>
                                <!--iframe src="https://forms.office.com/Pages/ResponsePage.aspx?id=CTvSxQGv7EqrdHpdHaAQhO59dC4HZ4xGtINnoLnlXKZUMUpDTklVOU1RRjEwTTVUMUIzUDlITTNTWC4u" width="100%" height="747" frameborder="0" marginheight="0" marginwidth="0">Cargando…</iframe-->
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
    <style>
        #page-title,
        .breadcrumb {
            padding: 0;
            margin: 0;
        }

    </style>
@endsection
@section('js')
@endsection
