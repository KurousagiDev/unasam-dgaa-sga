@extends('layouts.nifty3.app')
@section('pagetitle', 'Encuestas')

{{-- Cabecera --}}
@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item active"><a href="/">Inicio</a></li>
                </ol>
            </nav>
            <!-- END : Breadcrumb -->
            <h1 class="page-title mb-0 mt-2">Encuestas</h1>
            <p class="lead">
                Por favor responda a la siguiente encuesta.
            </p>
        </div>

    </div>

@endsection


{{-- Content --}}
@section('content')
    <div class="row">
        <div class="col-md-2">
        </div>
        <div class="col-md-8">
            <div class="card" id="app">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 text-center">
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
                        <div class="col-12">
                            <!--h4>Por favor complete la encuesta a continuación. </!--h4-->
                        </div>
                    </div>
                    <form action="{{ route('lectura.store') }}" method="POST">
                        
                        @if(user()->Escuela == 25)
                        <input type="hidden" name="anuncio_id" value="65">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-12">
                                <iframe src="https://docs.google.com/forms/d/e/1FAIpQLScW-PTKRjMD-Ddk7zJxE7rBeRseKvRUgF67w1DRE9qSBW0qWw/viewform" width="100%" height="747" frameborder="0" marginheight="0" marginwidth="0">Cargando…</iframe>
                                <!--iframe src="https://unmsm.online/redcap/surveys/?s=AF8LTTHDRH8JYMCN" width="100%" height="747" frameborder="0" marginheight="0" marginwidth="0">Cargando…</!--iframe-->
                            </div>
                        </div>
                        @else
                          <input type="hidden" name="anuncio_id" value="64">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-12">
                                <iframe src="https://docs.google.com/forms/d/e/1FAIpQLSedVijDteQ_vCycjsgbbb6dLPBSeVtoqlwcy3LCygjiaPp-xQ/viewform" width="100%" height="747" frameborder="0" marginheight="0" marginwidth="0">Cargando…</iframe>
                                <!--iframe src="https://unmsm.online/redcap/surveys/?s=AF8LTTHDRH8JYMCN" width="100%" height="747" frameborder="0" marginheight="0" marginwidth="0">Cargando…</!--iframe-->
                            </div>
                        </div>
                        @endif
                        <hr>
                        <div class="row">
                            <div class="col-12 text-center">
                                <div class="form-group">
                                    <button type="submit"
                                            class="btn btn-primary btn-lg fa fa-save">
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
