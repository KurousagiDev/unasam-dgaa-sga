<nav id="mainnav-container">
    <div id="mainnav">
        <div id="mainnav-menu-wrap">
            <div class="nano has-scrollbar">
                <div class="nano-content" tabindex="0" style="right: -17px;">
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
                                <p class="mnp-name">{{utf8_encode(ucwords(strtolower(user()->NombreCompleto)))}}</p>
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
                            @include('layout.sidebar.autoridad')
                        @endif
                    </ul>
                    <!--div class="mainnav-widget">

                        <div id="demo-wg-server" class="hide-small mainnav-widget-content">
                            <ul class="list-group">
                                <li class="list-divider mar-no"></li>
                                <li class="list-header pad-no mar-ver" style="margin-top: 10px !important">Programa innóvate Perú</li>
                                <li class="mar-btm">
                                    <p>Concurso de innovación y absorción tecnológica</p>
                                </li>
                                <li>
                                    <img src="/images/logo_onnovate.png" alt="">
                                </li>
                                <li class="pad-ver"><a href="/res/ppt_publicidad_innovacion.pdf"
                                                       class="btn btn-success">Más detalles</a></li>
                            </ul>
                        </div>
                    </div-->

                    <ul id="mainnav-menu" class="list-group">
                        <li class="list-divider"></li>
                        <li class="list-header">Plataformas</li>
                        @include('layout.sidebar._sidebar_item', ['id' => 'plataforma_sva', 'url' => '/sva',
                  'icon' => 'ti-tablet', 'text' => 'Campus virtual UNASAM', 'is_title' => true, 'class'=> ''])
                        @include('layout.sidebar._sidebar_item', ['id' => 'plataforma_tutoria', 'url' => '/tutoria',
                    'icon' => 'pli-doctor', 'text' => 'Sistema de tutoría', 'is_title' => true, 'class'=> ''])

                        <li>
                            <a href="#">
                                <i class="fa fa-book"></i>
                                <span class="menu-title">Biblioteca</span>
                                <i class="arrow"></i>
                            </a>
                            <ul class="collapse">
                                {{--Encuesta Académica--}}

                                @include('layout.sidebar._sidebar_item', ['id' => 'biblioteca_docentes_todos', 'url' => route('biblioteca.departamento.todos'),
                                 'text' => 'Docentes', 'icon' => 'pli-teacher', 'is_title' => false])
                                @include('layout.sidebar._sidebar_item', ['id' => 'biblioteca_docentes', 'url' => route('biblioteca.departamento'),
                                'icon' => 'pli-teacher', 'text' => 'Docentes por departamento', 'is_title' => false])
                                @include('layout.sidebar._sidebar_item', ['id' => 'biblioteca_alumnos_todos', 'url' => route('biblioteca.escuela.todos'),
                                 'text' => 'Alumnos', 'icon' => 'fa fa-user', 'is_title' => false])
                                @include('layout.sidebar._sidebar_item', ['id' => 'biblioteca_alumnos', 'url' => route('biblioteca.escuela'),
                                'icon' => 'pli-student-male', 'text' => 'Alumnos por escuela', 'is_title' => false])
                                @include('layout.sidebar._sidebar_item', ['id' => 'biblioteca_libros', 'url' => route('biblioteca.libros'),
                                'icon' => 'ti-book', 'text' => 'Materiales', 'is_title' => false])
                                @include('layout.sidebar._sidebar_item', ['id' => 'biblioteca_libros_todos', 'url' => route('biblioteca.libros.todos'),
                                'icon' => 'ti-book', 'text' => 'Materiales por escuela', 'is_title' => false])
                            </ul>
                        </li>
                        <li class="list-divider"></li>
                        <li class="list-header">Licenciamiento</li>
                        @include('layout.sidebar._sidebar_item', ['id' => 'plan_index1', 'url' => '/reportes',
                  'icon' => 'pli-folder-with-document', 'text' => 'Reportes', 'is_title' => true, 'class'=> ''])
                        @include('layout.sidebar._sidebar_item', ['id' => 'plan_index2', 'url' => '/normativa',
                       'icon' => 'pli-file-clipboard-file-text', 'text' => 'Normatividad', 'is_title' => true])
                        @include('layout.sidebar._sidebar_item', ['id' => 'plan_index3', 'url' => '/manuales',
                 'icon' => 'pli-books', 'text' => 'Manuales', 'is_title' => true])
                        @include('layout.sidebar._sidebar_item', ['id' => 'plan_index4', 'url' => '/indicadores/encuestas_academicas',
                 'icon' => 'pli-bar-chart', 'text' => 'Supervisión', 'is_title' => true])
                    </ul>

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


