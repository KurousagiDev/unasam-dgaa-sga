@include('layout.sidebar._sidebar_item', [
    'id' => 'departamento_show',
    'url' => route('departamento.show', user()->departamentos->first()),
    'icon' => 'ti-file',
    'text' => 'Inicio',
    'is_title' => true,
])
<li class="list-divider"></li>
<li class="list-header">Docentes</li>
@include('layout.sidebar._sidebar_item', [
    'id' => 'trabajador_index',
    'url' => route('trabajador.index'),
    'icon' => 'ti-search',
    'text' => 'Búsqueda',
    'is_title' => true,
])
@include('layout.sidebar._sidebar_item', [
    'id' => 'trabajador_create',
    'url' => route('trabajador.create'),
    'icon' => 'ti-plus',
    'text' => 'Agregar docente',
    'is_title' => true,
])
<li class="list-divider"></li>
<li class="list-header">Inicio de semestre</li>
{{-- Distribución de carga académica --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'departamento_procesos_carga_academica_index',
    'url' => route('departamento.procesos.carga_academica', user()->departamentos->first()),
    'icon' => 'ti-ruler-pencil',
    'text' => 'Distribución de carga académica',
    'is_title' => true,
])
{{-- Validación de fórmulas --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'departamento_formula_index',
    'url' => route('departamento.silabos.index', user()->departamentos->first()),
    'icon' => 'ti-pencil-alt',
    'text' => 'Control de sílabos',
    'is_title' => true,
])
<li class="list-header">Cátedra compartida</li>
@include('layout.sidebar._sidebar_item', [
    'id' => 'medicina_marcar_cursos',
    'url' => url('medicina/marcar-cursos'),
    'icon' => 'pli-check',
    'text' => 'Marcar Cursos',
    'is_title' => true,
])
@include('layout.sidebar._sidebar_item', [
    'id' => 'medicina_carga',
    'url' => route('medicina.carga.index'),
    'icon' => 'pli-calendar',
    'text' => 'Carga',
    'is_title' => true,
])

<li class="list-header">Cierre de semestre</li>
@include('layout.sidebar._sidebar_item', ['id' => 'actividad_semestral_index', 'url' => route('actividad_semestral.index'),
'icon' => 'ti ti-file', 'text' => 'Actividad semestral', 'is_title' => true])
@include('layout.sidebar._sidebar_item', [ 'id' => 'departamento_procesos_cumplimiento_index', 'url' => route( 'departamento.cumplimiento.index', user()->departamentos()->first()), 'icon' => 'ti-check-box', 'text' => 'Cumplimiento SGA', 'is_title' => true, ])
@include('layout.sidebar._sidebar_item', [ 'id' => 'departamento_procesos_cumplimiento_index2', 'url' => route( 'departamento.cumplimiento.indexNotas', user()->departamentos()->first()), 'icon' => 'ti-check-box', 'text' => 'Ingreso de notas a tiempo', 'is_title' => true, ])
@include('layout.sidebar._sidebar_item', [ 'id' => 'departamento_actas_index', 'url' => route('departamento.actas.index', [ user()->departamentos()->first() ]), 'icon' => 'ti-check', 'text' => 'Constancia de validación de actas', 'is_title' => true, ])

<li class="list-header">Integración</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => 'https://integracion.unasam.dev/', 'icon' => 'fa fa-pie-chart','text' => 'Sistemas integrados', 'is_title' => true])


<li class="list-header">Supervisión</li>
{{--
@include('layout.sidebar._sidebar_item', [
    'id' => 'plan_estudios_plan_index',
    'url' => route('plan_estudios.departamento.cursos.index', user()->departamentos->first()),
    'icon' => 'pli-book',
    'text' => 'Revisión de sumillas',
    'is_title' => true,
    ])
    --}}


{{-- Formato S04 --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'departamento_s04_index',
    'url' => route('supervision.departamento.s04.index', user()->departamentos->first()),
    'text' => 'Resumen S04',
    'is_title' => true,
])
@include('layout.sidebar._sidebar_item', [
    'id' => 'departamento_s04_create',
    'url' => route('supervision.departamento.s04.create', user()->departamentos->first()),
    'text' => 'Supervisión S04',
    'is_title' => true,
])

{{--
<li class="list-divider"></li>
<li class="list-header">Integración</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => '/integracion/departamentos', 'icon' => 'fa fa-pie-chart','text' => 'Sistemas integrados', 'is_title' => true])

--}}

<li class="list-header">Reportes</li>
@include('layout.sidebar._sidebar_item', [ 'id' => 'departamento_cursos_index', 'url' => route('departamento.reportes.cursos', [user()->departamentos->first()]), 'icon' => 'ti-list', 'text' => 'Matriculados por curso', 'is_title' => true, ])

{{--
@include('layout.sidebar._sidebar_item', [
    'id' => 'cursos_adaptacion_no_presencial_index',
    'url' => route('departamento.analisis_no_presencial', [user()->departamentos->first()]),
    'icon' => 'ti-file',
    'text' => '2. Alcances de la adaptación',
    'is_title' => true,
])
    --}}


{{-- @include('layout.sidebar._sidebar_item', ['id' => 'departamento_alternativas_index', 'url' => route('departamento.report.alternativas_mismodocente', user()->departamentos->first()),
'icon' => 'ti-exchange-vertical', 'text' => 'Alternativas docentes', 'is_title' => true]) --}}
@include('layout.sidebar._sidebar_item', [
    'id' => 'docente_index',
    'url' => route('docente.index'),
    'icon' => 'ti ti-user',
    'text' => 'Legajos docentes',
    'is_title' => true,
])
@include('layout.sidebar._sidebar_item', [
    'id' => 'docente_index',
    'target' => '_blank',
    'url' => route('silabo.export.index', config('settings')->semestre),
    'icon' => 'ti ti-file',
    'text' => 'Sílabos docentes',
    'is_title' => true,
])
@include('layout.sidebar._sidebar_item', [
    'id' => 'trabajador_index',
    'url' => route('departamento.carga.index', user()->departamentos->first()),
    'icon' => 'fa fa-table',
    'text' => 'Carga y horarios docentes',
    'is_title' => true,
])
@include('layout.sidebar._sidebar_item', [
    'id' => 'trabajador_index',
    'url' => route('departamento.horario.index', user()->departamentos->first()),
    'icon' => 'fa fa-calendar',
    'text' => 'Reportes de horarios',
    'is_title' => true,
])
@include('layout.sidebar._sidebar_item', [
    'id' => 'encuesta_academica_index',
    'url' => route('encuesta_academica.index', ['departamento' => user()->departamentos->first()->id]),
    'icon' => 'ti-calendar',
    'text' => 'Resultados encuestas',
    'is_title' => true,
])
@if (user()->escuelas()->count() > 0)
    @include('layout.sidebar._sidebar_item', [
        'id' => 'plan_index',
        'url' => route('escuela.plancurricular.index', user()->escuelas->first()->escuela_id),
        'icon' => 'fa fa-file',
        'text' => 'Planes curriculares',
        'is_title' => true,
    ])
@endif
