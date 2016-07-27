<header id="navbar" class="hidden-print">
    <div id="navbar-container" class="boxed">

        {{--Logo--}}
        <div class="navbar-header">
            <a href="{{url('/')}}" class="navbar-brand">
                <img src="{{asset('images/logo.png')}}" alt="UNASAM" class="brand-icon">

                <div class="brand-title">
                    <span class="brand-text">UNASAM</span>
                </div>
            </a>
        </div>

        {{--Navegacion--}}
        <div class="navbar-content clearfix">
            <ul class="nav navbar-top-links pull-left">

                {{--Boton Navegacion--}}
                <li class="tgl-menu-btn">
                    <a class="mainnav-toggle">
                        <i class="fa fa-navicon fa-lg"></i>
                    </a>
                </li>
            </ul>
            <ul class="nav navbar-top-links pull-right">

                {{--Notificaciones--}}
                <li class="dropdown">
                    <a href="#" data-toggle="dropdown"
                       class="dropdown-toggle">
                        <i class="fa fa-bell fa-lg"></i>
                        <span class="badge badge-header badge-danger">{{notifications(10)->count()}}</span>
                    </a>
                    {{--Menu Notificaciones--}}
                    <div class="dropdown-menu dropdown-menu-md with-arrow dropdown-menu-right">
                        <div class="pad-all bord-btm">
                            <p class="text-lg text-muted text-thin mar-no">Tienes {{notifications(10)->count()}} nuevas
                                notificacion(es)</p>
                        </div>
                        <div class="nano scrollable has-scrollbar" style="height: 0;">
                            <div class="nano-content" tabindex="0" style="right: -17px;">
                                <ul class="head-list">
                                    @foreach(notifications(10) as $notificacion)
                                        <li>
                                            <a href="{{route('notificacion.show', $notificacion->id)}}">
                                                <div class="clearfix">
                                                    <p class="pull-left">
                                                        @if($notificacion->extra->type == 'success')
                                                            <span class="icon-wrap bg-success">
									                        <i class="fa fa-check fa-lg"></i>
									                        </span>
                                                            @else
                                                            <span class="icon-wrap bg-danger">
									                        <i class="fa fa-close fa-lg"></i>
									                        </span>
                                                        @endif
                                                    </p>

                                                    <p class="pull-right">{{$notificacion->notify_body}}</p>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="nano-pane" style="display: none;">
                                <div class="nano-slider" style="height: 20px; transform: translate(0px, 0px);"></div>
                            </div>
                        </div>

                        {{--Footer--}}
                        <div class="pad-all bord-top">
                            <a href="#"
                               class="btn-link text-dark box-block">
                                <i class="fa fa-angle-right fa-lg pull-right"></i>Ver todas las notificaciones
                            </a>
                        </div>
                    </div>
                </li>

                {{--Usuario--}}
                <li id="dropdown-user" class="dropdown">
                    <a href="#" data-toggle="dropdown"
                       class="dropdown-toggle text-right">
								<span class="pull-right">
									<img class="img-circle img-user media-object"
                                         src="{{asset('images/av1.png')}}" alt="Profile Picture">
								</span>

                        <div class="username hidden-xs">
                            {{utf8_encode(ucwords(strtolower(user()->NombreCompleto)))}}
                        </div>
                    </a>

                    <div class="dropdown-menu dropdown-menu-md dropdown-menu-right with-arrow panel-default">

                        {{--Dropdown--}}
                        <ul class="head-list">
                            <li>
                                <a href="#">
                                    <i class="fa fa-user fa-fw fa-lg"></i> Perfil
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-lock fa-fw fa-lg"></i> Proteger Sesión
                                </a>
                            </li>
                        </ul>

                        {{--Footer--}}
                        <div class="pad-all text-right">
                            <a href="{{url('logout')}}" class="btn btn-primary">
                                <i class="fa fa-sign-out fa-fw"></i> Cerrar Sesión
                            </a>
                        </div>
                    </div>

                </li>
                <li>
                    <a href="#" class="aside-toggle navbar-aside-icon">
                        <i class="pci-ver-dots"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</header>