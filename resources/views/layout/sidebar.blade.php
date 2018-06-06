<nav id="mainnav-container" style="font-size: 12px">
    <div id="mainnav">
        {{--Menú--}}
        <div id="mainnav-menu-wrap">
            <div class="nano has-scrollbar">
                <div class="nano-content" tabindex="0" style="right: -17px;">
                    {{--Perfil--}}
                    <div id="mainnav-profile" class="mainnav-profile">
                        <div class="profile-wrap">
                            <div class="pad-btm">
                                <span class="label label-success pull-right">{{----}}</span>
                                <img class="img-circle img-sm img-border" src="/res/fotos/{{user()->alumno}}.jpg"
                                     alt="Foto de perfil"
                                     onerror="{{'this.src="'.asset("images/av".(!user()->Varon?'6':'1').".png".'"')}}">
                            </div>
                            <a href="#profile-nav" class="box-block" data-toggle="collapse" aria-expanded="false">
                                            <span class="pull-right dropdown-toggle">
                                                <i class="dropdown-caret"></i>
                                            </span>

                                <p class="mnp-name">{{utf8_encode(ucwords(strtolower(user()->NombreCompleto)))}}</p>
                                <span class="mnp-desc">{{user()->Email}}</span>
                            </a>
                        </div>
                        <div id="profile-nav" class="collapse list-group bg-trans">
                            <a href="{{route(user()->getResource().'.show', user())}}" class="list-group-item">
                                <i class="fa fa-user icon-lg icon-fw"></i> Perfil
                            </a>
                            <a href="#" class="list-group-item">
                                <i class="fa fa-gears icon-lg icon-fw"></i> Configuración
                            </a>
                            <a href="#" class="list-group-item">
                                <i class="fa fa-life-bouy icon-lg icon-fw"></i> Ayuda
                            </a>
                            <a href="/logout" class="list-group-item">
                                <i class="fa fa-sign-out icon-lg icon-fw"></i> Salir
                            </a>
                        </div>
                    </div>
                    {{--Links--}}
                    <ul id="mainnav-menu" class="list-group">
                        @if (guard()=='alumno')
                            @include('layout.sidebar.alumno')
                        @endif
                        @if (guard()=='docente')
                            @include('layout.sidebar.docente')
                        @endif
                        @if (guard()=='admin')
                            @include('layout.sidebar.autoridad')
                        @endif


                        <li class="list-divider"></li>
                        <li class="list-header">Directivas</li>

                        @include('layout.sidebar._sidebar_item', ['id' => 'plan_index2', 'url' => 'http://sisres.unasam.edu.pe/Resoluciones/RR/RR-261-2018-UNASAM.pdf',
                         'icon' => 'ti-file', 'text' => 'Directiva 2018-1', 'is_title' => false])
                            @include('layout.sidebar._sidebar_item', ['id' => 'plan_index3', 'url' => '/manual/reglamento_programacion.pdf',
                           'icon' => 'ti-file', 'text' => 'Reglamento de programación y control', 'is_title' => false])
                    </ul>
                </div>
            </div>
            <div class="nano-pane" style="display: none;">
                <div class="nano-slider" style="height: 1477px; transform: translate(0px, 0px);"></div>
            </div>
        </div>
    </div>
    <!--================================-->
    <!--End menu-->
</nav>
