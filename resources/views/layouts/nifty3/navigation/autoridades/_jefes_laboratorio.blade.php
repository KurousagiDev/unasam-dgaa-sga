<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Mi cuenta</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'user_show',
            'url' => route('user.show', user()->id),
            'icon' => 'pli-user',
            'text' => 'Mis datos',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'user_escuela_index',
            'url' => route('user.escuela.index', user()->id),
            'icon' => 'pli-layout-grid',
            'text' => 'Escuelas',
        ])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Procesos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'laboratorio_horarios_index',
            'url' => route('laboratorio.horario.index', user()->laboratorios->first()),
            'icon' => 'pli-calendar',
            'text' => 'Programación de horarios',
        ])
        {{--
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'laboratorio_carga_create',
            'url' => route('departamento.carga.create', user()->departamentos()->first()),
            'icon' => 'pli-ruler-pencil',
            'text' => 'Programación de carga',
        ])
        --}}
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Reportes</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'departamento_carga_index',
            'url' => route('departamento.carga.index', user()->departamentos()->first()),
            'icon' => 'pli-table',
            'text' => 'Carga y horarios docentes',
        ])
    </ul>
</div>