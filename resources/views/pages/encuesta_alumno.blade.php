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
                        <div class="col-md-4 text-center">
                            <img src="{{ asset('/images/logo_frase_md.png')}}"
                                 width="200px" height="50px" alt="Unasam">
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-8 col-md-offset-2">
                            <h4 class="text-thin">
                                Srs. Estudiantes Santiaguinos: <br>
                                Se les solicita responder la siguiente pregunta con honestidad.
                            </h4>
                        </div>
                    </div>
                    <hr>
                    <form action="{{route('lectura.store')}}" method="POST">
                        <input type="hidden" name="anuncio_id" value="10">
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
                                <iframe src="https://docs.google.com/forms/d/e/1FAIpQLSfKH_1i1exto4pDaOCQi0_14I7TfQhGp87jx_aD3bYxkSexCA/viewform?embedded=true" width="640" height="747" frameborder="0" marginheight="0" marginwidth="0">Cargando…</iframe>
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
