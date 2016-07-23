@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">{{$alumno->NombreCompleto}}</h1>
@endsection

@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
    <li><a href="{{url('alumno')}}">Alumno</a></li>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-bordered-primary panel-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Especificaciones</h3>
                </div>
                <div class="panel-body">
                    <form action="{{route('alumno.photo.store', $alumno)}}" method="POST" enctype="multipart/form-data">
                        {{csrf_field()}}
                        <div class="row">
                            <img src="/res/fotos/{{user()->alumno}}.jpg"
                                 onerror="{{'this.src="'.asset("images/av".(user()->Varon?'1':'6').".png".'"')}}"
                                 class="ui-draggable" id="image" width="240" height="280">
                        </div>
                        <input type="file" id="imgInp" class="btn" name="foto">

                        <div class="row">
                            <button type="submit" class="btn btn-primary btn-labeled fa fa-upload">Subir</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-bordered-primary panel-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Especificaciones</h3>
                </div>
                <div class="panel-body">
                    <h5>La imagen debe cumplir con las siguientes especificaciones:</h5>

                    <div class="list-group">
                        <a class="list-group-item active" href="#">Requisitos</a>
                        <a class="list-group-item" href="#">Imagen a color con fondo blanco</a>
                        <a class="list-group-item" href="#">Tomada de frente</a>
                        <a class="list-group-item" href="#">No se permiten fotos con gafas o lentes de
                            color oscuro (a excepción de los invidentes)</a>
                        <a class="list-group-item" href="#">No se permiten fotos con gorra.</a>
                        <a class="list-group-item" href="#">La imagen debe enfocarse en el rostro del
                            estudiante a partir de los hombros.</a>
                        <a class="list-group-item" href="#">No mostrar medio cuerpo.</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/jquery-ui.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/plugins/cropper.min.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/jquery-ui.min.js')}}"></script>
    <script src="{{asset('js/plugins/cropper.min.js')}}"></script>
    <script>
        $(document).ready(function () {
            // Apply jrac on some image.
            $('#imagen').cropper({
                minCropBoxWidth: 240,
                minCropBoxHeight: 288,
                crop: function (e) {

                }
            });

            function readURL(input) {

                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function (e) {
                        $('#image').attr('src', e.target.result);
                    };

                    reader.readAsDataURL(input.files[0]);
                }
            }

            $("#imgInp").change(function () {
                readURL(this);
            });

            @if (Session::has('message'))
                $.niftyNoty({
                type: "success",
                container: "floating",
                title: "Completado",
                message: '{{Session::get('message')}}',
                closeBtn: true,
                timer: 4000
            });
            @endif
        });
    </script>
@endsection
