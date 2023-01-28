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
</li>
