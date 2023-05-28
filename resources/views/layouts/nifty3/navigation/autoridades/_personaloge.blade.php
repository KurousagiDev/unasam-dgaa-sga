<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">General</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'docente_index',
            'url' => route('docente.index'),
            'icon' => 'pli-bolt',
            'text' => 'Legajos docentes',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'cursos_virtuales_index',
            'url' => route('escuela.virtuales.index', [user()->escuelas->first()]),
            'icon' => 'ti-file',
            'text' => 'Solicitud de cursos',
        ])
        {{-- @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'cursos_analisis_no_presencial_index', 'url' => route('escuela.analisis_no_presencial.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => '1. Condiciones de la adaptación', 'is_title' => true, 'new' => true, 'class'=> 'bg-warning'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'cursos_adaptacion_no_presencial_index', 'url' => route('escuela.adaptacion_no_presencial.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => '2. Alcances de la adaptación', 'is_title' => true, 'new' => true, 'class'=> 'bg-pink'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_voucher_index', 'url' => '/escuela/' . user()->escuelas->first()->id . '/voucher', 'icon' => 'pli-receipt','text' => 'Validación de váuchers', 'is_title' => true,  'new' => true, 'class'=> 'bg-warning'])
        
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_criticos_virtuales_index', 'url' => '/escuelas/'.user()->escuelas->first()->id.'/criticos_virtuales', 
        'icon' => 'pli-exclamation', 'text' => 'Cursos críticos', 'is_title' => true])
        --}}

        {{--
            @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_curso_semestre_index', 'url' => route('escuela.curso_semestre.index', [user()->escuelas->first(),'semestre'=> config('settings.semestre')]), 'icon' => 'ti-file', 'text' => 'Oferta de cursos', 'is_title' => true, 'new' => true, 'class'=> 'bg-warning'])
        --}}

        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'escuela_requerimientos_index',
            'url' => route('escuela.requerimientos.index', [user()->escuelas->first(), 'semestre' => semestre_adelanto()]),
            'icon' => 'pli-gowalla',
            'text' => 'Requerimiento de cursos',
        ])
        @include('layouts.nifty3.navigation._sidebar_item', [
            'id' => 'escuela_horario_index',
            'url' => route('escuela.horario.index', user()->escuelas->first()),
            'icon' => 'pli-calendar',
            'text' => 'Elaboración de horarios',
        ])

    </ul>
</div>
