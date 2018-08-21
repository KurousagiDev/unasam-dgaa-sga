@extends('layout.principal')
@section('pagetitle', 'Búsqueda de alumnos')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Búsqueda de alumnos</h1>
@endsection
@section('breadcrumb')

    <div class="row pad-ver mar-btm bg-trans-dark">
        <form action="{{route('alumno.index')}}" method="get">
            <div class='input-group mar-btm col-xs-12 col-sm-10 col-sm-offset-1 pad-hor'>
                <span class="input-group-addon">
					<label class="form-checkbox form-icon active">Solo alumnos activos
                        <input type="checkbox" name="a" class="form-control" checked value="true">
                    </label>
				</span>
                <input type="text" name="q" class="form-control input-lg" placeholder="Buscar..." minlength="4"
                       value="{{$criterio}}">
            <span class="input-group-btn">
			<button type="submit" class="btn btn-default btn-lg btn-labeled fa fa-search" type="button">Buscar</button>
			</span>
            </div>
        </form>
    </div>
@endsection

{{--Content--}}
@section('content')
    @include('errors.common')
    @if (!empty($criterio))
        @foreach($resultados->chunk(4) as $chunk)
            <div class="row">
                @foreach($chunk as $resultado)
                    <div class="col-sm-4 col-md-3">


                        <!-- Contact Widget -->
                        <!---------------------------------->
                        <div class="panel pos-rel">
                            <div class="widget-control text-right">
                                <a href="#" class="add-tooltip btn btn-trans" data-original-title="Activo"><span
                                            class="{{$resultado->Activo?'favorite-color':''}}"><i class="psi-star icon-lg"></i></span></a>

                                <div class="btn-group dropdown">
                                    <a href="#" class="dropdown-toggle btn btn-trans" data-toggle="dropdown"
                                       aria-expanded="false"><i class="psi-dot-vertical icon-lg"></i></a>
                                    <ul class="dropdown-menu dropdown-menu-right" style="">
                                        <li><a href="#"><i class="icon-lg icon-fw psi-pen-5"></i> Editar</a></li>
                                        <li><a href="#"><i class="icon-lg icon-fw pli-recycling"></i>
                                                Desactivar/Activar</a>
                                        </li>
                                        <li class="divider"></li>
                                        <li><a href="#"><i class="icon-lg icon-fw pli-mail"></i> Notificar</a>
                                        </li>
                                        <li><a href="#"><i class="icon-lg icon-fw pli-calendar-4"></i> Ver detalles</a>
                                        </li>
                                        <li><a href="#"><i class="icon-lg icon-fw pli-lock-user"></i> Situación</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="pad-all">
                                <div class="media pad-ver">
                                    <div class="media-left">
                                        <a href="#" class="box-inline">
                                            <img alt="Foto de perfil" class="img-md img-circle"
                                                 src="/res/fotos/{{$resultado->alumno}}.jpg"
                                                 onerror="{{'this.src="'.asset("images/av".(!$resultado->Varon==1?'6':'1').".png".'"')}}"></a>
                                    </div>
                                    <div class="media-body pad-top">
                                        <a href="#" class="box-inline">
                                            <span class="text-lg text-semibold text-main">{{$resultado->NombreCompleto}}</span>

                                            <p class="text-sm">{{$resultado->alumno}}</p>
                                        </a>
                                    </div>
                                </div>
                                <p class="pad-btm bord-bt text-sm">{{$resultado->escuela->nombre}}</p>

                                <div class="text-center pad-to">
                                    <div class="btn-group">
                                        <a href="{{route('alumno.prematricula.create', [$resultado->alumno, config('settings.semestre')])}}" class="btn btn-sm btn-default"><i
                                                    class="pli-consulting icon-lg icon-fw"></i> Prematrícula</a>
                                        <a href="{{route('alumno.matricula.create', [$resultado->alumno, config('settings.semestre')])}}" class="btn btn-sm btn-default"><i
                                                    class="pli-consulting icon-lg icon-fw"></i> Matrícula</a>
                                        <a href="{{route('alumno.reportes', [$resultado->alumno])}}" class="btn btn-sm btn-default"><i
                                                    class="pli-mail icon-lg icon-fw"></i>
                                            Reportes</a>
                                        <a href="{{route('certificados.alumno.solicitudes.index', [$resultado->alumno])}}" class="btn btn-sm btn-default"><i
                                                    class="pli-pen-5 icon-lg icon-fw"></i>
                                            Certificados</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    @endif
@endsection
{{--Custom Imports--}}
@section('css')
@endsection
@section('js')
    <script>
        @if(Session::has('message'))
            $.niftyNoty({
            type: '{{Session::get('type')}}',
            container: "floating",
            title: '',
            message: '{{Session::get('message')}}',
            closeBtn: true,
            timer: 3000
        });
        @endif
        $('#busqueda').dataTable({
            "responsive": true,
            "stateSave": false,
            "pageLength": 20,
            "lengthMenu": [10, 20, 50, 75, 100],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.9/i18n/Spanish.json"
            }
        });
    </script>
@endsection
