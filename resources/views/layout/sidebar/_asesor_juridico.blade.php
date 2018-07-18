<li class="list-header">Mi cuenta</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('user.show', user()->id), 'icon' => 'ti-user','text' => 'Mis datos', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('user.escuela.index', user()->id), 'icon' => 'ti-layout-grid4','text' => 'Escuelas', 'is_title' => true])

<li class="list-divider"></li>
<li class="list-header">Consultas</li>
@include('layout.sidebar._sidebar_item', ['id' => 'estado_alumno.index', 'url' => route('estado_alumno.index'), 'text' => 'Consulta del estado de los alumnos', 'is_title' => false])

