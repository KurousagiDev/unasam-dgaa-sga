<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Mi cuenta</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_index', 'url' => route('user.show', user()->id), 'icon' => 'ti-user','text' => 'Mis datos', 'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_index', 'url' => route('user.escuela.index', user()->id), 'icon' => 'ti-layout-grid4','text' => 'Escuelas', 'is_title' => true])
    </ul>
</div>
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Procesos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'evaluacion_recursos_digitales_index', 'url' => route('escuela.evaluacion_recursos_digitales.index', [user()->escuelas->first()]),'icon' => 'pli-check-2', 'text' => 'Evaluación de recursos digitales', 'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'cursos_no_presenciales_index', 'url' => route('escuela.no_presenciales.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => 'Registro de no presenciales', 'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_silabo_validacion_index', 'url' => route('escuela.validacion_matricula.index', user()->escuelas->first()), 'icon' => 'pli-check-2','text' => 'Validación de matrículas',  'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_silabo_validacion_index', 'url' => route('escuela.validacion_silabo.index', user()->escuelas->first()), 'icon' => 'pli-check','text' => 'Validación de sílabos', 'is_title' => true])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Campus Digital</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_sva_show', 'url' => route('escuela.sva.seleccion',[user()->escuelas()->first(),config('settings.semestre')]),
        'icon' => 'ti-notepad', 'text' => 'Uso del campus digital', 'is_title' => true, 'new' => false])
     </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Reportes</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_procesos_cumplimiento_index', 'url' => route('departamento.cumplimiento.index2', user()->departamentos()->first()), 'icon' => 'ti-check-box', 'text' => 'Indicadores del desempeño docente', 'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_requerimientos_index', 'url' => route('escuela.requerimientos.index', [user()->escuelas->first()]),'icon' => 'ti-file', 'text' => 'Requerimientos', 'is_title' => true, 'new' => true, 'class' => 'bg-warning'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_alumno_index', 'url' => route('escuela.alumnos.index', user()->escuelas->first()),'icon' => 'ti-id-badge', 'text' => 'Reporte de matriculados', 'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_equivalencias_index', 'url' => route('escuela.equivalencias.index', user()->escuelas->first()),'icon' => 'ti-notepad', 'text' => 'Reportes curriculares', 'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_preactas_index', 'url' => route('escuela.preactas.index', user()->escuelas->first()),'icon' => 'ti-printer', 'text' => 'Impresión de preactas', 'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_cambio_grupos_index', 'url' => route('escuela.cambio_grupos.index', user()->escuelas->first()),'icon' => 'ti-id-badge', 'text' => 'Cambio de grupos', 'is_title' => true])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Alumnos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'icon' => 'ti-search','text' => 'Búsqueda', 'is_title' => true])
        <li  class="nav-item has-sub">
            <a href="#" id="alumno_fichas" class="mininav-toggle nav-link collapsed"><i class="pli-file fs-5 me-2"></i>
                <span class="nav-label ms-1">Reportes</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{--Matriculados sin pago--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()), 'text' => 'Matriculados sin pago', 'is_title' => false])
                {{--Alumnos en riesgo acdémico--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'riesgoacademico_index', 'url' => route('report.terceravez'), 'text' => 'Riesgo académico', 'is_title' => false])
                {{--Matriculas Eliminadas--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'docente_index2', 'url' => route('escuela.cruces.index', [user()->escuelas()->first()->getId()]), 'text' => 'Matriculas Eliminadas', 'is_title' => false])
            </ul>
        </li>
    </ul>
</div>

@if(user()->departamentos()->count()>0)
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Departamento</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_carga_index', 'url' => route('departamento.procesos.carga_academica', user()->departamentos()->first()),
        'icon' => 'ti-ruler-pencil', 'text' => 'Programación de carga', 'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_s04_index', 'url' => route('supervision.departamento.s04.create', user()->departamentos()->first()),
       'icon' => 'ti-ruler-pencil', 'text' => 'Supervisión S04', 'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_procesos_cumplimiento_index',
            'url' => route('departamento.cumplimiento.index', user()->departamentos()->first()),
            'icon' => 'ti-check-box', 'text' => 'Cumplimiento SGA', 'is_title' => true])
    </ul>
</div>
@endif


<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Asistencia</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_asistencia_show', 'url' => route('departamento.asistencia.show',[user()->departamentos()->first(),config('settings.semestre')]),
    'icon' => 'ti-file', 'text' => 'Uso del registro de asistencia', 'is_title' => true])
  </ul>
</div>
@if(user()->laboratorios()->count()>0)
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Laboratorios</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'laboratorio_horarios_index', 'url' => route('laboratorio.horario.index', user()->laboratorios->first()),'icon' => 'ti-calendar', 'text' => 'Programación de horarios', 'is_title' => true])
    </ul>
</div>
@endif
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Escuela</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_horario_index', 'url' => route('escuela.horario.index', user()->escuelas->first()), 'icon' => 'ti-calendar','text' => 'Programación de horarios', 'is_title' => true])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_plancurricular_index', 'url' => route('escuela.plancurricular.index', user()->escuelas->first()),'icon' => 'ti-agenda', 'text' => 'Planes curriculares', 'is_title' => true])
    </ul>
</div>
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Supervisiones</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'supervisiones_s07index', 'url' => route('supervision.s07.index'), 'text' => 'Formatos S07', 'is_title' => false])
    </ul>
</div>