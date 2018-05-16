@if (config('settings')->permitir_llenado_docente)
    <li>
        <a href="#">
            <i class="fa fa-bar-chart"></i>
            <span class="menu-title">Fichas de datos</span>
            <i class="arrow"></i>
        </a>

        <ul class="collapse">
            <li id="ficha_create">
                <a href="{{route('trabajador.docente.create', user())}}">
                    <i class="fa fa-plus"></i>
        <span class="menu-title">
              Registrar nueva
        </span>
                </a>
            </li>
            <li id="ficha_create">
                <a href="{{route('trabajador.docente.index', user())}}">
                    <i class="fa fa-search"></i>
        <span class="menu-title">
              Ver fichas
        </span>
                </a>
            </li>

        </ul>
    </li>


    <li id="ficha_index">
        <a href="{{route('silabo.create')}}">
            <i class="fa fa-book"></i>
           <span class="menu-title">
              <strong>Subir sílabos</strong>
           </span>
        </a>
    </li>
    <li id="formula_index">
        <a href="{{route('formula.create')}}">
            <i class="fa fa-subscript"></i>
           <span class="menu-title">
              <strong>Registrar fórmulas</strong>
           </span>
        </a>
    </li>
    <li id="nota_index">
        <a href="{{route('nota.index')}}">
            <i class="fa fa-sort-numeric-desc"></i>
           <span class="menu-title">
              <strong>Ingresar notas</strong>
           </span>
        </a>
    </li>
    {{--
    @if(user()->Condicion=='01'  || user()->contratado_ro == 1)
        <li id="nota_index">
            <a href="{{route('trabajador.precarga.show', [user(), '2017-1'])}}">
                <i class="fa fa-table"></i>
           <span class="menu-title">
              <strong>Precarga 2017-I</strong>
           </span>
            </a>
        </li>
    @endif
    --}}
@endif
<li id="trabajador_edit">
    <a href="{{route('trabajador.edit', user())}}">
        <i class="fa fa-lock"></i>
           <span class="menu-title">
              <strong>Cambiar mi contraseña</strong>
           </span>
    </a>
</li>
<li id="trabajador_horario">
    <a href="{{route('trabajador.horario.show', [user(), config('settings')->semestre])}}">
        <i class="fa fa-calendar"></i>
           <span class="menu-title">
              <strong>Horarios</strong>
           </span>
    </a>
</li>
<li id="trabajador_horario">
    <a href="{{route('trabajador.carga.show', [user(), config('settings')->semestre])}}">
        <i class="fa fa-list"></i>
           <span class="menu-title">
              <strong>Carga académica</strong>
           </span>
    </a>
</li>
<li id="trabajador_alumnos">
    <a href="{{route('trabajador.alumnos.index', [user()])}}">
        <i class="fa fa-list"></i>
           <span class="menu-title">
              <strong>Lista de alumnos</strong>
           </span>
    </a>
</li>
<li id="manual_show">
    <a href="{{route('manual.show')}}">
        <i class="fa fa-book"></i>
           <span class="menu-title">
              <strong>Ver manual de usuario</strong>
           </span>
    </a>
</li>
<li class="list-divider"></li>
<li class="list-header">Asistencia</li>
@include('layout.sidebar._sidebar_item', ['id' => 'docente_asistencia', 'url' => route('asistencia.trabajador.show', user()->Trabajador),
'icon' => 'ti-check-box', 'text' => 'Control de asistencia', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'docente_asistencia', 'url' => route('asistencia.asistencia.show', user()->Trabajador),
'icon' => 'ti-check-box', 'text' => 'Reporte semanal', 'is_title' => true])
@include('layout.sidebar._sidebar_item', ['id' => 'docente_asistencia', 'url' => route('asistencia.asistencia.show', [user()->Trabajador, 'consolidado' => true]),
'icon' => 'ti-check-box', 'text' => 'Reporte consolidado', 'is_title' => true])

<li class="list-divider"></li>
<li class="list-header">Evaluaciones</li>

<li>
    <a href="#">
        <i class="ti-layout-accordion-list"></i>
        <span class="menu-title">Evaluaciones</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        @include('layout.sidebar._sidebar_item', ['id' => 'evaluaciones_progresos_index', 'url' => route('evaluaciones.evaluacion.index'), 'text' => 'Lista de evaluaciones', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'evaluaciones_progresos_index', 'url' => route('evaluaciones.progreso.index'), 'text' => 'Mis evaluaciones tomadas', 'is_title' => false])
    </ul>
</li>
