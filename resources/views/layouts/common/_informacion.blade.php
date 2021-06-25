
<li class="list-header">Licenciamiento</li>
@include('layout.sidebar._sidebar_item', ['id' => 'plan_index1', 'url' => '/reportes',
'icon' => 'pli-folder-with-document', 'text' => 'Reportes', 'is_title' => true, 'class'=> ''])
@include('layout.sidebar._sidebar_item', ['id' => 'plan_index2', 'url' => '/normativa',
'icon' => 'pli-file-clipboard-file-text', 'text' => 'Normatividad', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'plan_index3', 'url' => '/manuales',
'icon' => 'pli-books', 'text' => 'Manuales', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'plan_index4', 'url' => '/indicadores/encuestas_academicas',
'icon' => 'pli-bar-chart', 'text' => 'Supervisión', 'is_title' => true])