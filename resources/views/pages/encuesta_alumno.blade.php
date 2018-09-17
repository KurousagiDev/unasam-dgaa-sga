@extends('layout.principal')
@section('pagetitle', 'Encuesta')

{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary" id="app">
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
                            Estimado(a). Estudiante Santiaguino(a): <br>
                            Por favor lea el siguiente documento, sobre las normas a seguir en los laboratorios de Biología.
                        </h4>
                    </div>
                    <hr>
                    <form action="{{route('encuesta.store')}}" method="POST">
                        {{csrf_field()}}
                        <div class="row">
                            <div class="col-md-12">
                                <iframe src="/res/ManualBiologia.pdf"
                                        width="100%" height="700" frameborder="0" marginheight="0" marginwidth="0">
                                    Loading...
                                </iframe>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4 col-md-offset-4">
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
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        #page-title, .breadcrumb {
            padding: 0;
            margin: 0;
        }
    </style>
@endsection
@section('js')
@endsection
