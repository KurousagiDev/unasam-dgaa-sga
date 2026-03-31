<li class="list-header">Mi cuenta</li>
@include('layout.sidebar._sidebar_item', [
    'id' => 'alumno_index',
    'url' => route('user.show', user()->id),
    'icon' => 'ti-user',
    'text' => 'Mis datos',
    'is_title' => true,
])
@include('layout.sidebar._sidebar_item', [
    'id' => 'alumno_index',
    'url' => route('user.escuela.index', user()->id),
    'icon' => 'ti-layout-grid4',
    'text' => 'Escuelas',
    'is_title' => true,
])
{{-- }}
<li class="list-header">Archivos</li>
@include('layout.sidebar._sidebar_item', ['id' => 'mejora_competencias', 'url' => '/mejora_competencias',
'icon' => 'pli-doctor', 'text' => 'Mejora continua de planes de estudio', 'is_title' => true, 'new' => false]) --}}

{{-- ALUMNOS --}}
@include('layout.sidebar._director_escuela._alumnos')


{{-- PROCESOS --}}
@include('layout.sidebar._director_escuela._procesos')

{{-- NUEVOS MÓDULOS --}}
@include('layout.sidebar._director_escuela._nuevos_modulos')

<li class="list-divider"></li>
<li class="list-header">Integración</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => 'https://integracion.unasam.dev/                           ', 'icon' => 'fa fa-pie-chart','text' => 'Sistemas integrados', 'is_title' => true])
<li class="list-header">Supervisión</li>
{{-- Formato S05 --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'departamento_s05_index',
    'url' => route('supervision.escuela.s05.index', user()->escuelas->first()),
    'text' => 'Resumen S05',
    'is_title' => true,
])
@include('layout.sidebar._sidebar_item', [
    'id' => 'departamento_s05_create',
    'url' => route('supervision.escuela.s05.create', user()->escuelas->first()),
    'text' => 'Supervisión S05',
    'is_title' => true,
])


{{-- REPORTES --}}
@include('layout.sidebar._director_escuela._reportes')

{{-- TRÁMITES 
@include('layout.sidebar._director_escuela._tramites')
--}}
{{-- }}
<li class="list-divider"></li>
<li class="list-header">Solicitudes</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('solicitud.index'), 'icon' => 'ti-envelope','text' => 'Enviar solicitud', 'is_title' => true])
--}}


{{-- ESCUELA --}}
<li class="list-divider"></li>
<li class="list-header">Escuela</li>
@include('layout.sidebar._sidebar_item', [
    'id' => 'escuela_plancurricular_index',
    'url' => route('escuela.plancurricular.index', user()->escuelas->first()),
    'icon' => 'ti-agenda',
    'text' => 'Planes curriculares',
    'is_title' => true,
])
@include('layout.sidebar._sidebar_item', [
    'id' => 'escuela_convalidacion_interna_index',
    'url' => route('escuela.convalidacion_interna.index', user()->escuelas->first()),
    'icon' => 'ti-split-v-alt',
    'text' => 'Convalidaciones internas',
    'is_title' => true,
])
{{--
<li class="list-divider"></li>
<li class="list-header">Supervisiones</li>
@include('layout.sidebar._sidebar_item', [
    'id' => 'supervisiones_s07index',
    'url' => route('supervision.s07.index'),
    'text' => 'Formatos S07',
    'is_title' => false,
])
--}}