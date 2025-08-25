<nav id="mainnav-container" class="mainnav" style="min-width: 15rem !important">
    <div class="mainnav__inner">

        <!-- Navigation menu -->
        <div class="mainnav__top-content scrollable-content pb-5">


            <!-- Profile Widget -->
            <div id="_dm-mainnavProfile" class="mainnav__widget my-3 hv-outline-parent">

                <!-- Profile picture  -->
                <div class="mininav-toggle text-center py-2">
                    <img class="mainnav__avatar img-md rounded-circle border" src="/res/fotos/{{ user()->alumno }}.jpg?{{ rand(1, 1000) }}" alt="Foto de perfil"
                         onerror="{{ 'this.src="' . asset('images/av' . (!user()->Varon ? '8' : '1') . '.png' . '"') }}">
                </div>


                <div class="mininav-content collapse d-mn-max">
                    <div class="d-grid">

                        <!-- User name and position -->
                        <button class="d-block btn shadow-none p-2" data-bs-toggle="collapse" data-bs-target="#usernav" aria-expanded="false"
                                aria-controls="usernav">
                            <span class="{{-- dropdown-toggle --}} d-flex justify-content-center align-items-center">
                                <h6 class="mb-0 me-3">{{ encode(ucwords(strtolower(user()->NombreCompleto))) }}</h6>
                            </span>
                            <small class="text-muted">{{ user()->resource_type }}</small>
                        </button>

                        <!-- Collapsed user menu >
                   <div-- id="usernav" class="nav flex-column collapse">
                       <a href="#" class="nav-link d-flex justify-content-between align-items-center">
                           <span><i class="pli-mail fs-5 me-2"></i><span class="ms-1">Messages</span></span>
                           <span class="badge bg-danger rounded-pill">14</span>
                       </a>
                       <a href="#" class="nav-link">
                           <i class="pli-male fs-5 me-2"></i>
                           <span class="ms-1">Profile</span>
                       </a>
                       <a href="#" class="nav-link">
                           <i class="pli-gear fs-5 me-2"></i>
                           <span class="ms-1">Settings</span>
                       </a>
                       <a href="#" class="nav-link">
                           <i class="pli-computer-secure fs-5 me-2"></i>
                           <span class="ms-1">Lock screen</span>
                       </a>
                       <a href="#" class="nav-link">
                           <i class="pli-unlock fs-5 me-2"></i>
                           <span class="ms-1">Logout</span>
                       </a>
                   </div-->

                    </div>
                </div>
            </div>
            <!-- End - Profile widget -->


            <!-- Navigation Category -->

            @if (guard() == 'admin')
                <div class="mainnav__categoriy py-3">
                    <h6 class="mainnav__caption mt-0 px-3 fw-bold">General</h6>
                    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">

                        @include('layouts.nifty3.navigation._sidebar_item', [
                            'id' => 'dashboard',
                            'url' => route('comunidades-campesinas.dashboard'),
                            'icon' => 'pli-dashboard',
                            'text' => 'Dashboard',
                        ])

                    </ul>
                </div>

                <div class="mainnav__categoriy py-3">
                    <h6 class="mainnav__caption mt-0 px-3 fw-bold">General</h6>
                    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
                        @include('layouts.nifty3.navigation._sidebar_item', [
                            'id' => 'ingresantes_index',
                            'url' => route('comunidades-campesinas.escuelas.ingresantes'),
                            'icon' => 'pli-door',
                            'text' => 'Ingresantes',
                        ])
                        @include('layouts.nifty3.navigation._sidebar_item', [
                            'id' => 'distribucion_geografica',
                            'url' => route('comunidades-campesinas.escuelas.distribucion-geografica'),
                            'icon' => 'pli-map',
                            'text' => 'Distribución Geográfica',
                        ])
                        @include('layouts.nifty3.navigation._sidebar_item', [
                            'id' => 'rendimiento_academico',
                            'url' => route('comunidades-campesinas.escuelas.rendimiento-academico'),
                            'icon' => 'pli-bar-chart',
                            'text' => 'Rendimiento Académico',
                        ])
                        @include('layouts.nifty3.navigation._sidebar_item', [
                            'id' => 'alertas_academicas',
                            'url' => route('comunidades-campesinas.escuelas.alertas-academicas'),
                            'icon' => 'pli-warning-window',
                            'text' => 'Alertas Académicas',
                        ])
                    </ul>
                </div>

                <div class="mainnav__categoriy py-3">
                    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Seguimiento Individual</h6>
                    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">

                        @include('layouts.nifty3.navigation._sidebar_item', [
                            'id' => 'busqueda_estudiantes',
                            'url' => route('comunidades-campesinas.alumnos.index'),
                            'icon' => 'pli-magnifi-glass',
                            'text' => 'Búsqueda de Estudiantes',
                        ])

                    </ul>
                </div>

                <div class="mainnav__categoriy py-3">
                    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Alertas</h6>
                    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
                        @include('layouts.nifty3.navigation._sidebar_item', [
                            'id' => 'ppa_critico',
                            'url' => route('comunidades-campesinas.alertas.ppa-critico'),
                            'icon' => 'pli-warning-window',
                            'text' => 'PPS Crítico',
                        ])
                        @include('layouts.nifty3.navigation._sidebar_item', [
                            'id' => 'sin_matricula',
                            'url' => route('comunidades-campesinas.alertas.sin-matricula'),
                            'icon' => 'pli-close',
                            'text' => 'Sin Matrícula',
                        ])
                        @include('layouts.nifty3.navigation._sidebar_item', [
                            'id' => 'bajo_avance',
                            'url' => route('comunidades-campesinas.alertas.bajo-avance'),
                            'icon' => 'pli-go-bottom',
                            'text' => 'Bajo Avance',
                        ])
                        @include('layouts.nifty3.navigation._sidebar_item', [
                            'id' => 'perdida_cursos',
                            'url' => route('comunidades-campesinas.alertas.perdida-cursos'),
                            'icon' => 'pli-remove',
                            'text' => 'Pérdida de Cursos',
                        ])
                    </ul>
                </div>
            @endif
            <!-- END : Navigation Category -->

            @include('layouts.nifty3.common.adicionales_sidebar')


        </div>
        <!-- End - Navigation menu -->



        <!-- Bottom navigation menu -->
        <div class="mainnav__bottom-content border-top pb-2">
            <ul id="mainnav" class="mainnav__menu nav flex-column">
                <li class="nav-item">
                    <a id="logout" href="/logout" class="nav-link collapsed">
                        <i class="pli-unlock fs-5 me-2"></i>
                        <span class="nav-label ms-1">Salir</span>
                    </a>
                </li>
            </ul>
        </div>
        <!-- End - Bottom navigation menu -->


    </div>
</nav>
