<li class="list-divider"></li>


<li class="list-divider"></li>
<li class="list-header">Docentes</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('trabajador.index'), 'icon' => 'fa fa-search','text' => 'Búsqueda', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index', 'url' => route('departamento.carga.index', user()->departamentos()->first()),
'icon' => 'fa fa-table', 'text' => 'Carga y horarios docentes', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('docente.index'),
'icon' => 'ti ti-user', 'text' => 'Legajos docentes', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'actividad_semestral_index', 'url' => route('actividad_semestral.index'),
'icon' => 'ti ti-file', 'text' => 'Actividad semestral', 'is_title' => true])

<li class="list-header">Otros</li>
@include('layout.sidebar._sidebar_item', ['id' => 'encuesta_academica_index', 'url' => route('encuesta_academica.index', ['departamento' => user()->departamentos()->first()->id]),
'icon' => 'ti-calendar', 'text' => 'Resultados encuestas', 'is_title' => true])
@include('layout.sidebar._sidebar_item', [
    'id' => 'estp_docentes',
    'url' => '/estp/docentes',
    'text' => 'Reporte datos docentes',
    'is_title' => false,
    'icon' => 'ti ti-user'
])