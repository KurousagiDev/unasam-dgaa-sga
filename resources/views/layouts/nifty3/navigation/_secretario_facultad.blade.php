@include('layout.sidebar._sidebar_item', ['id' => 'inicio', 'url' => route('user.show', user()),
'icon' => 'fa fa-home', 'text' => 'Inicio', 'is_title' => false])
<li class="list-divider"></li>

<li class="list-header">Procesos</li>
@include('layout.sidebar._sidebar_item', ['id' => 'resolucion_index', 'url' => route('resolucion.index'),
'icon' => 'fa fa-file-pdf-o', 'text' => 'Resoluciones registradas', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'resolucion_create', 'url' => route('resolucion.create', ['semestre' => config('settings.semestre')]),
'icon' => 'fa fa-plus', 'text' => 'Registo de resoluciones', 'is_title' => true])

