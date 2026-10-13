
<li class="list-header">Procesos</li>
@include('layout.sidebar._sidebar_item', ['active' => user()->can('solicitar_curso_semestre', [user()->escuelas->first(), config('settings.semestre')]), 'id' => 'cursos_virtuales_index', 'url' => route('escuela.virtuales.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => 'Solicitud de cursos', 'is_title' => true])
{{--@include('layout.sidebar._sidebar_item', ['id' => 'cursos_analisis_no_presencial_index', 'url' => route('escuela.analisis_no_presencial.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => '1. Condiciones de la adaptación', 'is_title' => true, 'new' => true, 'class'=> 'bg-warning'])
@include('layout.sidebar._sidebar_item', ['id' => 'cursos_adaptacion_no_presencial_index', 'url' => route('escuela.adaptacion_no_presencial.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => '2. Alcances de la adaptación', 'is_title' => true, 'new' => true, 'class'=> 'bg-pink'])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_voucher_index', 'url' => '/escuela/' . user()->escuelas->first()->id . '/voucher', 'icon' => 'pli-receipt','text' => 'Validación de váuchers', 'is_title' => true,  'new' => true, 'class'=> 'bg-warning'])

@include('layout.sidebar._sidebar_item', ['id' => 'escuela_criticos_virtuales_index', 'url' => '/escuelas/'.user()->escuelas->first()->id.'/criticos_virtuales', 
'icon' => 'pli-exclamation', 'text' => 'Cursos críticos', 'is_title' => true])
--}}

{{--
    @include('layout.sidebar._sidebar_item', ['id' => 'escuela_curso_semestre_index', 'url' => route('escuela.curso_semestre.index', [user()->escuelas->first(),'semestre'=> config('settings.semestre')]), 'icon' => 'ti-file', 'text' => 'Oferta de cursos', 'is_title' => true, 'new' => true, 'class'=> 'bg-warning'])

--}}
@include('layout.sidebar._sidebar_item', ['active' => user()->can('solicitar_requerimiento_materia', [user()->escuelas->first(), semestre_adelanto()]), 'id' => 'escuela_requerimientos_index', 'url' => route('escuela.requerimientos.index', [user()->escuelas->first(),'semestre'=> semestre_adelanto()]), 'icon' => 'pli-gowalla', 'text' => 'Requerimiento de cursos', 'is_title' => true])

@include('layout.sidebar._sidebar_item', ['id' => 'escuela_horario_index', 'url' => route('escuela.horario.index', user()->escuelas->first()), 'icon' => 'ti-calendar','text' => 'Elaboración de horarios', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_cambio_grupos_index', 'url' => route('escuela.cambio_grupos.index', user()->escuelas->first()),'icon' => 'ti-id-badge', 'text' => 'Cambio de grupos', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_silabo_validacion_index', 'url' => route('escuela.validacion_matricula.index', user()->escuelas->first()), 'icon' => 'pli-check-2','text' => 'Validación de matrículas',  'is_title' => true])

{{--Asistencia
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_suspension_iexcelndex', 'url' => route('suspension.show', user()->escuelas->first()), 'icon' => 'fa fa-calendar-times-o','text' => 'Registro de suspensión de clases', 'is_title' => true])

<a href="{{route('escuela.reincorporacion.index', [user()->escuelas->first()])}}" class="active">
    <i class="fa fa-dollar"></i>
    <span class="menu-title">
        Matrícula por reincorporación
    </span>
</a>
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_paralelos_index', 'url' => route('escuela.paralelos.index', user()->escuelas->first()), 'icon' => 'pli-arrow-inside','text' => 'Materias paralelas', 'is_title' => true])



@include('layout.sidebar._sidebar_item', ['id' => 'asistencia_dir_escuela_index', 'url' => route('reprogramacion.verReprogramacion', user()->escuelas->first()), 'icon' => 'fa fa-calendar-times-o','text' => 'Clases reprogramadas', 'is_title' => true])

--}}
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_silabo_validacion_index', 'url' => route('escuela.validacion_silabo.index', user()->escuelas->first()), 'icon' => 'pli-check','text' => 'Validación de sílabos', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_habilitar_formulas_index', 'url' => route('escuela.habilitar_formulas.index', user()->escuelas->first()), 'icon' => 'pli-unlock','text' => 'Habilitar fórmulas vencidas', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'plan_estudios_plan_index', 'url' => route('plan_estudios.plan.index'), 'icon' => 'pli-book','text' => 'Planes de estudios', 'is_title' => true, 'new' => false])
{{--
@include('layout.sidebar._sidebar_item', ['id' => 'ver_plan_estudios', 'url' => route('verplanes'), 'text' => 'Plan de estudios 2019-2', 'is_title' => true, 'icon' => 'pli-book'])


<li><a href="#">
    <i class="fa fa-book"></i>
    <span class="menu-title">Plan de estudios</span>
    <i class="arrow"></i>
</a>

<ul class="collapse">

    {{--Registrar plan de estudios
    @include('layout.sidebar._sidebar_item', ['id' => 'registrar_plan_estudios', 'url' => route('verespecialidad'), 'text' => 'Registar plan de estudios', 'is_title' => false])
    {{--Reporte de plan de estudios
    @include('layout.sidebar._sidebar_item', ['id' => 'ver_plan_estudios', 'url' => route('verplanes'), 'text' => 'Ver plan de estudios', 'is_title' => false])
    {{--Ver observacione de OGCU  s
    @include('layout.sidebar._sidebar_item', ['id' => 'observaciones_ogcu', 'url' => route('verescuelas'), 'text' => 'Ver observaciones', 'is_title' => false])
    </ul>

</li>
--}}