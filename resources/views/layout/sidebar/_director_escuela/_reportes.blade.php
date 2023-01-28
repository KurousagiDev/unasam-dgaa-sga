
<li class="list-divider"></li>
<li class="list-header">Reportes</li>
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_encuestas_index', 'url' => route('escuela.encuesta.index', user()->escuelas->first()),'icon' => 'ti-comments', 'text' => 'Encuestas por alumno', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_alumno_index', 'url' => route('escuela.alumnos.index', user()->escuelas->first()),'icon' => 'ti-id-badge', 'text' => 'Reporte de matriculados', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_alumno_index', 'url' => route('escuela.reporte.consolidado.index', [user()->escuelas->first(),'semestre'=>'2019-1']),'icon' => 'ti-id-badge', 'text' => 'Reporte consolidado', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_cuadro_meritos_index', 'url' => route('escuela.cuadro_meritos.index', user()->escuelas->first()),'icon' => 'ti-star', 'text' => 'Reporte de cuadro de méritos', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'indicadores_index', 'url' => route('indicadores.index'),'icon' => 'ti-bar-chart', 'text' => 'Reportes estadísticos', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_equivalencias_index', 'url' => route('escuela.equivalencias.index', user()->escuelas->first()),'icon' => 'ti-notepad', 'text' => 'Reportes curriculares', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_preactas_index', 'url' => route('escuela.preactas.index', user()->escuelas->first()),'icon' => 'ti-printer', 'text' => 'Impresión de preactas', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_s03_index', 'url' => route('escuela.s03.index', user()->escuelas->first()), 'icon' => 'pli-check','text' => 'Reportes de asistencia', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_egresados_index', 'url' => route('escuela.egresados.index', user()->escuelas->first()), 'icon' => 'pli-check-2','text' => 'Egresados', 'is_title' => true, 'new' => false])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_bi', 'url' => '/escuelas/bi', 'icon' => 'pli-check-2','text' => 'Reportes estadísticos', 'is_title' => true, 'new' => true])

