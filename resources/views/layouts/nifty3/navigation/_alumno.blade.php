<div class="mainnav__categoriy pt-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Mi cuenta</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'preferencias',
            'url' => '/preferencias',
            'icon' => 'pli-gear',
            'text' => 'Preferencias',
        ])
    </ul>
</div>
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Alumno</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'alumno_show',
            'url' => route('alumno.show', user()),
            'icon' => 'pli-user',
            'text' => 'Perfil',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'alumno_edit',
            'url' => route('alumno.edit', user()),
            'icon' => 'pli-pen-2',
            'text' => 'Modificar datos',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'alumno_foto',
            'url' => route('alumno.foto.create', user()),
            'icon' => 'pli-camera',
            'text' => 'Subir fotografía',
        ])
    </ul>
</div>
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Reportes</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'alumno_reportes_index',
            'url' => route('alumno.reportes', user()),
            'icon' => 'pli-pie-chart-3',
            'text' => 'Todos',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'alumno_silabos_index',
            'url' => route('alumno.silabo.index', user()),
            'icon' => 'pli-address-book-2',
            'text' => 'Sílabos',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'alumno_horarios_index',
            'url' => route('alumno.horario.index', user()),
            'icon' => 'pli-calendar-2',
            'text' => 'Horarios',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'escuela_plan_curricular_index',
            'url' => route('alumno.plan_curricular.index', user()),
            'icon' => 'pli-bookmark',
            'text' => 'Plan curricular',
        ])
    </ul>
</div>
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Procesos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'evaluaciones_estudiantes',
            'url' => '/evaluaciones/opinionsga/alumnos',
            'icon' => 'pli-check',
            'text' => 'Encuesta Uso del SGA',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'alumno_matricula_index',
            'url' => route('alumno.matricula.index', user()),
            'icon' => 'pli-file-edit',
            'text' => 'Matrícula',
        ])

        @if (user()->can('prematricular', user()))
            @include('layouts.nifty3.navigation._sidebar_item', [
                'id' => 'alumno_prematricula_create',
                'url' => route('alumno.prematricula.create', user()),
                'icon' => 'pli-file-search',
                'text' => 'Prematrícula',
            ])
        @endif

        @if (user()->can('puede_llenar_evaluacion_academica', user()))
            @include('layouts.nifty3.navigation._sidebar_item', [
                'id' => 'alumno_encuesta_index',
                'url' => route('alumno.encuesta.index', user()),
                'icon' => 'pli-check-2',
                'text' => 'Eval. Académica',
            ])
        @endif

        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'alumno_recibos_index',
            'url' => '/alumno/' . user()->getId() . '/recibos',
            'icon' => 'pli-receipt',
            'text' => 'Registro de recibos',
        ])
        {{-- @include('layouts.nifty3.navigation._sidebar_item', [ 'id' => 'alumno_voucher_index', 'url' => '/alumno/' . user()->getId() . '/vouchers', 'icon' => 'pli-basket-coins', 'text' => 'Listado de váuchers' ]) --}}


    </ul>
</div>
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Otros</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        <li class="nav-item has-sub">

            <a href="#" id="alumno_fichas" class="mininav-toggle nav-link collapsed"><i
                    class="pli-home fs-5 me-2"></i>
                <span class="nav-label ms-1">Socioeconómicas</span>
            </a>
            <ul class="mininav-content nav collapse">
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'alumno_fichas_index',
                    'url' => route('alumno.ficha.index', user()),
                    'text' => 'Ver todas',
                ])
                @include('layouts.nifty3.navigation._sidebar_item', [
                    'id' => 'alumno_fichas_create',
                    'url' => route('alumno.ficha.create', user()),
                    'text' => 'Agregar',
                ])
            </ul>

        </li>
    </ul>
</div>

{{-- }}
<li class="list-header">Trámites</li>
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_alumno_solicitudes', 'url' => route('tramites.alumnos.solicitudes.create', user()->getId()), 'icon' => 'pli-notepad','text' =>
'FUT', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_alumno_retiro_materias', 'url' => route('tramites.alumnos.retiro_materias.create', user()->getId()), 'icon' => 'pli-file-delete','text' =>
'Retiro de materias', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_alumno_retiro_semestre', 'url' => route('tramites.alumnos.retiro_semestre.create', user()->getId()), 'icon' => 'pli-inbox-out','text' =>
'Retiro de semestre', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_alumno_retiro_semestre', 'url' => route('tramites.alumnos.academicos.index', user()->getId()), 'icon' => 'pli-folder-archive','text' =>
'Administración académica', 'is_title' => true]) --}}
