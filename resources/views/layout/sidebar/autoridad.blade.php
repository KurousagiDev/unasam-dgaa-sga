@if (user()->esCoordinadorNivelacion())
    @include('layout.sidebar._coordinador_nivelacion')
@endif
@if (user()->esSilabos())
    <li class="list-divider"></li>
    <li class="list-header">Sílabos</li>
    @include('layout.sidebar._sidebar_item', [
        'id' => 'escuela_silabo_validacion_index',
        'url' => route('escuela.validacion_silabo.index', user()->escuelas->first()),
        'icon' => 'pli-check',
        'text' => 'Validación de sílabos',
        'is_title' => true,
    ])
@endif
@if (user()->esAsesorJuridico())
    @include('layout.sidebar._asesor_juridico')
@endif
@if (user()->esSecretarioFacultad())
    @include('layout.sidebar._secretario_facultad')
@endif
@if (user()->administrador())
    @include('layout.sidebar._administrador')
@endif
@if (user()->roles->contains('codigo', 'consultas'))
    @if (user()->esJefeOci() || user()->esExperimental())
    @else
        @include('layout.sidebar._consultas')
    @endif
@endif
@if (user()->esJefeOci())
    @include('layout.sidebar._jefe_oci')
@endif
@if (user()->esExperimental())
    @include('layout.sidebar._experimental')
@endif
@if (user()->roles->contains('codigo', 'consultas_docentes'))
    @include('layout.sidebar._consultas_docentes')
@endif
@if (user()->esJefeLaboratorio())
    @include('layout.sidebar._jefes_laboratorio')
@endif
@if (user()->esPersonalBienestar())
    <li id="ficha_index">
        <a href="{{ route('ficha.index') }}">
            <i class="fa fa-search"></i>
            <span class="menu-title">
                <strong>Ver fichas registradas</strong>
            </span>
        </a>
    </li>
    <li id="tercera">
        <a href="{{ route('riesgo_academico.index') }}">
            <i class="fa fa-briefcase"></i>
            <span class="menu-title">
                <strong>Alumnos en riesgo académico</strong>
            </span>
        </a>
    </li>
    {{-- Búsqueda de alumnos --}}
    @include('layout.sidebar._sidebar_item', [
        'id' => 'alumno_index',
        'url' => route('alumno.index'),
        'icon' => 'ti-search',
        'text' => 'Búsqueda de alumnos',
        'is_title' => true,
    ])
    {{-- Egresados --}}
    @include('layout.sidebar._sidebar_item', [
        'id' => 'escuela_egresados_index',
        'url' => route('escuela.egresados.index', user()->escuelas->first()),
        'icon' => 'pli-check-2',
        'text' => 'Egresados',
        'is_title' => true,
        'new' => false,
    ])
@endif
@if (user()->esDirectorEscuela())
    @include('layout.sidebar._director_escuela')
@endif
@if (user()->esDirectorDepartamento())
    @include('layout.sidebar._director_departamento')
@endif
@if (user()->esDecano())
    @include('layout.sidebar._decano')
    {{-- <li id="tercera">
        <a href="{{route('director_departamento.formula', user()->departamentos->first())}}">
            <i class="fa fa-briefcase"></i>
           <span class="menu-title">
              <strong>Fórmulas docentes</strong>
           </span>
        </a>
    </li>
    <li id="malla_create">
        <a href="{{route('departamento.report.alternativas_mismodocente', user()->departamentos->first())}}">
            <i class="fa fa-cubes"></i>
           <span class="menu-title">
              <strong>Alternativas docentes</strong>
           </span>
        </a>
    </li> --}}
@endif

@if (user()->esPersonalOge())
    @include('layout.sidebar._personaloge')
@endif
