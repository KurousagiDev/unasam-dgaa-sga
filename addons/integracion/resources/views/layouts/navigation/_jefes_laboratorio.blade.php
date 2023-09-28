<li class="list-header">Mi cuenta</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('user.show', user()->id), 'icon' => 'ti-user','text' => 'Mis datos', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('user.escuela.index', user()->id), 'icon' => 'ti-layout-grid4','text' => 'Escuelas', 'is_title' => true])

<li class="list-divider"></li>
<li class="list-header">Procesos</li>
@include('layout.sidebar._sidebar_item', ['id' => 'laboratorio_horarios_index', 'url' => route('laboratorio.horario.index', user()->laboratorios->first()),'icon' => 'ti-calendar', 'text' => 'Programación de horarios', 'is_title' => true])
{{--
@include('layout.sidebar._sidebar_item', ['id' => 'laboratorio_carga_create', 'url' => route('departamento.carga.create', user()->departamentos()->first()),'icon' => 'ti-ruler-pencil', 'text' => 'Programación de carga', 'is_title' => true])
--}}
<li class="list-divider"></li>
<li class="list-header">Reportes</li>
@include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index', 'url' => route('departamento.carga.index', user()->departamentos()->first()),
'icon' => 'fa fa-table', 'text' => 'Carga y horarios docentes', 'is_title' => true])