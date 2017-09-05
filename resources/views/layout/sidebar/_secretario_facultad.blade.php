@include('layout.sidebar._sidebar_item', ['id' => 'inicio', 'url' => route('user.show', user()),
'icon' => 'fa fa-home', 'text' => 'Inicio', 'is_title' => false])
<li class="list-divider"></li>

<li class="list-header">Procesos</li>
@include('layout.sidebar._sidebar_item', ['id' => 'resolucion_index', 'url' => route('resolucion.create'),
'icon' => 'fa fa-file-pdf-o', 'text' => 'Registo de resoluciones', 'is_title' => false])

