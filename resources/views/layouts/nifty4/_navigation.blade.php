<nav id="mainnav-container" class="mainnav" style="min-width: 15rem !important">
    <div class="mainnav__inner">

        <!-- Navigation menu -->
        <div class="mainnav__top-content scrollable-content pb-5">


            <!-- Profile Widget -->
            <div id="_dm-mainnavProfile" class="mainnav__widget my-3 hv-outline-parent">

                <!-- Profile picture  -->
                <div class="mininav-toggle text-center py-2">
                    <img class="mainnav__avatar img-md rounded-circle border"
                        src="/res/fotos/{{ user()->alumno }}.jpg?{{ rand(1, 1000) }}" alt="Foto de perfil"
                        onerror="{{ 'this.src="' . asset('images/av' . (!user()->Varon ? '8' : '1') . '.png' . '"') }}">
                </div>


                <div class="mininav-content collapse d-mn-max">
                    <div class="d-grid">

                        <!-- User name and position -->
                        <button class="d-block btn shadow-none p-2" data-bs-toggle="collapse" data-bs-target="#usernav"
                            aria-expanded="false" aria-controls="usernav">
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

            @if (guard() == 'docente')
                @include('layouts.nifty3.navigation._docente')
            @endif
            @if (guard() == 'admin')
                @if (user()->getId() == '49')
                    <div class="mainnav__categoriy py-3">
                        <h6 class="mainnav__caption mt-0 px-3 fw-bold">Medicina</h6>
                        <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
                            @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'medicina_marcar_cursos',
                                'url' => url('medicina/marcar-cursos'),
                                'icon' => 'pli-check',
                                'text' => 'Marcar Cursos',
                            ])
                            @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'medicina_carga',
                                'url' => route('medicina.carga.index'),
                                'icon' => 'pli-calendar',
                                'text' => 'Carga',
                            ])
                            @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'medicina_horario',
                                'url' => route('medicina.horario.index'),
                                'icon' => 'pli-clock',
                                'text' => 'Horario',
                            ])
                            @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'medicina_horario_calendario',
                                'url' => route('medicina.horario.calendario.index'),
                                'icon' => 'pli-calendar',
                                'text' => 'Horario (Calendario)',
                            ])
                            @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'medicina_formulas',
                                'url' => route('medicina.formulas.index'),
                                'icon' => 'pli-calculator',
                                'text' => 'Fórmulas',
                            ])
                            @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'medicina_resumen',
                                'url' => route('medicina.resumen.index'),
                                'icon' => 'pli-file',
                                'text' => 'Resumen',
                            ])
                            @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'medicina_resumen_escuela',
                                'url' => route('medicina.resumen.escuela.index'),
                                'icon' => 'pli-file',
                                'text' => 'Resumen por escuela',
                            ])
                        </ul>
                    </div>
                @elseif (user()->esDirectorDepartamento() && user()->getId() == '193')
                    <div class="mainnav__categoriy py-3">
                        <ul id="mainnav-menu" class="mainnav__menu nav flex-column"> @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'volver_inicio',
                                'url' => '/',
                                'icon' => 'pli-home',
                                'text' => 'Volver al inicio',
                        ])</ul>
                        <h6 class="mainnav__caption mt-0 px-3 fw-bold">Nuevos módulos</h6>
                        <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
                            @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'medicina_marcar_cursos',
                                'url' => url('medicina/marcar-cursos'),
                                'icon' => 'pli-check',
                                'text' => 'Marcar Cursos',
                            ])
                            @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'medicina_carga',
                                'url' => route('medicina.carga.index'),
                                'icon' => 'pli-calendar',
                                'text' => 'Carga',
                            ])
                            @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'medicina_resumen',
                                'url' => route('medicina.resumen.index'),
                                'icon' => 'pli-file',
                                'text' => 'Resumen',
                            ])
                        </ul>
                    </div>
                @elseif (user()->esDirectorEscuela() && user()->getId() == '191')
                    <div class="mainnav__categoriy py-3">
                        <ul id="mainnav-menu" class="mainnav__menu nav flex-column"> @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'volver_inicio',
                                'url' => '/',
                                'icon' => 'pli-home',
                                'text' => 'Volver al inicio',
                        ])</ul>
                        <h6 class="mainnav__caption mt-0 px-3 fw-bold">Nuevos módulos</h6>
                        <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
                            @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'medicina_horario_calendario',
                                'url' => route('medicina.horario.calendario.index'),
                                'icon' => 'pli-calendar',
                                'text' => 'Horario (Calendario)',
                            ])
                            @include('layouts.nifty3.navigation._sidebar_item', [
                                'id' => 'medicina_resumen_escuela',
                                'url' => route('medicina.resumen.escuela.index'),
                                'icon' => 'pli-file',
                                'text' => 'Resumen por escuela',
                            ])
                        </ul>
                    </div>
                @endif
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
