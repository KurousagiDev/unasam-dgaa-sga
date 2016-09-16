@if(user()->esPersonalOge())
    @include('layout.sidebar._personaloge')
@endif
@if(user()->administrador())
    @include('layout.sidebar._administrador')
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
        <a href="{{route('report.terceravez')}}">
            <i class="fa fa-briefcase"></i>
           <span class="menu-title">
              <strong>Alumnos desaprobados por 2, 3, 4 veces</strong>
           </span>
        </a>
    </li>
@endif
@if (user()->esDirectorEscuela())
    <li id="tercera">
        <a href="{{route('report.terceravez')}}">
            <i class="fa fa-briefcase"></i>
           <span class="menu-title">
            <strong>Alumnos desaprobados por 2, 3, 4 veces</strong>
           </span>
        </a>
    </li>
    <li id="mismodocente">
        <a href="{{route('report.terceravez_mismodocente')}}">
            <i class="fa fa-briefcase"></i>
           <span class="menu-title">
            <strong>Alumnos por 3 o más veces con el mismo docente</strong>
           </span>
        </a>
    </li>
    <li id="alternativas_mismodocente">
        <a href="{{route('escuela.report.alternativas_mismodocente', user()->escuelas->first())}}">
            <i class="fa fa-briefcase"></i>
           <span class="menu-title">
            <strong>Alternativas docentes</strong>
           </span>
        </a>
    </li>
    {{--
    <li id="silabos_report">
        <a href="{{route('report.silabo', user()->escuelas->first())}}">
            <i class="fa fa-file-pdf-o"></i>
           <span class="menu-title">
              <strong>Docentes que subieron su silabo</strong>
           </span>
        </a>
    </li>

    <li id="malla_create">
        <a href="{{route('escuela.malla.edit', [user()->escuelas->first(),App\Curricula::where('Escuela', user()->escuelas()->first()->getId())->where('Vigente',1)->first()->Curricula])}}">
            <i class="fa fa-table"></i>
           <span class="menu-title">
              <strong>Malla Curricular</strong>
           </span>
        </a>
    </li>

    <li id="malla_create">
        <a href="{{route('escuela.matricula.proyeccion', user()->escuelas->first())}}">
            <i class="fa fa-cubes"></i>
           <span class="menu-title">
              <strong>Proyección de matrícula</strong>
           </span>
        </a>
    </li>
    --}}
@endif
@if (user()->nivel == 2)
    <li id="tercera">
        <a href="{{route('director_departamento.formula', user()->departamentos->first())}}">
            <i class="fa fa-briefcase"></i>
           <span class="menu-title">
              <strong>Formulas docentes</strong>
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
    </li>
@endif
