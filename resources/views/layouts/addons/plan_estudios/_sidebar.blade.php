<nav id="mainnav-container">
    <div id="mainnav">
        <div id="mainnav-menu-wrap">
            <div class="nano has-scrollbar">
                <div class="nano-content" tabindex="0" style="right: -17px">
                    <div id="mainnav-profile" class="mainnav-profile">
                        <div class="profile-wrap text-center">
                            <div class="pad-btm">
                                <img class="img-circle img-md" src="/res/fotos/{{user()->alumno}}.jpg"
                                     alt="Foto de perfil"
                                     onerror="{{'this.src="'.asset("images/av".(!user()->Varon?'3':'1').".png".'"')}}">
                            </div>
                            <a href="#profile-nav" class="box-block" data-toggle="collapse" aria-expanded="false">
                                            <span class="pull-right dropdown-toggle">
                                                <i class="dropdown-caret"></i>
                                            </span>
                                <p class="mnp-name">{{encode(ucwords(strtolower(user()->NombreCompleto)))}}</p>
                                <span class="mnp-desc">{{user()->Email}}</span>
                            </a>
                        </div>
                        <div id="profile-nav" class="collapse list-group bg-trans">
                            <a href="#" class="list-group-item">
                                <i class="demo-pli-male icon-lg icon-fw"></i> Perfil
                            </a>
                            <a href="#" class="list-group-item">
                                <i class="demo-pli-gear icon-lg icon-fw"></i> Configuración
                            </a>
                            <a href="#" class="list-group-item">
                                <i class="demo-pli-information icon-lg icon-fw"></i> Ayuda
                            </a>
                            <a href="/logout" class="list-group-item">
                                <i class="demo-pli-unlock icon-lg icon-fw"></i> Salir
                            </a>
                        </div>
                    </div>

                    <div id="mainnav-shortcut" class="hidden">
                        <ul class="list-unstyled shortcut-wrap">
                            <li class="col-xs-3" data-content="My Profile" data-original-title="" title="">
                                <a class="shortcut-grid" href="#">
                                    <div class="icon-wrap icon-wrap-sm icon-circle bg-mint">
                                        <i class="demo-pli-male"></i>
                                    </div>
                                </a>
                            </li>
                            <li class="col-xs-3" data-content="Messages" data-original-title="" title="">
                                <a class="shortcut-grid" href="#">
                                    <div class="icon-wrap icon-wrap-sm icon-circle bg-warning">
                                        <i class="demo-pli-speech-bubble-3"></i>
                                    </div>
                                </a>
                            </li>
                            <li class="col-xs-3" data-content="Activity" data-original-title="" title="">
                                <a class="shortcut-grid" href="#">
                                    <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                                        <i class="demo-pli-thunder"></i>
                                    </div>
                                </a>
                            </li>
                            <li class="col-xs-3" data-content="Lock Screen" data-original-title="" title="">
                                <a class="shortcut-grid" href="#">
                                    <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                                        <i class="demo-pli-lock-2"></i>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!--================================-->
                    <!--End shortcut buttons-->

                    {{--Links--}}
                    <ul id="mainnav-menu" class="list-group">
                        @if (guard()=='alumno')
                            @include('layout.sidebar.alumno')
                        @endif
                        @if (guard()=='docente')
                            @include('layout.sidebar.docente')
                        @endif
                        @if (guard()=='admin')
                            @if(user()->administrador())
                                @include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('plan_estudios.plan.edit', 21), 'icon' => 'pli-book','text' => 'Planes de estudios', 'is_title' => true])
                                @include('layout.sidebar._sidebar_item', ['id' => 'alumno2_index', 'url' => route('plan_estudios.plan.show', 21), 'icon' => 'pli-pie-chart-2','text' => 'Ver plan', 'is_title' => true])
                                @include('layout.sidebar._sidebar_item', ['id' => 'alumno3_index', 'url' => route('plan_estudios.plan.reunion', 21), 'icon' => 'pli-business-mens','text' => 'Reuniones de trabajo', 'is_title' => true])
                            @elseif(user()->esDirectorEscuela())
                                @include('layout.sidebar._sidebar_item', ['id' => 'plan_estudios_plan_index', 'url' => route('plan_estudios.plan.index'), 'icon' => 'pli-book','text' => 'Planes de estudios', 'is_title' => true])
                            @elseif(user()->esDirectorDepartamento())
                            {{--NO EXISTE?
                            @include('layout.sidebar._sidebar_item', ['id' => 'plan_estudios_departamento_cursos_index', 'url' => route('plan_estudios.departamento.cursos.index', user()->departamentos()->first()), 'icon' => 'pli-book','text' => 'Revisión de sumillas', 'is_title' => true])
                            --}}    

                            @elseif(user()->esPlanesEstudios())
                                @include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('plan_estudios.plan.index'), 'icon' => 'pli-book','text' => 'Planes de estudios', 'is_title' => true])
                            @endif
                        @endif
                    </ul>

                    @include('layouts.common.adicionales_sidebar')

                </div>
                <div class="nano-pane">
                    <div class="nano-slider" style="height: 677px; transform: translate(0px, 0px);"></div>
                </div>
            </div>
        </div>
        <!--================================-->
        <!--End menu-->

    </div>
</nav>


