<li class="list-header">Alumno</li>
{{--Ver el perfil del alumno--}}
<li id="alumno.show">
    <a href="{{route('alumno.show',[user()])}}">
        <i class="fa fa-user"></i>
        <span class="menu-title">Ver Perfil</span>
    </a>
</li>
{{--Editar el perfil del alumno--}}
<li id="alumno.edit">
    <a href="{{route('alumno.edit',[user()])}}">
        <i class="fa fa-edit"></i>
        <span class="menu-title">Editar Perfil</span>
    </a>
</li>

{{--Reportes del Alumno--}}
<li>
    <a href="#">
        <i class="fa fa-bar-chart"></i>
        <span class="menu-title">Reportes</span>
        <i class="arrow"></i>
    </a>

    <ul class="collapse">
        <li>
            <a href="{{route('alumno.matricula.show', [user()->id, config('settings')->semestre])}}">Ficha
                de Matricula</a></li>
        <li><a href="{{route('alumno.notas', [user()->id, config('settings')->semestre])}}">Boleta de Notas</a></li>
        <li>
            <a href="#">Consolidado de Notas<i class="arrow"></i></a>
            <ul class="collapse" aria-expanded="false">
                <li><a href="#">Cursos aprobados</a></li>
                <li><a href="#">Histórico</a></li>
            </ul>
        </li>
        <li><a href="">Record Integral</a></li>
        <li>
            <a href="{{route('alumno.rci.show', [user()->id, config('settings')->semestre])}}">RCI</a>
        </li>
    </ul>
</li>

{{--Procesos--}}
<li class="list-divider"></li>


<li class="list-header">Procesos</li>

{{--Matricula--}}
<li>
    <a href="{{route('alumno.matricula.create',[user()])}}">
        <i class="fa fa-newspaper-o"></i>
        <span class="menu-title">Matricula</span>
    </a>
</li>

{{--Horarios--}}
<li>
    <a href="#">
        <i class="fa fa-calendar"></i>
        <span class="menu-title">Horarios</span>
    </a>
</li>

{{--Encuesta--}}
<li>
    <a href="{{url('encuesta',[user()])}}">
        <i class="fa fa-check-circle-o"></i>
        <span class="menu-title">Encuesta</span>
    </a>
</li>
<li id="ficha_index">
    <a href="{{route('alumno.ficha.index', user())}}">
        <i class="fa fa-list"></i>
                                <span class="menu-title">
                                     <strong>Ver fichas</strong>
                                </span>
    </a>
</li>

<li id="ficha_create">
    <a href="{{route('alumno.ficha.create', user())}}">
        <i class="fa fa-plus"></i>
                                <span class="menu-title">
                                     <strong>Nueva ficha socioeconómica</strong>
                                </span>
    </a>
</li>