<nav id="mainnav-container">
    <div id="mainnav">
        <div id="mainnav-menu-wrap">
            <div class="nano has-scrollbar">
                <div class="nano-content" tabindex="0" style="right: -17px">

                    <!--================================-->
                    <!--End shortcut buttons-->

                    {{--Links--}}
                    <!--ul id="mainnav-menu" class="list-group">
                        <li class="list-divider"></li>
                        <li class="list-header">Reportes</li>
                        @include('layout.sidebar._sidebar_item', ['id' => 'evaluacion_competencias_cursos_index', 'icon' => 'pli-notepad',
                        'url' => '/indicadores/encuestas_academicas', 'text' => 'Encuestas académicas', 'is_title' => true])</ul-->

                    <ul id="mainnav-menu" class="list-group">
                        <li class="list-divider"></li>
                        <li class="list-header">Plataformas</li>
                        @include('layout.sidebar._sidebar_item', ['id' => 'plataforma_sva', 'url' => '/sva',
                  'icon' => 'pli-tablet', 'text' => 'Campus virtual UNASAM', 'is_title' => true, 'class'=> ''])
                        @include('layout.sidebar._sidebar_item', ['id' => 'plataforma_sva', 'url' => '/',
                  'icon' => 'pli-tablet-2', 'text' => 'SGA UNASAM', 'is_title' => true, 'class'=> ''])
                        @include('layout.sidebar._sidebar_item', ['id' => 'plataforma_tutoria', 'url' => '/tutoria',
                    'icon' => 'pli-doctor', 'text' => 'Sistema de tutoría', 'is_title' => true, 'class'=> ''])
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
    </div>
</nav>


