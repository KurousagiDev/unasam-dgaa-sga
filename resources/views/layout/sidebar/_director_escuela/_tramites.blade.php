
<li class="list-header">Trámites</li>
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_escuela_solicitudes', 'url' => route('tramites.escuelas.solicitudes.index', user()->escuelas->first()), 'icon' => 'pli-notepad','text' =>
'Solicitudes', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_escuela_retiro_materias', 'url' => route('tramites.escuelas.retiro_materias.index', user()->escuelas->first()), 'icon' => 'pli-file-delete','text' =>
'Retiro de materias', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_escuela_retiro_semestre', 'url' => route('tramites.escuelas.retiro_semestre.index', user()->escuelas->first()), 'icon' => 'pli-inbox-out','text' =>
'Retiro de semestre', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'tramites_escuela_retiro_semestre', 'url' => route('tramites.escuelas.academicos.viewAll', user()->escuelas->first()), 'icon' => 'pli-folder-archive','text' =>
'Administración académica', 'is_title' => true])