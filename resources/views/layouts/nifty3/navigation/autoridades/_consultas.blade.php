<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Fichas socioeconómicas</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'user_index', 'url' => route('ficha.index'), 'icon' => 'pli-layout-grid', 'text' => 'Ver fichas registradas'])
    </ul>
</div>
@if(user()->id === 97)
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Procesos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'evaluacion_recursos_digita2les_index', 'url' => '/certificaciones/alumnos','icon' => 'pli-check', 'text' => 'Emisión de certificados'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'evaluacion_recursos_digitales_index', 'url' => route('escuela.evaluacion_recursos_digitales.index', [user()->escuelas->first()]),'icon' => 'pli-check-2', 'text' => 'Evaluación de recursos digitales'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_sva_show', 'url' => route('escuela.sva.seleccion',[user()->escuelas->first(),config('settings.semestre')]), 'icon' => 'pli-notepad', 'text' => 'Uso del campus digital'])    
    </ul>
</div>
@endif

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Alumnos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'icon' => 'pli-search-people','text' => 'Búsqueda'])
        <li  class="nav-item has-sub">
            <a href="#" id="alumno_fichas" class="mininav-toggle nav-link collapsed"><i class="pli-file fs-5 me-2"></i>
                <span class="nav-label ms-1">Reportes</span>
            </a>
            <ul class="mininav-content nav collapse">
               {{--Matriculados sin pago--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()), 'text' => 'Matriculados sin pago'])
                {{--Alumnos en riesgo acdémico--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'riesgoacademico_index', 'url' => route('report.terceravez'), 'text' => 'Riesgo académico'])
                {{--Tercera vez mismo docente--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'docente_index', 'url' => route('report.terceravez_mismodocente'), 'text' => 'Tercera vez con el mismo docente'])
            </ul>
        </li>
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Docentes</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'docente_index', 'url' => route('trabajador.index'), 'icon' => 'pli-search-people','text' => 'Búsqueda'])
        <li  class="nav-item has-sub">
            <a href="#" id="alumno_fichas" class="mininav-toggle nav-link collapsed"><i class="pli-file fs-5 me-2"></i>
                <span class="nav-label ms-1">Reportes</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{--Legajos Docentes--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'docente_index', 'url' => route('docente.index'), 'text' => 'Legajos docentes', 'is_title' => false])
                {{--Alternativas docentes--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'docente_index', 'url' => route('escuela.report.alternativas_mismodocente', user()->escuelas->first()), 'text' => 'Alternativas docentes', 'is_title' => false])
            </ul>
        </li>
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Universidad</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        <li  class="nav-item has-sub">
            <a href="#" id="alumno_fichas" class="mininav-toggle nav-link collapsed"><i class="pli-file fs-5 me-2"></i>
                <span class="nav-label ms-1">Escuelas</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{--Escuelas--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_index', 'url' => route('user.escuela.index', user()), 'text' => 'Índice', 'is_title' => false])
                {{--Plan Curricular--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_index', 'url' => route('escuela.plancurricular.index', user()->escuelas->first()), 'text' => 'Plan curricular', 'is_title' => false])
                {{--Horarios--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'horario_index', 'url' => route('escuela.horario.index', user()->escuelas->first()), 'text' => 'Horarios', 'is_title' => false])

                @if(user()->id == 54)
                    {{-- ESTP --}}
                    @include('layouts.nifty3.navigation._sidebar_item', [
                        'id' => 'estp_egresados',
                        'url' => '/estp/egresados',
                        'text' => 'Egresados',
                        'is_title' => false,
                    ])
                    @include('layouts.nifty3.navigation._sidebar_item', [
                        'id' => 'estp_docentes',
                        'url' => '/estp/docentes',
                        'text' => 'Docentes',
                        'is_title' => false,
                    ])
                    @include('layouts.nifty3.navigation._sidebar_item', [
                        'id' => 'estp_alumnos',
                        'url' => '/estp/alumnos',
                        'text' => 'Alumnos matriculados',
                        'is_title' => false,
                    ])
                @endif
            </ul>
        </li>
        <li  class="nav-item has-sub">
            <a href="#" id="alumno_fichas" class="mininav-toggle nav-link collapsed"><i class="pli-file fs-5 me-2"></i>
                <span class="nav-label ms-1">Facultades</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{--Facultades--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'facultad_index', 'url' => route('facultad.index'), 'text' => 'Índice', 'is_title'])
            </ul>
        </li>
        <li  class="nav-item has-sub">
            <a href="#" id="alumno_fichas" class="mininav-toggle nav-link collapsed"><i class="pli-file fs-5 me-2"></i>
                <span class="nav-label ms-1">Departamentos</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{--Carga--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_carga_index', 'url' => route('departamento.carga.index', user()->departamentos->first()), 'text' => 'Carga y horarios docentes'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_procesos_cumplimiento_index', 'url' => route('departamento.cumplimiento.index', user()->departamentos->first()), 'text' => 'Cumplimiento SGA'])
            </ul>
        </li>
    </ul>
</div>


<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Planes de estudio</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_calidad', 'url' => route('plan_calidad'), 'icon' => 'pli-book', 'text' => 'Ver planes'])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Supervisiones</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'supervision_asistencia_index', 'url' => route('supervision.asistencia.index'), 'text' => 'Supervisión docente', 'icon' => 'pli-folder-with-document'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_s04_index', 'url' => route('supervision.departamento.s04.create', user()->departamentos->first()), 'icon' => 'pli-ruler', 'text' => 'Supervisión S04'])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Otros</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'encuesta_academica_index', 'url' => route('encuesta_academica.index', ['departamento' => user()->departamentos->first()->id]), 'icon' => 'pli-calendar', 'text' => 'Resultados encuestas'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'api_index', 'url' => '/indicadores/api', 'icon' => 'pli-link', 'text' => 'API Indicadores'])
    </ul>
</div>

