<li class="list-header">Mi cuenta</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('user.show', user()->id), 'icon' => 'ti-user','text' => 'Mis datos', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('user.escuela.index', user()->id), 'icon' => 'ti-layout-grid4','text' => 'Escuelas', 'is_title' => true])

<li class="list-divider"></li>
<li class="list-header">Campus Digital</li>
@include('layout.sidebar._sidebar_item', ['id' => 'departamento_sva_show', 'url' => route('escuela.sva.seleccion',[user()->escuelas()->first(),config('settings.semestre')]),
    'icon' => 'ti-notepad', 'text' => 'Uso del campus digital', 'is_title' => true, 'new' => false])
<li class="list-divider"></li>
<li class="list-header">Procesos</li>
@include('layout.sidebar._sidebar_item', ['active' => true, 'id' => 'escuela_requerimientos_index', 'url' => route('escuela.requerimientos.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => 'Requerimientos', 'is_title' => true])

@include('layout.sidebar._sidebar_item', ['active' => user()->puede_llenar_carga, 'id' => 'departamento_carga_index', 'url' => route('departamento.procesos.carga_academica', user()->departamentos()->first()),
'icon' => 'ti-ruler-pencil', 'text' => 'Programación de carga', 'is_title' => true])

@include('layout.sidebar._sidebar_item', ['active' => user()->puede_llenar_horarios, 'id' => 'escuela_horario_index', 'url' => route('escuela.horario.index', user()->escuelas->first()), 'icon' => 'ti-calendar','text' => 'Programación de horarios', 'is_title' => true])


{{--
@include('layout.sidebar._sidebar_item', ['id' => 'evaluacion_recursos_digitales_index', 'url' => route('escuela.evaluacion_recursos_digitales.index', [user()->escuelas->first()]),'icon' => 'pli-check-2', 'text' => 'Evaluación de recursos digitales', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'cursos_no_presenciales_index', 'url' => route('escuela.no_presenciales.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => 'Registro de no presenciales', 'is_title' => true])
--}}@include('layout.sidebar._sidebar_item', ['id' => 'escuela_silabo_validacion_index', 'url' => route('escuela.validacion_matricula.index', user()->escuelas->first()), 'icon' => 'pli-check-2','text' => 'Validación de matrículas',  'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_silabo_validacion_index', 'url' => route('escuela.validacion_silabo.index', user()->escuelas->first()), 'icon' => 'pli-check','text' => 'Validación de sílabos', 'is_title' => true])

<li class="list-divider"></li>
<li class="list-header">Reportes</li>
@include('layout.sidebar._sidebar_item', ['id' => 'departamento_procesos_cumplimiento_index', 'url' => route('departamento.cumplimiento.index2', user()->departamentos()->first()), 'icon' => 'ti-check-box', 'text' => 'Indicadores del desempeño docente', 'is_title' => true])
<!--li id="docente_index3">
    <a href="{{route('prorateo.index', [user()->escuelas()->first()->getId(), 'semestre' => '2019-0'])}}" class="active">

            <i class="fa fa-dollar"></i>
            <span class="menu-title">
                Productividad docente
                <span class="label label-success pull-right">N</span>
            </span>

    </a>
</li-->

@include('layout.sidebar._sidebar_item', ['id' => 'escuela_alumno_index', 'url' => route('escuela.alumnos.index', user()->escuelas->first()),'icon' => 'ti-id-badge', 'text' => 'Reporte de matriculados', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_equivalencias_index', 'url' => route('escuela.equivalencias.index', user()->escuelas->first()),'icon' => 'ti-notepad', 'text' => 'Reportes curriculares', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_preactas_index', 'url' => route('escuela.preactas.index', user()->escuelas->first()),'icon' => 'ti-printer', 'text' => 'Impresión de preactas', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_cambio_grupos_index', 'url' => route('escuela.cambio_grupos.index', user()->escuelas->first()),'icon' => 'ti-id-badge', 'text' => 'Cambio de grupos', 'is_title' => true])



<li class="list-header">Alumnos</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'icon' => 'ti-search','text' => 'Búsqueda', 'is_title' => true])
<li>
    <a href="#">
        <i class="fa fa-file-pdf-o"></i>
        <span class="menu-title">Reportes</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Contraseñas
        @include('layout.sidebar._sidebar_item', ['id' => 'password_alumno_index', 'url' => route('escuela.alumno.password.index', user()->escuelas->first()), 'text' => 'Contraseñas', 'is_title' => false])
        --}}
        {{--Matriculados sin pago--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()), 'text' => 'Matriculados sin pago', 'is_title' => false])
        {{--Alumnos en riesgo acdémico--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'riesgoacademico_index', 'url' => route('report.terceravez'), 'text' => 'Riesgo académico', 'is_title' => false])
        {{--Matriculas Eliminadas--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'docente_index2', 'url' => route('escuela.cruces.index', [user()->escuelas()->first()->getId()]), 'text' => 'Matriculas Eliminadas', 'is_title' => false])
    </ul>
</li>

@if(user()->departamentos()->count()>0)
    <li class="list-divider"></li>
    <li class="list-header">Departamento</li>
    @include('layout.sidebar._sidebar_item', ['id' => 'departamento_s04_index', 'url' => route('supervision.departamento.s04.index', user()->departamentos()->first()),
   'icon' => 'ti-ruler-pencil', 'text' => 'Ver supervisiones', 'is_title' => true])
    @include('layout.sidebar._sidebar_item', ['id' => 'departamento_s04_index', 'url' => route('supervision.departamento.s04.create', user()->departamentos()->first()),
   'icon' => 'ti-ruler-pencil', 'text' => 'Supervisión S04', 'is_title' => true])
    @include('layout.sidebar._sidebar_item', ['id' => 'departamento_procesos_cumplimiento_index',
        'url' => route('departamento.cumplimiento.index', user()->departamentos()->first()),
        'icon' => 'ti-check-box', 'text' => 'Cumplimiento SGA', 'is_title' => true])
@endif
@if(user()->escuelas()->count()>0)
        {{--Formato S05--}} 
        @include('layout.sidebar._sidebar_item', [ 'id' => 'departamento_s05_index', 'url' => route('supervision.escuela.s05.index', user()->escuelas->first()), 'text' => 'Resumen S05', 'is_title' => true, ])
        @include('layout.sidebar._sidebar_item', ['id' => 'departamento_s05_create', 'url' => route('supervision.escuela.s05.create', user()->escuelas->first()), 'text' => 'Supervisión S05', 'is_title' => true])

@endif
<li class="list-divider"></li>
<li class="list-header">Asistencia</li>
@include('layout.sidebar._sidebar_item', ['id' => 'departamento_asistencia_show', 'url' => route('departamento.asistencia.show',[user()->departamentos()->first(),config('settings.semestre')]),
    'icon' => 'ti-file', 'text' => 'Uso del registro de asistencia', 'is_title' => true])


@if(user()->laboratorios()->count()>0)
    <li class="list-divider"></li>
    <li class="list-header">Laboratorios</li>
    @include('layout.sidebar._sidebar_item', ['id' => 'laboratorio_horarios_index', 'url' => route('laboratorio.horario.index', user()->laboratorios->first()),'icon' => 'ti-calendar', 'text' => 'Programación de horarios', 'is_title' => true])

@endif

<li class="list-divider"></li>

<li class="list-header">Escuela</li>
{{--
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_requerimientos_index', 'url' => route('escuela.requerimientos.index', [user()->escuelas->first(),'semestre'=>'2019-0']),'icon' => 'ti-file', 'text' => 'Solicitar apertura de cursos', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_carga_create', 'url' => route('escuela.carga.create', user()->escuelas->first()),'icon' => 'ti-ruler-pencil', 'text' => 'Carga por escuela', 'is_title' => true])
--}}
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_plancurricular_index', 'url' => route('escuela.plancurricular.index', user()->escuelas->first()),'icon' => 'ti-agenda', 'text' => 'Planes curriculares', 'is_title' => true])
