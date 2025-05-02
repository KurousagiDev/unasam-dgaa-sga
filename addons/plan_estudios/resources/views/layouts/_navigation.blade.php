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
                    </div>
                </div>
            </div>
            <!-- End - Profile widget -->


            <!-- Navigation Category -->

            @if (guard() == 'admin')
                <div class="mainnav__categoriy py-3">
                    <h6 class="mainnav__caption mt-0 px-3 fw-bold">General</h6>
                    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
                        @include('layouts.nifty3.navigation._sidebar_item', [ 'id' => 'dashboard', 'url' => "route('plan_estudios.dashboard')", 'icon' => 'pli-dashboard', 'text' => 'Dashboard', ])
                    </ul>
                </div>

                <div class="mainnav__categoriy py-3">
                    <h6 class="mainnav__caption mt-0 px-3 fw-bold">General</h6>
                    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
                        @if(user()->administrador())
                            @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_index', 'url' => route('plan_estudios.plan.edit', 21), 'icon' => 'pli-book','text' => 'Planes de estudios', 'is_title' => true])
                            @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno2_index', 'url' => route('plan_estudios.plan.show', 21), 'icon' => 'pli-pie-chart-2','text' => 'Ver plan', 'is_title' => true])
                            @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno3_index', 'url' => route('plan_estudios.plan.reunion', 21), 'icon' => 'pli-business-mens','text' => 'Reuniones de trabajo', 'is_title' => true])
                        @elseif(user()->esDirectorEscuela())
                            @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_estudios_plan_index', 'url' => route('plan_estudios.plan.index'), 'icon' => 'pli-book','text' => 'Planes de estudios', 'is_title' => true])
                        @elseif(user()->esDirectorDepartamento())
                            @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_estudios_departamento_cursos_index', 'url' => route('plan_estudios.departamento.cursos.index', user()->departamentos()->first()), 'icon' => 'pli-book','text' => 'Revisión de sumillas', 'is_title' => true])

                        @elseif(user()->esPlanesEstudios())
                            @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_index', 'url' => route('plan_estudios.plan.index'), 'icon' => 'pli-book','text' => 'Planes de estudios', 'is_title' => true])
                        @endif
                    </ul>
                </div>
                <!-- END : Navigation Category -->
            @endif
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
