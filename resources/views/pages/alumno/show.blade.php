@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Mis datos</h1>
@endsection

@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
    <li><a href="{{url('alumno')}}">Alumno</a></li>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">{{$alumno->NombreCompleto}}</h3>
                </div>
                <div class="panel-body">
                    <p><span class="text-bold">Nombre completo:</span>{{$alumno->NombreCompleto}}</p>

                    <p><span class="text-bold">Código:</span>{{$alumno->id}}</p>

                    <p><span class="text-bold">Escuela:</span>{{$alumno->escuelas->Descripcion}}</p>

                    <p><span class="text-bold">Curricula:</span>{{$alumno->Curricula}}</p>

                    <p><span class="text-bold">Dni:</span>{{$alumno->Dni}}</p>

                    <p><span class="text-bold">Direccion:</span>{{$alumno->Direccion}}</p>

                    <p><span class="text-bold">Telefono:</span>{{$alumno->Telefono}}</p>

                    <p><span class="text-bold">Celular:</span>{{$alumno->Celular}}</p>

                    <p><span class="text-bold">Email:</span>{{$alumno->Email}}</p>
                </div>
                <div class="panel-footer">
                    @if(guard()=='alumno')
                        <a href="{{route('alumno.edit',$alumno)}}" class="btn btn-mint btn-labeled fa fa-edit">Editar
                            información</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@section('containerclass','aside-in aside-left aside-bright')
@section('aside')

    <div class="text-center pad-all">
        <div class="pad-ver">
            <img src='{{asset("images/av".($alumno->Varon?'1':'6').".png")}}' class="img-lg img-border img-circle"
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
    <link href='{{elixir('css/plugins/datatables.css')}}' rel="stylesheet">
@endsection
@section('js')
    <script src='{{elixir('js/plugins/datatables.js')}}'></script>
    <script>

        $('#AlumnoPerfil').attr('class', 'active');
    </script>
@endsection
