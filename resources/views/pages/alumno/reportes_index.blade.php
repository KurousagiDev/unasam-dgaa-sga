@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">{{$alumno->Nombre}}</h1>
@endsection

@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
    <li><a href="{{url('alumno')}}">Alumno</a></li>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row">
        @if (guard()=='admin')
            <div class="col-md-4">
                <div class="panel panel-bordered-primary panel-primary" id="app">
                    <div class="panel-heading">
                        <h3 class="panel-title">Reportes</h3>
                    </div>
                    <div class="panel-body">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-item-sm list-group-item-mint">Proceso de matrícula</a>

                            <a class="list-group-item" href="{{route('alumno.matricula.index', $alumno)}}">Fichas de
                                matricula</a>
                            <a class="list-group-item"
                               href="{{route('alumno.matricula.create', $alumno)}}">Matrícula</a>
                            <a href="#" class="list-group-item list-item-sm list-group-item-mint">Notas</a>

                            <a class="list-group-item"
                               href="{{route('alumno.boleta_notas.show',  [$alumno->getId(), config('settings')->semestre])}}">Boleta
                                de notas general</a>
                            <a class="list-group-item"
                               href="{{route('alumno.nota.index',  [$alumno->getId(), config('settings')->semestre])}}">Boleta
                                de notas detallado</a>
                            <a href="#" class="list-group-item list-item-sm list-group-item-mint">Documentos</a>

                            <a class="list-group-item" href="{{route('alumno.rci.show', $alumno)}}">RCI</a>
                            <a class="list-group-item"
                               href="{{route('alumno.consolidado_notas.show', [$alumno->getId(), config('settings')->semestre, 'tipo' => 'historico'])}}">Consolidado
                                de notas histórico</a>
                            <a class="list-group-item"
                               href="{{route('alumno.consolidado_notas.show', [$alumno->getId(), config('settings')->semestre, 'tipo' => 'aprobados'])}}">Consolidado
                                de notas aprobadas</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
@section('containerclass','aside-in aside-left aside-bright')
@section('aside')
    <div class="text-center pad-all">
        <div class="pad-ver">
            <img src='{{asset("res/fotos/".$alumno->alumno.".jpg")}}' class="img-lg img-border img-circle"
                 alt="Profile Picture">
        </div>
        <h4 class="text-lg text-overflow mar-no">{{ucwords(strtolower($alumno->ApellidoPaterno . ' ' .$alumno->Nombre))}}</h4>

        <p class="text-sm">{{ucfirst(strtolower($alumno->escuelas->Descripcion))}}</p>

        <div class="pad-ver btn-group">
            <a title="" href="#" class="btn btn-icon btn-hover-primary fa fa-facebook icon-lg add-tooltip"
               data-original-title="Facebook" data-container="body"></a>
            <a title="" href="#" class="btn btn-icon btn-hover-info fa fa-twitter icon-lg add-tooltip"
               data-original-title="Twitter" data-container="body"></a>
            <a title="" href="#" class="btn btn-icon btn-hover-danger fa fa-google-plus icon-lg add-tooltip"
               data-original-title="Google+" data-container="body"></a>
            <a title="" href="#" class="btn btn-icon btn-hover-mint fa fa-envelope icon-lg add-tooltip"
               data-original-title="Email" data-container="body"></a>
        </div>
        <button class="btn btn-block btn-success">Seguir</button>
    </div>
    <hr>
    <ul class="list-group bg-trans">

        {{--Detalles del perfil--}}
        <li class="list-group-item list-item-sm">
            <i class="fa fa-home fa-fw"></i> {{ucwords(strtolower($alumno->Direccion))  }}
        </li>
        <li class="list-group-item list-item-sm">
            <i class="fa fa-clock-o fa-fw"></i>{{Carbon::now()}}
        </li>
        <li class="list-group-item list-item-sm text-primary text-semibold">
            <a href="#" class="btn-link">
                <i class="fa fa-globe fa-fw"></i>{{strtolower($alumno->PaginaWeb)}}
            </a>
        </li>
    </ul>
    <hr>
    <div class="pad-hor">
        <h5>Sobre mí:</h5>
        <small class="text-thin">
            {{--Texto Aqui--}}
        </small>
    </div>
    <hr>
    <div class="text-center clearfix">
        <div class="col-xs-6">
            <p class="h3">{{ $alumno->Curricula}}</p>
            <small class="text-muted">Currícula</small>
        </div>
        <!--
        <div class="col-xs-6">
            <p class="h3">7,345</p>
            <small class="text-muted">Friends</small>
        </div>
        -->
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/bootstrap-datepicker.js')}}"></script>
    <script>

        new Vue({
            el: '#app',
            data: {
                visible: true,
                Dni: '',
                Direccion: '',
                Telefono: '',
                Celular: '',
                FechaNacimiento: '',
                Email: '',
                PaginaWeb: ''
            },
            ready: function () {
                $('#FechaNacimiento').datepicker();
            },
            methods: {
                submit: function () {
                    this.visible = false;
                }, error: function () {
                    this.visible = true;
                }, reset: function () {
                    this.visible = true;
                }
            }
        });


        @if (Session::has('error'))

        $(document).ready(function () {
            $.niftyNoty({
                type: "danger",
                container: "floating",
                icon: 'fa fa-warning fa-2x',
                message: '{{Session::get('error')}}',
                title: 'Error',
                closeBtn: true,
                timer: 5000
            });
        });

        @endif

    $('#AlumnoPerfil').attr('class', 'active');
    </script>
@endsection
