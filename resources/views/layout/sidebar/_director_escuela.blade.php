<li class="list-header">Mi cuenta</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('user.show', user()->id), 'icon' => 'ti-user','text' => 'Mis datos', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('user.escuela.index', user()->id), 'icon' => 'ti-layout-grid4','text' => 'Escuelas', 'is_title' => true])
<li class="list-header">Archivos</li>
@include('layout.sidebar._sidebar_item', ['id' => 'mejora_competencias', 'url' => '/mejora_competencias',
'icon' => 'pli-doctor', 'text' => 'Mejora continua de planes de estudio', 'is_title' => true, 'new' => false])
<li class="list-header">Procesos</li>
{{--@include('layout.sidebar._sidebar_item', ['id' => 'cursos_virtuales_index', 'url' => route('escuela.virtuales.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => 'Cursos virtualizados', 'is_title' => true, 'new' => false])
@include('layout.sidebar._sidebar_item', ['id' => 'cursos_analisis_no_presencial_index', 'url' => route('escuela.analisis_no_presencial.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => '1. Condiciones de la adaptación', 'is_title' => true, 'new' => true, 'class'=> 'bg-warning'])
@include('layout.sidebar._sidebar_item', ['id' => 'cursos_adaptacion_no_presencial_index', 'url' => route('escuela.adaptacion_no_presencial.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => '2. Alcances de la adaptación', 'is_title' => true, 'new' => true, 'class'=> 'bg-pink'])


@include('layout.sidebar._sidebar_item', ['id' => 'escuela_voucher_index', 'url' => '/escuela/' . user()->escuelas->first()->id . '/voucher', 'icon' => 'pli-receipt','text' => 'Validación de váuchers', 'is_title' => true,  'new' => true, 'class'=> 'bg-warning'])
--}}
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_s03_index', 'url' => route('escuela.s03.index', user()->escuelas->first()), 'icon' => 'pli-check','text' => 'Reportes de asistencia', 'is_title' => true])

@include('layout.sidebar._sidebar_item', ['id' => 'escuela_requerimientos_index', 'url' => route('escuela.requerimientos.index', [user()->escuelas->first(),'semestre'=> config('settings.semestre')]), 'icon' => 'ti-file', 'text' => 'Requerimiento de cursos', 'is_title' => true])
{{--
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_curso_semestre_index', 'url' => route('escuela.curso_semestre.index', [user()->escuelas->first(),'semestre'=> config('settings.semestre')]), 'icon' => 'ti-file', 'text' => 'Oferta de cursos', 'is_title' => true, 'new' => true, 'class'=> 'bg-warning'])
--}}
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_horario_index', 'url' => route('escuela.horario.index', user()->escuelas->first()), 'icon' => 'ti-calendar','text' => 'Elaboración de horarios', 'is_title' => true])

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
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_silabo_validacion_index', 'url' => route('escuela.validacion_matricula.index', user()->escuelas->first()), 'icon' => 'pli-check-2','text' => 'Validación de matrículas', 'class'=> 'bg-warning',  'is_title' => true])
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
<li class="list-header">Alumnos</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'icon' => 'ti-search','text' => 'Búsqueda', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'matricula_index', 'url' => route('escuela.matricula.index', user()->escuelas()->first()), 'icon' => 'ti-search','text' => 'Ficha de matrícula en bloque', 'is_title' => true])
<li>
    <a href="#">
        <i class="fa fa-file-pdf-o"></i>
        <span class="menu-title">Reportes</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Contraseñas--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'password_alumno_index', 'url' => route('escuela.alumno.password.index', user()->escuelas->first()), 'text' => 'Contraseñas', 'is_title' => false])
        {{--Matriculados sin pago--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()), 'text' => 'Matriculados sin pago', 'is_title' => false])
        {{--Alumnos en riesgo acdémico--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'riesgoacademico_index', 'url' => route('riesgo_academico.index'), 'text' => 'Riesgo académico', 'is_title' => false])
        {{--Tercera vez mismo docente--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('report.terceravez_mismodocente'), 'text' => 'Tercera vez con el mismo docente', 'is_title' => false])
        {{--Matriculas Eliminadas--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'docente_index2', 'url' => route('escuela.cruces.index', [user()->escuelas()->first()->getId()]), 'text' => 'Matriculas Eliminadas', 'is_title' => false])
    </ul>
</li>{{--}}
<li class="list-divider"></li>
<li class="list-header">Solicitudes</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('solicitud.index'), 'icon' => 'ti-envelope','text' => 'Enviar solicitud', 'is_title' => true])
--}}
<li class="list-divider"></li>

<li class="list-header">Escuela</li>
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_plancurricular_index', 'url' => route('escuela.plancurricular.index', user()->escuelas->first()),'icon' => 'ti-agenda', 'text' => 'Planes curriculares', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_convalidacion_interna_index', 'url' => route('escuela.convalidacion_interna.index', user()->escuelas->first()),'icon' => 'ti-split-v-alt', 'text' => 'Convalidaciones internas', 'is_title' => true])
<li class="list-divider"></li>
<li class="list-header">Supervisiones</li>
@include('layout.sidebar._sidebar_item', ['id' => 'supervisiones_s07index', 'url' => route('supervision.s07.index'), 'text' => 'Formatos S07', 'is_title' => false])

<li class="list-divider"></li>
<li class="list-header">Reportes</li>
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_encuestas_index', 'url' => route('escuela.encuesta.index', user()->escuelas->first()),'icon' => 'ti-comments', 'text' => 'Encuestas por alumno', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_alumno_index', 'url' => route('escuela.alumnos.index', user()->escuelas->first()),'icon' => 'ti-id-badge', 'text' => 'Reporte de matriculados', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_alumno_index', 'url' => route('escuela.reporte.consolidado.index', [user()->escuelas->first(),'semestre'=>'2019-1']),'icon' => 'ti-id-badge', 'text' => 'Reporte consolidado', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_cuadro_meritos_index', 'url' => route('escuela.cuadro_meritos.index', user()->escuelas->first()),'icon' => 'ti-star', 'text' => 'Reporte de cuadro de méritos', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'indicadores_index', 'url' => route('indicadores.index'),'icon' => 'ti-bar-chart', 'text' => 'Reportes estadísticos', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_equivalencias_index', 'url' => route('escuela.equivalencias.index', user()->escuelas->first()),'icon' => 'ti-notepad', 'text' => 'Reportes curriculares', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_preactas_index', 'url' => route('escuela.preactas.index', user()->escuelas->first()),'icon' => 'ti-printer', 'text' => 'Impresión de preactas', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_cambio_grupos_index', 'url' => route('escuela.cambio_grupos.index', user()->escuelas->first()),'icon' => 'ti-id-badge', 'text' => 'Cambio de grupos', 'is_title' => true])

