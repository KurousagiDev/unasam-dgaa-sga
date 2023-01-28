<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Licenciamiento</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_index1', 'url' => '/reportes', 'icon' => 'pli-folder-with-document', 'text' => 'Reportes', 'class'=> ''])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_index2', 'url' => '/normativa', 'icon' => 'pli-file-clipboard-file-text', 'text' => 'Normatividad'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_index3', 'url' => '/manuales', 'icon' => 'pli-books', 'text' => 'Manuales'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_index4', 'url' => '/indicadores/encuestas_academicas', 'icon' => 'pli-bar-chart', 'text' => 'Supervisión'])
    </ul>
</div>