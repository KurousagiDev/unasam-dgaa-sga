

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Docentes</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_index', 'url' => route('trabajador.index'), 'icon' => 'pli-search-people','text' => 'Búsqueda', 'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'trabajador_index', 'url' => route('departamento.carga.index', user()->departamentos()->first()),
        'icon' => 'pli-calendar', 'text' => 'Carga y horarios docentes', 'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'docente_index', 'url' => route('docente.index'),
        'icon' => 'pli-user', 'text' => 'Legajos docentes', 'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'actividad_semestral_index', 'url' => route('actividad_semestral.index'),
        'icon' => 'pli-file', 'text' => 'Actividad semestral', 'is_title' => true])
    </ul>
</div>


<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Otros</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'encuesta_academica_index', 'url' => route('encuesta_academica.index', ['departamento' => user()->departamentos()->first()->id]),
        'icon' => 'pli-pie-chart', 'text' => 'Resultados encuestas', 'is_title' => true])
        
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'estp_docentes',
            'icon' => 'pli-teacher',
            'url' => '/estp/docentes',
            'text' => 'Reporte datos docentes',
            'is_title' => false,
        ])
    </ul>
</div>