<nav id="mainnav-container" class="hidden-print">
    <div id="mainnav">
        <div id="mainnav-menu-wrap">
            <div class="nano has-scrollbar">
                <div class="nano-content" tabindex="0" style="right: -17px;">
                    <div id="mainnav-shortcut">
                        <ul class="list-unstyled">
                            <li class="col-xs-6">
                                <a class="shortcut-grid"
                                   href="{{url('/')}}">
                                    <i class="fa fa-home"></i>
                                </a>
                            </li>
                            <li class="col-xs-6">
                                <a class="shortcut-grid"
                                   href="{{url('logout')}}">
                                    <i class="fa fa-sign-out"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <ul id="mainnav-menu" class="list-group">
                        <li class="list-header">Navegación</li>
                        <li id="Home">
                            <a href="{{url('/')}}">
                                <i class="fa fa-home"></i>
                                <span class="menu-title">
                                     <strong>Inicio</strong>
                                </span>
                            </a>
                        </li>
                        <li>
                            <a href="{{url('logout')}}">
                                <i class="fa fa-sign-out"></i>
                                <span class="menu-title">
                                     <strong>Salir</strong>
                                </span>
                            </a>
                        </li>
                        <li class="list-divider"></li>
                        @if (guard()=='alumno')
                            @include('layout.sidebar.alumno')
                        @endif
                        @if (guard()=='docente')
                            @include('layout.sidebar.docente')
                        @endif
                        @if (guard()=='admin')
                            @include('layout.sidebar.autoridad')
                        @endif
                    </ul>
                </div>
                <div class="nano-pane" style="display: none;">
                    <div class="nano-slider" style="height: 20px;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>