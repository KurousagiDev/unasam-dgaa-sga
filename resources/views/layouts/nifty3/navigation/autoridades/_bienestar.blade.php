<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Procesos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
     {{--Búsqueda de alumnos--}}
     @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_1index', 'url' => route('ficha.index'), 'icon' => 'pli-file','text' => 'Ver fichas registradas'])
     @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_2index', 'url' => route('riesgo_academico.index'), 'icon' => 'pli-optimization','text' => 'Alumnos en riesgo académico'])
     @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'icon' => 'pli-search-people','text' => 'Búsqueda de alumnos'])
    </ul>
</div>
