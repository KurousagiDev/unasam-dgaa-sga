<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Mi cuenta</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'user_show', 'url' => route('user.show', user()->id), 'icon' => 'pli-user', 'text' => 'Mis datos'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'user_index', 'url' => route('user.escuela.index', user()->id), 'icon' => 'pli-layout-grid', 'text' => 'Escuelas'])
    </ul>
</div>
{{-- }}
<li class="list-header">Archivos</li>
@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'mejora_competencias', 'url' => '/mejora_competencias',
'icon' => 'pli-doctor', 'text' => 'Mejora continua de planes de estudio', 'new' => false]) --}}

{{-- ALUMNOS --}}
@include('layouts.nifty3.navigation._director_escuela._alumnos')

{{-- PROCESOS --}}
@include('layouts.nifty3.navigation._director_escuela._procesos')


<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Integración</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'integracion_index',
            'url' => route('integracion.index.escuela'),
            'icon' => 'pli-pie-chart',
            'text' => 'Sistemas integrados',
        ])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Supervisión</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'departamento_s05_create',
            'url' => route('supervision.escuela.s05.create', user()->escuelas->first()),
            'text' => 'Supervisión S05',
        ])
        </ul>
</div>

{{-- REPORTES --}}
@include('layouts.nifty3.navigation._director_escuela._reportes')

{{-- TRÁMITES 
@include('layout.sidebar._director_escuela._tramites')
--}}
{{-- }}
<li class="list-divider"></li>
<li class="list-header">Solicitudes</li>
@include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_index', 'url' => route('solicitud.index'), 'icon' => 'ti-envelope','text' => 'Enviar solicitud'])
--}}


<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Otros</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'escuela_plancurricular_index',
            'url' => route('escuela.plancurricular.index', user()->escuelas->first()),
            'icon' => 'pli-book',
            'text' => 'Planes curriculares',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'escuela_convalidacion_interna_index',
            'url' => route('escuela.convalidacion_interna.index', user()->escuelas->first()),
            'icon' => 'pli-switch',
            'text' => 'Convalidaciones internas',
        ])
    </ul>
</div>
