@if (user()->esPersonalBienestar())
    <li id="ficha_index">
        <a href="{{route('ficha.index')}}">
            <i class="fa fa-search"></i>
           <span class="menu-title">
              <strong>Ver fichas registradas</strong>
           </span>
        </a>
    </li>
@endif
<li id="tercera">
    <a href="{{route('report.terceravez')}}">
        <i class="fa fa-briefcase"></i>
           <span class="menu-title">
              <strong>Alumnos por 3ra vez</strong>
           </span>
    </a>
</li>
<li id="silabos_report">
    <a href="{{route('report.silabo', user()->escuelas->first())}}">
        <i class="fa fa-book"></i>
           <span class="menu-title">
              <strong>Docentes que subieron su silabo</strong>
           </span>
    </a>
</li>