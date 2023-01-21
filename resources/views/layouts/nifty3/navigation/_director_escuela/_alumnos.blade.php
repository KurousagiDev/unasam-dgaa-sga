<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Alumnos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'icon' => 'pli-file-search','text' => 'Búsqueda'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'matricula_index', 'url' => route('escuela.matricula.index', user()->escuelas()->first()), 'icon' => 'pli-books-2','text' => 'Ficha de matrícula en bloque'])
                <li  class="nav-item has-sub">
            <a href="#" id="alumno_fichas" class="mininav-toggle nav-link collapsed"><i class="pli-file fs-5 me-2"></i>
                <span class="nav-label ms-1">Reportes</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{--Contraseñas--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'password_alumno_index', 'url' => route('escuela.alumno.password.index', user()->escuelas->first()), 'text' => 'Contraseñas', 'is_title' => false])
                {{--Matriculados sin pago--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()), 'text' => 'Matriculados sin pago', 'is_title' => false])
                {{--Alumnos en riesgo acdémico--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'riesgoacademico_index', 'url' => route('riesgo_academico.index'), 'text' => 'Riesgo académico', 'is_title' => false])
                {{--Tercera vez mismo docente--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'docente_index', 'url' => route('report.terceravez_mismodocente'), 'text' => 'Tercera vez con el mismo docente', 'is_title' => false])
                {{--Matriculas Eliminadas--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'docente_index2', 'url' => route('escuela.cruces.index', [user()->escuelas()->first()->getId()]), 'text' => 'Matriculas Eliminadas', 'is_title' => false])
            </ul>
        </li>
    </ul>
</div>