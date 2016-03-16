<nav id="mainnav-container" class="hidden-print">
    <div id="mainnav">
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
        <div id="mainnav-menu-wrap">
            <div class="nano has-scrollbar">
                <div class="nano-content" tabindex="0" style="right: -17px;">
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
                        <li class="list-header">Navegación</li>
                        <li id="ficha_index">
                            <a href="{{route('ficha.index')}}">
                                <i class="fa fa-list"></i>
                                <span class="menu-title">
                                     <strong>Ver fichas</strong>
                                </span>
                            </a>
                        </li>
                        @if (guard()=='alumno')
                            <li id="ficha_create">
                                <a href="{{route('alumno.ficha.create', user())}}">
                                    <i class="fa fa-plus"></i>
                                <span class="menu-title">
                                     <strong>Nueva ficha socioeconómica</strong>
                                </span>
                                </a>
                            </li>
                        @endif
                        <li id="ficha_report">
                            <a href="{{route('ficha.index')}}">
                                <i class="fa fa-area-chart"></i>
                                <span class="menu-title">
                                     <strong>Ver reportes</strong>
                                </span>
                            </a>
                        </li>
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