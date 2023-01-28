@include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('docente.index'),
'icon' => 'fa-bolt', 'text' => 'Legajos docentes', 'is_title' => false])
@include('layout.sidebar._sidebar_item', ['id' => 'cursos_virtuales_index', 'url' => route('escuela.virtuales.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => 'Solicitud de cursos', 'is_title' => true, 'class'=> 'bg-mint text-white-forced'])
{{--@include('layout.sidebar._sidebar_item', ['id' => 'cursos_analisis_no_presencial_index', 'url' => route('escuela.analisis_no_presencial.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => '1. Condiciones de la adaptación', 'is_title' => true, 'new' => true, 'class'=> 'bg-warning'])
@include('layout.sidebar._sidebar_item', ['id' => 'cursos_adaptacion_no_presencial_index', 'url' => route('escuela.adaptacion_no_presencial.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => '2. Alcances de la adaptación', 'is_title' => true, 'new' => true, 'class'=> 'bg-pink'])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_voucher_index', 'url' => '/escuela/' . user()->escuelas->first()->id . '/voucher', 'icon' => 'pli-receipt','text' => 'Validación de váuchers', 'is_title' => true,  'new' => true, 'class'=> 'bg-warning'])

@include('layout.sidebar._sidebar_item', ['id' => 'escuela_criticos_virtuales_index', 'url' => '/escuelas/'.user()->escuelas->first()->id.'/criticos_virtuales', 
'icon' => 'pli-exclamation', 'text' => 'Cursos críticos', 'is_title' => true])
--}}

{{--
    @include('layout.sidebar._sidebar_item', ['id' => 'escuela_curso_semestre_index', 'url' => route('escuela.curso_semestre.index', [user()->escuelas->first(),'semestre'=> config('settings.semestre')]), 'icon' => 'ti-file', 'text' => 'Oferta de cursos', 'is_title' => true, 'new' => true, 'class'=> 'bg-warning'])
--}}

@include('layout.sidebar._sidebar_item', ['id' => 'escuela_requerimientos_index', 'url' => route('escuela.requerimientos.index', [user()->escuelas->first(),'semestre'=> semestre_adelanto()]), 'icon' => 'pli-gowalla', 'text' => 'Requerimiento de cursos', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_horario_index', 'url' => route('escuela.horario.index', user()->escuelas->first()), 'icon' => 'ti-calendar','text' => 'Elaboración de horarios', 'is_title' => true])
