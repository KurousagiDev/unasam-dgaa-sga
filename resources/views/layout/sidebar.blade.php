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


                    <!--Shortcut buttons-->
                    <!--================================-->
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

                        <li class="list-divider"></li>
                        <li class="list-header">Licenciamiento</li>
                        @include('layout.sidebar._sidebar_item', ['id' => 'plan_index1', 'url' => '/reportes',
                  'icon' => 'ti-file', 'text' => 'Reportes de licenciamiento', 'is_title' => false, 'class'=> ''])
                        <li class="list-divider"></li>
                        <li class="list-header">Directivas</li>
                        @include('layout.sidebar._sidebar_item', ['id' => 'plan_index1', 'url' => '/res/cronogramas/2018-2.jpg',
                       'icon' => 'ti-file', 'text' => 'Cronograma 2018-2', 'is_title' => false])
                        @include('layout.sidebar._sidebar_item', ['id' => 'plan_index2', 'url' => 'http://sisres.unasam.edu.pe/Resoluciones/RCUR/RCUR-395-2018-UNASAM.pdf',
                       'icon' => 'ti-file', 'text' => 'Directiva 2018-2', 'is_title' => false])
                        @include('layout.sidebar._sidebar_item', ['id' => 'plan_index3', 'url' => '/manual/reglamento_programacion.pdf',
                       'icon' => 'ti-file', 'text' => 'Reglamento de programación y control', 'is_title' => true])
                        @include('layout.sidebar._sidebar_item', ['id' => 'plan_index4', 'url' => '/res/protocolos_seguridad_laboratorios.rar',
                       'icon' => 'ti-file', 'text' => 'Protocolos de Seguridad de Laboratorios', 'is_title' => true])
                        @include('layout.sidebar._sidebar_item', ['id' => 'plan_index5', 'url' => 'http://campus.unasam.edu.pe',
                       'icon' => 'ti-file', 'text' => 'Campus unasam', 'is_title' => true])
                        <li class="list-divider"></li>
                        <li class="list-header">Manuales</li>

                        @if(guard()=='alumno')
                            @include('layout.sidebar._sidebar_item', [
                                'id' => 'plan_index6','url' => '/res/manuales/mv3_sistema_informacion_matricula.pdf',
                                'icon' => 'ti-file', 'text' => 'Sistema de matrícula', 'is_title' => true
                            ])
                            @include('layout.sidebar._sidebar_item', [
                                'id' => 'plan_index7', 'url' => '/res/manuales/mv5_sistema_virtual_aprendizaje.pdf',
                                'icon' => 'ti-file', 'text' => 'Sistema virtual de aprendizaje', 'is_title' => true
                            ])
                        @elseif(guard()=='docente' || user()->administrador())
                            @include('layout.sidebar._sidebar_item', [
                                'id' => 'plan_index8', 'url' => '/res/manuales/mv2_sistema_informacion_docente.pdf',
                                'icon' => 'ti-file', 'text' => 'Sistema docente', 'is_title' => true
                            ])
                            @include('layout.sidebar._sidebar_item', [
                                'id' => 'plan_index9', 'url' => '/res/manuales/mv4_sistema_informacion_registro_academico.pdf',
                                'icon' => 'ti-file', 'text' => 'Sistema de registro académico', 'is_title' => true
                            ])
                            @include('layout.sidebar._sidebar_item', [
                                'id' => 'plan_index7', 'url' => '/res/manuales/mv5_sistema_virtual_aprendizaje.pdf',
                                'icon' => 'ti-file', 'text' => 'Sistema virtual de aprendizaje', 'is_title' => true
                            ])
                        @endif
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


