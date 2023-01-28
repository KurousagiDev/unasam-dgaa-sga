
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Reportes</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_encuestas_index', 'url' => route('escuela.encuesta.index', user()->escuelas->first()),'icon' => 'pli-speech-bubbles', 'text' => 'Encuestas por alumno'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_alumno_index', 'url' => route('escuela.alumnos.index', user()->escuelas->first()),'icon' => 'pli-profile', 'text' => 'Reporte de matriculados'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_alumno_index', 'url' => route('escuela.reporte.consolidado.index', [user()->escuelas->first(),'semestre'=> config('settings.semestre')]),'icon' => 'pli-stapler', 'text' => 'Reporte consolidado'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_cuadro_meritos_index', 'url' => route('escuela.cuadro_meritos.index', user()->escuelas->first()),'icon' => 'pli-optimization', 'text' => 'Reporte de cuadro de méritos'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'indicadores_index', 'url' => route('indicadores.index'),'icon' => 'pli-bar-chart', 'text' => 'Reportes estadísticos'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_equivalencias_index', 'url' => route('escuela.equivalencias.index', user()->escuelas->first()),'icon' => 'pli-notepad', 'text' => 'Reportes curriculares'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_preactas_index', 'url' => route('escuela.preactas.index', user()->escuelas->first()),'icon' => 'pli-printer', 'text' => 'Impresión de preactas'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_s03_index', 'url' => route('escuela.s03.index', user()->escuelas->first()), 'icon' => 'pli-check','text' => 'Reportes de asistencia'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_egresados_index', 'url' => route('escuela.egresados.index', user()->escuelas->first()), 'icon' => 'pli-check-2','text' => 'Egresados', 'new' => false])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_bi', 'url' => '/escuelas/bi', 'icon' => 'pli-check-2','text' => 'Reportes estadísticos', 'new' => true])
        
    </ul>
</div>