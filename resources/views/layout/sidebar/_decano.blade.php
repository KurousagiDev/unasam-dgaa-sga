
@include('layout.sidebar._sidebar_item', ['id' => 'inicio', 'url' => route('user.show', user()),
'icon' => 'fa fa-home', 'text' => 'Inicio', 'is_title' => false])
<li class="list-divider"></li>

<li class="list-header">Escuelas Profesionales</li>
@include('layout.sidebar._sidebar_item', ['id' => 'materias_solicitadas', 'url' => route('app.facultad.materias.materias_escuela',[user()->facultades->first(),'semestre' => config('settings.semestre')]),
'icon' => 'fa fa-file', 'text' => 'Materias solicitadas', 'is_title' => true])

<li><a href="#">
        <i class="fa fa-calendar"></i>
        <span class="menu-title">Horarios</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--distribucion de horarios--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'distribucion_horas', 'url' => route('app.facultad.horarios.distribucion', [user()->facultades->first(),'semestre' => config('settings.semestre')]), 'text' => 'Distribución de horas', 'is_title' => false])
        {{--Cruces de horario--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'cruces_horario', 'url' => route('app.escuela.horario.cruces.show',[user()->escuelas->first(),'semestre' => config('settings.semestre')]), 'text' => 'Cruces de horario', 'is_title' => false])
        {{--Modificaciones de horario--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'modificaciones_horario', 'url' => route('app.facultad.horarios.modificaciones', [user()->facultades->first(),'semestre' => config('settings.semestre')]), 'text' => 'Modificaciones de horario', 'is_title' => false])
    </ul
</li>


@include('layout.sidebar._sidebar_item', ['id' => 'matricula_index', 'url' => route('app.facultad.matriculas.index', [user()->facultades->first(),'semestre' => config('settings.semestre')]),
'icon' => 'fa fa-check-square-o', 'text' => 'Matrícula', 'is_title' => true])


<li><a href="#">
        <i class="fa fa-check-circle"></i>
        <span class="menu-title">Sílabos</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Ingreso de sílabos--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'ingresoobj', 'url' => route('app.facultad.silabos_escuela.objetivos', [user()->facultades->first(),'semestre' => config('settings.semestre')]),
         'text' => 'Sílabos por objetivos', 'is_title' => false])

        @include('layout.sidebar._sidebar_item', ['id' => 'silabosE', 'url' => route('app.facultad.silabos_escuela.competencias', [user()->facultades->first(),'semestre' => config('settings.semestre')]),
        'text' => 'Sílabos por competencias', 'is_title' => false])</ul>
</li>
{{--Ingreso de sílabos
@include('layout.sidebar._sidebar_item', ['id' => ' alumno_index', 'url' => route('alumno.index'), 'icon' => 'fa fa-id-badge','text' => 'Estudiantes', 'is_title' => false])
--}}
@include('layout.sidebar._sidebar_item', ['id' => 'plan_index', 'url' => route('app.facultad.plan.index',[user()->facultades->first()]),
 'icon' => 'fa fa-file-archive-o','text' => 'Ver planes de estudios', 'is_title' => false])

<li class="list-header">Departamentos Académicos</li>
@include('layout.sidebar._sidebar_item', ['id' => 'materias_aperturadas', 'url' => route('app.facultad.materias.materias_departamento',['semestre' => config('settings.semestre'),user()->facultades->first()]),
'icon' => 'fa fa-archive', 'text' => 'Materias aperturadas', 'is_title' => true])

@include('layout.sidebar._sidebar_item', ['id' => 'resolucion_index', 'url' => route('departamento.carga.index', [user()->departamentos()->first()]),
'icon' => 'fa fa-address-book-o', 'text' => 'Carga académica', 'is_title' => true])
<li>
    <a href="#">
        <i class="fa fa-file"></i>
        <span class="menu-title">Sílabos</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Ingreso de sílabos--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'ingreso_silabos', 'url' => route('app.facultad.silabos_departamento.objetivos', [user()->facultades->first(),'semestre' => config('settings.semestre')]), 'text' => 'Sílabos por objetivos', 'is_title' => false])
        {{--Cruces de horario--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'silaboscom', 'url' => route('app.facultad.silabos_departamento.competencias', [user()->facultades->first(),'semestre' => config('settings.semestre')]),
        'text' => 'Sílabos por competencias', 'is_title' => false])</ul>
</li>
        @include('layout.sidebar._sidebar_item', ['id' => 'recursos_index', 'url' => route('app.facultad.recursos.index',[user()->facultades->first(),'semestre' => config('settings.semestre')]),
        'icon' => 'fa fa-list-ul', 'text' => 'Cumplimiento de ingreso de recursos al SGA', 'is_title' => true])
{{--
        @include('layout.sidebar._sidebar_item', ['id' => 'asistencia_show', 'url' => route('departamento.asistencia.show',[user()->departamentos->first(),'semestre' => config('settings.semestre')]),
        'icon' => 'fa fa-check-square', 'text' => 'Uso del sistema de registro de asistencia', 'is_title' => true])
        @include('layout.sidebar._sidebar_item', ['id' => 'sva_show', 'url' => route('departamento.sva.show',[user()->departamentos->first(),'semestre' => config('settings.semestre')]),
        'icon' => 'fa fa-university', 'text' => 'Uso del campus digital de aprendizaje', 'is_title' => true])
--}}
        <li class="list-header">Secretario de consejo de facultad</li>
        @include('layout.sidebar._sidebar_item', ['id' => 'resolucion_index', 'url' => route('resolucion.index'),
         'icon' => 'fa fa-file-pdf-o', 'text' => 'Resoluciones ingresadas', 'is_title' => true])


<li>
    <a href="#">
        <i class="ti-layout-accordion-list"></i>
        <span class="menu-title">Supervisiones</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Formato S04--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'departamento_s04_index', 'url' => route('supervision.departamento.s04.index', user()->departamentos->first()), 'text' => 'Resumen S04', 'is_title' => true])
        @include('layout.sidebar._sidebar_item', ['id' => 'departamento_s04_create', 'url' => route('supervision.departamento.s04.create', user()->departamentos->first()), 'text' => 'Supervisión S04', 'is_title' => true])
  </ul>
</li>