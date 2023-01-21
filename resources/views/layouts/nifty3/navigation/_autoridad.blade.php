@if(user()->esPersonalOge())
    @include('layouts.nifty3.navigation.autoridades._personaloge')
@endif
@if(user()->esCoordinadorNivelacion())
    @include('layouts.nifty3.navigation.autoridades._coordinador_nivelacion')
@endif
@if(user()->esSilabos())
    <li class="list-divider"></li>
    <li class="list-header">Sílabos</li>
    @include('layouts.nifty3.navigation.autoridades._sidebar_item', ['id' => 'escuela_silabo_validacion_index', 'url' => route('escuela.validacion_silabo.index', user()->escuelas->first()), 'icon' => 'pli-check','text' => 'Validación de sílabos', 'is_title' => true])
@endif
@if(user()->esAsesorJuridico())
    @include('layouts.nifty3.navigation.autoridades._asesor_juridico')
@endif
@if(user()->esSecretarioFacultad())
    @include('layouts.nifty3.navigation.autoridades._secretario_facultad')
@endif
@if(user()->administrador())
    @include('layouts.nifty3.navigation.autoridades._administrador')
@endif
@if(user()->roles->contains('codigo', 'consultas'))
    @include('layouts.nifty3.navigation.autoridades._consultas')
@endif
@if(user()->roles->contains('codigo', 'consultas_docentes'))
    @include('layouts.nifty3.navigation.autoridades._consultas_docentes')
@endif
@if(user()->esJefeLaboratorio())
    @include('layouts.nifty3.navigation.autoridades._jefes_laboratorio')
@endif
@if (user()->esPersonalBienestar())
    <li id="ficha_index">
        <a href="{{route('ficha.index')}}">
            <i class="fa fa-search"></i>
           <span class="menu-title">
              <strong>Ver fichas registradas</strong>
           </span>
        </a>
    </li>
    <li id="tercera">
        <a href="{{route('riesgo_academico.index')}}">
            <i class="fa fa-briefcase"></i>
           <span class="menu-title">
              <strong>Alumnos en riesgo académico</strong>
           </span>
        </a>
    </li>
    {{--Búsqueda de alumnos--}}
    @include('layouts.nifty3.navigation.autoridades._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'icon' => 'ti-search','text' => 'Búsqueda de alumnos', 'is_title' => true])

@endif
@if (user()->esDirectorEscuela())
    @include('layouts.nifty3.navigation.autoridades._director_escuela')
@endif
@if (user()->esDirectorDepartamento())
    @include('layouts.nifty3.navigation.autoridades._director_departamento')
@endif
@if (user()->esDecano())
    @include('layouts.nifty3.navigation.autoridades._decano')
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
    </li>--}}
@endif
